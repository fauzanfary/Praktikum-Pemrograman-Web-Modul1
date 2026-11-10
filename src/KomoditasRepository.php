<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/**
 * Repository layer untuk entitas Komoditas
 * Memisahkan logika akses data dari controller/endpoint HTTP (OBE CPMK 3)
 */
class KomoditasRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? db();
    }

    /**
     * Mengambil daftar komoditas dengan dukungan filter kategori, pencarian nama, dan pagination.
     *
     * @param string|null $kategori
     * @param string|null $search
     * @param int|null $page
     * @param int|null $perPage
     * @return array{data: array<int, array<string, mixed>>, total: int, page: int, per_page: int, total_pages: int}
     */
    public function getPaginated(?string $kategori = null, ?string $search = null, ?int $page = 1, ?int $perPage = 10): array
    {
        $conditions = [];
        $params = [];

        if ($kategori !== null && trim($kategori) !== '') {
            $conditions[] = 'kategori = :kategori';
            $params['kategori'] = trim($kategori);
        }

        if ($search !== null && trim($search) !== '') {
            $conditions[] = 'nama LIKE :search';
            $params['search'] = '%' . trim($search) . '%';
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        // Hitung total data
        $countSql = "SELECT COUNT(*) FROM komoditas {$whereClause}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $page = max(1, $page ?? 1);
        $perPage = max(1, min(100, $perPage ?? 10));
        $offset = ($page - 1) * $perPage;
        $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;

        // Ambil data
        $dataSql = "SELECT * FROM komoditas {$whereClause} ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($dataSql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'        => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages
        ];
    }

    /**
     * Mengambil seluruh data komoditas (backward compatibility).
     *
     * @param string|null $kategori
     * @return array<int, array<string, mixed>>
     */
    public function getAll(?string $kategori = null): array
    {
        $result = $this->getPaginated($kategori, null, 1, 100);
        return $result['data'];
    }

    /**
     * Mengambil 1 data komoditas berdasarkan id.
     *
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM komoditas WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Menambahkan komoditas baru (Create) dengan prepared statement.
     *
     * @param array{nama: string, kategori: string, harga: int, kondisi?: string} $data
     * @return array<string, mixed>
     */
    public function create(array $data): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO komoditas (nama, kategori, harga, kondisi) 
             VALUES (:nama, :kategori, :harga, :kondisi)'
        );
        $kondisi = !empty($data['kondisi']) ? $data['kondisi'] : 'Harga Stabil';
        $stmt->execute([
            'nama'     => $data['nama'],
            'kategori' => $data['kategori'],
            'harga'    => $data['harga'],
            'kondisi'  => $kondisi
        ]);

        $newId = (int)$this->pdo->lastInsertId();
        $created = $this->findById($newId);
        if ($created === null) {
            throw new RuntimeException('Gagal mengambil data komoditas yang baru dibuat.');
        }
        return $created;
    }

    /**
     * Memperbarui komoditas (Update/PUT/PATCH) dengan validasi id.
     *
     * @param int $id
     * @param array{nama?: string, kategori?: string, harga?: int, kondisi?: string} $data
     * @return array<string, mixed>|null
     */
    public function update(int $id, array $data): ?array
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            return null;
        }

        $fields = [];
        $params = ['id' => $id];

        if (array_key_exists('nama', $data)) {
            $fields[] = 'nama = :nama';
            $params['nama'] = $data['nama'];
        }
        if (array_key_exists('kategori', $data)) {
            $fields[] = 'kategori = :kategori';
            $params['kategori'] = $data['kategori'];
        }
        if (array_key_exists('harga', $data)) {
            $fields[] = 'harga = :harga';
            $params['harga'] = $data['harga'];
        }
        if (array_key_exists('kondisi', $data)) {
            $fields[] = 'kondisi = :kondisi';
            $params['kondisi'] = $data['kondisi'];
        }

        if (empty($fields)) {
            return $existing;
        }

        $sql = 'UPDATE komoditas SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $this->findById($id);
    }

    /**
     * Menghapus komoditas (Delete) setelah verifikasi existence.
     *
     * @param int $id
     * @return bool True jika berhasil dihapus, false jika id tidak ditemukan
     */
    public function delete(int $id): bool
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            return false;
        }

        $stmt = $this->pdo->prepare('DELETE FROM komoditas WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }

    /**
     * Transaksi contoh multi-query atomik (Modul 11 Dasar Teori 3).
     * Contoh: Update harga komoditas sekaligus catat riwayat di monitoring_harga secara atomik.
     *
     * @param int $komoditasId
     * @param int $hargaBaru
     * @param string $kondisiBaru
     * @param int $userId
     * @param string $lokasiPasar
     * @return array<string, mixed>
     */
    public function updateWithMonitoringHistory(
        int $komoditasId,
        int $hargaBaru,
        string $kondisiBaru,
        int $userId,
        string $lokasiPasar
    ): array {
        $this->pdo->beginTransaction();
        try {
            // 1. Cek existence komoditas
            $komoditas = $this->findById($komoditasId);
            if ($komoditas === null) {
                throw new InvalidArgumentException("Komoditas ID {$komoditasId} tidak ditemukan.");
            }

            // 2. Update harga di tabel komoditas
            $updateStmt = $this->pdo->prepare(
                'UPDATE komoditas SET harga = :harga, kondisi = :kondisi WHERE id = :id'
            );
            $updateStmt->execute([
                'harga'   => $hargaBaru,
                'kondisi' => $kondisiBaru,
                'id'      => $komoditasId
            ]);

            // 3. Catat entri riwayat pada monitoring_harga
            $historyStmt = $this->pdo->prepare(
                'INSERT INTO monitoring_harga (user_id, komoditas_id, harga_pantau, lokasi_pasar, tanggal_pantau, status_verifikasi)
                 VALUES (:user_id, :komoditas_id, :harga_pantau, :lokasi_pasar, CURDATE(), :status_verifikasi)'
            );
            $historyStmt->execute([
                'user_id'           => $userId,
                'komoditas_id'      => $komoditasId,
                'harga_pantau'      => $hargaBaru,
                'lokasi_pasar'      => $lokasiPasar,
                'status_verifikasi' => 'Terverifikasi'
            ]);

            $this->pdo->commit();
            return $this->findById($komoditasId) ?? [];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
