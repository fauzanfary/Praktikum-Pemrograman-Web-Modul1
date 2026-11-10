// js/app.js
import { formatRupiah, getBadgeConfig } from './utils.js';

// ==========================================
// 1. DATA DUMMY
// ==========================================
const komoditasData = [
    { id: 1, nama: "Beras Medium", harga: 14500, status: "up", selisih: 150, img: "https://cdn-icons-png.flaticon.com/512/3014/3014522.png" },
    { id: 2, nama: "Beras Premium", harga: 16200, status: "down", selisih: 200, img: "https://cdn-icons-png.flaticon.com/512/3014/3014522.png" },
    { id: 3, nama: "Minyak Goreng Curah", harga: 15500, status: "stable", selisih: 0, img: "https://cdn-icons-png.flaticon.com/512/1154/1154378.png" },
    { id: 4, nama: "Cabai Rawit Merah", harga: 75000, status: "up", selisih: 5000, img: "https://cdn-icons-png.flaticon.com/512/1205/1205938.png" },
    { id: 5, nama: "Bawang Merah", harga: 38000, status: "down", selisih: 1000, img: "https://cdn-icons-png.flaticon.com/512/3967/3967115.png" },
    { id: 6, nama: "Daging Sapi Murni", harga: 140000, status: "stable", selisih: 0, img: "https://cdn-icons-png.flaticon.com/512/3143/3143645.png" }
];

const wilayahData = [
    { nama: "Tarakan Tengah", h_kemarin: 14350, h_sekarang: 14500, status: "up", selisih: 150 },
    { nama: "Tarakan Barat", h_kemarin: 14500, h_sekarang: 14500, status: "stable", selisih: 0 },
    { nama: "Tarakan Timur", h_kemarin: 14700, h_sekarang: 14500, status: "down", selisih: 200 },
    { nama: "Tarakan Utara", h_kemarin: 14400, h_sekarang: 14500, status: "up", selisih: 100 }
];

const hetData = [
    { nama: "Beras Setra / Premium", harga: 14900, peraturan: "Peraturan Badan Pangan Nasional Nomor 299 Tahun 2025" },
    { nama: "Beras Medium", harga: 13500, peraturan: "Peraturan Badan Pangan Nasional Nomor 299 Tahun 2025" },
    { nama: "Minyak Goreng MINYAKITA", harga: 15700, peraturan: "Peraturan Menteri Perdagangan No. 18 Tahun 2024" }
];

const beritaData = [
    { judul: "Stok Beras Tarakan Aman Hingga Akhir Tahun", tanggal: "16 Sep 2026", img: "https://images.unsplash.com/photo-1586201375761-83865001e8ac?w=400&q=80" },
    { judul: "Pemkot Gelar Pasar Murah di Tarakan Barat", tanggal: "15 Sep 2026", img: "https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80" },
    { judul: "Harga Cabai Rawit Merangkak Naik", tanggal: "14 Sep 2026", img: "https://images.unsplash.com/photo-1596556488703-911e860bc005?w=400&q=80" },
    { judul: "Distribusi Minyakita Kembali Normal", tanggal: "12 Sep 2026", img: "https://images.unsplash.com/photo-1627485937980-221c88ac04f9?w=400&q=80" }
];

const inventaris = [
    { id: 1, nama: "Beras Medium", kategori: "Bahan Pokok", jumlah: "14.500 /kg", kondisi: "Harga Naik" },
    { id: 2, nama: "Minyak Goreng MINYAKITA", kategori: "Minyak", jumlah: "15.700 /L", kondisi: "Harga Turun" },
    { id: 3, nama: "Cabai Rawit Merah", kategori: "Bumbu Dapur", jumlah: "75.000 /kg", kondisi: "Harga Naik" },
    { id: 4, nama: "Timbangan Digital Pasar", kategori: "Alat Ukur Pasar", jumlah: "5 Unit", kondisi: "Harga Stabil" }
];

let currentFilter = 'Semua';
let currentSearch = ''; 
let currentLimit = parseInt(localStorage.getItem('itemsPerPage')) || 5;

document.addEventListener('DOMContentLoaded', () => {
    // Render Komponen Utama
    renderKomoditas();
    renderWilayah();
    renderHET();
    
    // ===================================
    // Pemanggilan Modul 7 (Fetch API Berita)
    loadBeritaAPI(); 
    initBeritaEvents();
    // ===================================

    // Modul 5 & 11: Integrasi Full-Stack CRUD API Database
    loadKomoditasFromApi();
    initFilterEvents();       
    initThemePreference();    
    initLatihanModul5();      

    // Modul 6: Form & Validasi Client-Side
    initFormValidasi();

    // Slider
    setupSlider('komoditas-container', 'prev-komoditas', 'next-komoditas');
    setupSlider('berita-container', 'prev-berita', 'next-berita');
});

// ==========================================
// 3. FUNGSI MODUL 5 & MODUL 11: INTEGRASI FULL-STACK API KOMODITAS
// ==========================================
let komoditasDbList = [];

export async function loadKomoditasFromApi() {
    const container = document.querySelector('#daftar-alat');
    if (!container) return;

    container.innerHTML = '<p style="grid-column: 1/-1; text-align:center; color: var(--primary); padding:20px;">Memuat data komoditas dari basis data...</p>';

    try {
        let url = `./api/komoditas.php?page=1&per_page=50`;
        if (currentSearch) {
            url += `&search=${encodeURIComponent(currentSearch)}`;
        }

        const res = await fetch(url);
        if (!res.ok) {
            throw new Error(`HTTP Error ${res.status}`);
        }
        const json = await res.json();
        komoditasDbList = json.data || [];
        renderItemsFromDb();
    } catch (err) {
        console.error('Gagal mengambil data komoditas:', err);
        container.innerHTML = `
            <div style="grid-column: 1/-1; text-align:center; color: #dc2626; padding: 20px;">
                <p>Gagal memuat data dari database lokal: ${err.message}</p>
                <button id="btn-retry-komoditas" class="btn-primary" style="margin-top: 10px; cursor:pointer;">
                    <i class="fa-solid fa-rotate-right"></i> Coba Lagi
                </button>
            </div>
        `;
        document.querySelector('#btn-retry-komoditas')?.addEventListener('click', loadKomoditasFromApi);
    }
}

function renderItemsFromDb() {
    const container = document.querySelector('#daftar-alat');
    if (!container) return;

    let filtered = komoditasDbList.filter(item => {
        const matchFilter = (currentFilter === 'Semua') || (item.kondisi === currentFilter);
        const matchSearch = item.nama.toLowerCase().includes(currentSearch.toLowerCase());
        return matchFilter && matchSearch;
    });

    const limitedItems = filtered.slice(0, currentLimit);
    container.replaceChildren();

    if (limitedItems.length === 0) {
        const emptyMsg = document.createElement('p');
        emptyMsg.textContent = 'Tidak ada data komoditas di basis data yang sesuai.';
        emptyMsg.style.gridColumn = '1 / -1';
        container.append(emptyMsg);
        return;
    }

    limitedItems.forEach(item => {
        const article = document.createElement('article');
        article.className = 'card';
        article.style.padding = '18px';

        const title = document.createElement('h3');
        title.className = 'card-title';
        title.style.fontSize = '1.1rem';
        title.textContent = item.nama;

        const info = document.createElement('p');
        info.style.color = 'var(--text-muted)';
        const hargaFmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(item.harga);
        info.textContent = `${item.kategori} | ${hargaFmt}`;

        const badge = document.createElement('div');
        let badgeClass = 'badge ';
        if (item.kondisi === 'Harga Naik') badgeClass += 'up';
        else if (item.kondisi === 'Harga Turun') badgeClass += 'down';
        else badgeClass += 'stable';

        badge.className = badgeClass;
        badge.style.display = 'inline-block';
        badge.style.padding = '4px 10px';
        badge.style.borderRadius = '20px';
        badge.textContent = item.kondisi || 'Harga Stabil';

        // Action Buttons: Edit & Hapus (Modul 11)
        const btnGroup = document.createElement('div');
        btnGroup.style.display = 'flex';
        btnGroup.style.gap = '8px';
        btnGroup.style.marginTop = '12px';

        const editBtn = document.createElement('button');
        editBtn.className = 'btn-edit';
        editBtn.dataset.id = item.id;
        editBtn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Edit';
        editBtn.style.padding = '5px 12px';
        editBtn.style.border = '1px solid #d97706';
        editBtn.style.color = '#d97706';
        editBtn.style.background = 'transparent';
        editBtn.style.borderRadius = '6px';
        editBtn.style.cursor = 'pointer';
        editBtn.onclick = () => editKomoditasPrompt(item);

        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'btn-delete';
        deleteBtn.dataset.id = item.id;
        deleteBtn.innerHTML = '<i class="fa-solid fa-trash"></i> Hapus';
        deleteBtn.style.padding = '5px 12px';
        deleteBtn.style.border = '1px solid #dc2626';
        deleteBtn.style.color = '#dc2626';
        deleteBtn.style.background = 'transparent';
        deleteBtn.style.borderRadius = '6px';
        deleteBtn.style.cursor = 'pointer';
        deleteBtn.onclick = () => hapusKomoditas(item.id, item.nama);

        btnGroup.append(editBtn, deleteBtn);
        article.append(title, info, badge, btnGroup);
        container.append(article);
    });
}

// Fungsi DELETE terintegrasi backend (Modul 11 Langkah 4 & 6)
async function hapusKomoditas(id, nama) {
    if (!confirm(`Apakah Anda yakin ingin menghapus komoditas "${nama}" dari database?`)) {
        return;
    }

    try {
        const response = await fetch(`./api/komoditas.php?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json'
            }
        });

        const resJson = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(resJson.error?.message || `HTTP ${response.status}`);
        }

        alert(`Sukses: ${resJson.message || 'Data berhasil dihapus.'}`);
        await loadKomoditasFromApi();
    } catch (err) {
        console.error('Delete error:', err);
        alert(`Gagal menghapus data: ${err.message}`);
    }
}

// Fungsi UPDATE/PUT terintegrasi backend (Modul 11 Langkah 3 & 6)
async function editKomoditasPrompt(item) {
    const hargaBaruStr = prompt(`Ubah Harga untuk "${item.nama}" (saat ini: Rp ${item.harga}):`, item.harga);
    if (hargaBaruStr === null) return; // User cancel

    const hargaBaru = parseInt(hargaBaruStr, 10);
    if (isNaN(hargaBaru) || hargaBaru < 0) {
        alert('Harga tidak valid! Harus bilangan bulat positif.');
        return;
    }

    const kondisiBaru = prompt(`Ubah Kondisi ("Harga Naik", "Harga Turun", "Harga Stabil"):`, item.kondisi);
    if (kondisiBaru === null) return;

    try {
        const response = await fetch(`./api/komoditas.php?id=${encodeURIComponent(item.id)}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                harga: hargaBaru,
                kondisi: kondisiBaru
            })
        });

        const resJson = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(resJson.error?.message || `HTTP ${response.status}`);
        }

        alert(`Sukses: Komoditas "${item.nama}" berhasil diperbarui ke database!`);
        await loadKomoditasFromApi();
    } catch (err) {
        console.error('Update error:', err);
        alert(`Gagal memperbarui data: ${err.message}`);
    }
}

function initFilterEvents() {
    const tombolFilter = document.querySelectorAll('.btn-filter');
    tombolFilter.forEach(button => {
        button.addEventListener('click', () => {
            tombolFilter.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            currentFilter = button.dataset.filter;
            renderItemsFromDb();
        });
    });
}

function initThemePreference() {
    const themeButton = document.querySelector('#theme-button');
    if (!themeButton) return;

    const savedTheme = localStorage.getItem('theme') ?? 'light';
    document.documentElement.dataset.theme = savedTheme;
    themeButton.textContent = savedTheme === 'dark' ? '☀️ Mode Terang' : '🌙 Mode Gelap';

    themeButton.addEventListener('click', () => {
        const currentTheme = document.documentElement.dataset.theme;
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem('theme', nextTheme); 
        themeButton.textContent = nextTheme === 'dark' ? '☀️ Mode Terang' : '🌙 Mode Gelap';
    });
}

function initLatihanModul5() {
    const searchInput = document.querySelector('#search-input');
    const limitSelect = document.querySelector('#limit-select');
    const container = document.querySelector('#daftar-alat');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            currentSearch = e.target.value.trim();
            renderItemsFromDb(); 
        });
    }

    if (container) {
        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-detail')) {
                const itemId = parseInt(e.target.dataset.id);
                const itemDetail = inventaris.find(item => item.id === itemId);
                if (itemDetail) {
                    alert(`DETAIL:\nNama: ${itemDetail.nama}\nKategori: ${itemDetail.kategori}\nHarga: ${itemDetail.jumlah}`);
                }
            }
        });
    }

    if (limitSelect) {
        limitSelect.value = currentLimit;
        limitSelect.addEventListener('change', (e) => {
            currentLimit = parseInt(e.target.value);
            localStorage.setItem('itemsPerPage', currentLimit);
            renderItemsFromDb();
        });
    }
}

// ==========================================
// 4. FUNGSI MODUL 6 (FORM, VALIDASI)
// ==========================================
function initFormValidasi() {
    const form = document.querySelector('#form-alat');
    const status = document.querySelector('#form-status');

    if (!form) return;

    function validateForm(data) {
        const errors = {};

        const nama = String(data.get('nama') ?? '').trim();
        const jumlahStr = data.get('jumlah');
        const jumlah = Number(jumlahStr);
        const kategori = data.get('kategori');
        const kondisi = data.get('kondisi');
        const tanggal = data.get('tanggal');
        const allowedKategori = ['Alat Ukur Pasar', 'Bahan Pokok', 'Bumbu Dapur', 'Daging & Telur', 'Minyak'];

        // Error dipisah
        if (!jumlahStr) {
            errors.jumlah = 'Jumlah/Harga wajib diisi.';
        } else if (!Number.isInteger(jumlah) || jumlah < 0) {
            errors.jumlah = 'Jumlah/Harga harus berupa bilangan bulat 0 atau lebih.';
        }

        if (!kategori) {
            errors.kategori = 'Kategori wajib dipilih.';
        } else if (!allowedKategori.includes(kategori)) {
            errors.kategori = 'Kategori yang dipilih tidak valid.';
        }

        const regexNama = /^[a-zA-Z0-9\s]+$/; // Hanya huruf, angka, dan spasi
        
        if (!nama) {
            errors.nama = 'Nama komoditas wajib diisi.';
        } else if (nama.length < 3) {
            errors.nama = 'Nama alat/komoditas minimal 3 karakter.';
        } else if (!regexNama.test(nama)) {
            errors.nama = 'Nama hanya boleh berisi huruf dan angka, tanpa simbol khusus.';
        }
        
        if (!kondisi) errors.kondisi = 'Kondisi wajib dipilih.';

        //  Validasi Tanggal
        if (!tanggal) {
            errors.tanggal = 'Tanggal perolehan wajib diisi.';
        } else {
            const inputDate = new Date(tanggal);
            const today = new Date();
            today.setHours(0, 0, 0, 0); 
            if (inputDate > today) {
                errors.tanggal = 'Tanggal perolehan tidak boleh melebihi tanggal hari ini.';
            }
        }

        return errors;
    }

    form.addEventListener('submit', event => {
        event.preventDefault(); 
        
        const data = new FormData(form);
        const errors = validateForm(data);

        document.querySelectorAll('.error').forEach(el => el.textContent = '');
        form.querySelectorAll('[aria-invalid="true"]').forEach(el => el.removeAttribute('aria-invalid'));
        status.textContent = '';
        status.style.backgroundColor = 'transparent';

        if (Object.keys(errors).length > 0) {
            for (const [field, message] of Object.entries(errors)) {
                const errorSpan = document.querySelector(`#error-${field}`);
                if (errorSpan) errorSpan.textContent = message;
                
                const inputField = form.elements[field];
                if (inputField) inputField.setAttribute('aria-invalid', 'true');
            }
            
            const firstField = Object.keys(errors)[0];
            form.elements[firstField]?.focus();
            
            status.textContent = 'Gagal menyimpan! Periksa kembali data yang belum valid.';
            status.style.color = '#dc2626';
            status.style.backgroundColor = '#fee2e2';
            return;
        }

        // Kirim data ke backend API via fetch POST (Modul 11 Langkah 2 & 6)
        status.style.color = '#0053AA';
        status.style.backgroundColor = '#e0f2fe';
        status.textContent = 'Menyimpan data ke server...';

        const payload = {
            nama: data.get('nama'),
            kategori: data.get('kategori'),
            harga: parseInt(data.get('jumlah'), 10),
            kondisi: data.get('kondisi')
        };

        fetch('./api/komoditas.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(async res => {
            const resJson = await res.json().catch(() => ({}));
            if (!res.ok) {
                const errMsg = resJson.error?.message || `HTTP ${res.status}`;
                const detailErrors = resJson.error?.fields ? Object.values(resJson.error.fields).join(', ') : '';
                throw new Error(`${errMsg} ${detailErrors ? '(' + detailErrors + ')' : ''}`);
            }
            return resJson;
        })
        .then(resData => {
            status.style.color = '#16a34a';
            status.style.backgroundColor = '#dcfce7';
            status.textContent = `Berhasil! Komoditas "${resData.data.nama}" telah tersimpan ke basis data.`;
            form.reset();
            loadKomoditasFromApi(); // Refresh daftar komoditas di tabel
        })
        .catch(err => {
            console.error('Submit API error:', err);
            status.style.color = '#dc2626';
            status.style.backgroundColor = '#fee2e2';
            status.textContent = `Gagal menyimpan ke basis data: ${err.message}`;
        });
    });
}

// ==========================================
// 5. FUNGSI RENDER KOMPONEN UI (DIKEMBALIKAN KE VERSI ASLI YANG RAPI)
// ==========================================
function renderKomoditas() {
    const container = document.getElementById('komoditas-container');
    if (!container) return;
    container.innerHTML = '';

    komoditasData.forEach(item => {
        const badge = getBadgeConfig(item.status, item.selisih);
        // Struktur kartu dikembalikan utuh agar layout CSS slider Anda tidak hancur
        const html = `
            <div class="card">
                <div class="card-img-wrap"><img src="${item.img}" alt="${item.nama}"></div>
                <div class="card-title">${item.nama}</div>
                <div class="card-price">${formatRupiah(item.harga)}<span style="font-size:0.85rem; color:var(--text-muted); font-weight:500; margin-left:4px;">/kg</span></div>
                <div class="badge-container">
                    <div class="badge ${badge.class}">
                        <i class="fa-solid ${badge.icon}"></i> ${badge.text}
                    </div>
                    <span class="badge-note">dibanding harga sebelumnya</span>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function renderWilayah() {
    const container = document.getElementById('region-container');
    if (!container) return;
    container.innerHTML = '';
    
    wilayahData.forEach(wilayah => {
        const badge = getBadgeConfig(wilayah.status, wilayah.selisih);
        const html = `
            <div class="region-card">
                <div class="region-info">
                    <h4>Kecamatan ${wilayah.nama}</h4>
                    <div class="region-dates">
                        <div>14 Sep 2026 <strong>${formatRupiah(wilayah.h_kemarin)} / kg</strong></div>
                        <div>15 Sep 2026 <strong>${formatRupiah(wilayah.h_sekarang)} / kg</strong></div>
                    </div>
                </div>
                <div class="badge ${badge.class}">
                    <i class="fa-solid ${badge.icon}"></i> ${badge.text === 'Stabil' ? 'Stabil' : badge.text}
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function renderBerita() {
    const container = document.getElementById('berita-container');
    if (!container) return;
    container.innerHTML = '';
    
    beritaData.forEach(item => {
        const html = `
            <div class="card" style="min-width: 300px; text-align: left; align-items: flex-start;">
                <div class="card-img-wrap" style="height: 150px; width: 100%; border-radius: 8px; overflow: hidden; margin-bottom: 15px;">
                    <img src="${item.img}" alt="Berita" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 8px;">${item.tanggal}</div>
                <div class="card-title" style="font-size: 1.1rem; line-height: 1.4;">${item.judul}</div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function renderHET() {
    const container = document.getElementById('het-container');
    if (!container) return;
    container.innerHTML = '';
    
    hetData.forEach(item => {
        const html = `
            <tr>
                <td style="font-weight: 500;">${item.nama}</td>
                <td style="color: var(--primary); font-weight: 600;">${formatRupiah(item.harga)}</td>
                <td>${item.peraturan}</td>
            </tr>
        `;
        container.innerHTML += html;
    });
}

function setupSlider(trackId, prevBtnId, nextBtnId) {
    const track = document.getElementById(trackId);
    const btnPrev = document.getElementById(prevBtnId);
    const btnNext = document.getElementById(nextBtnId);

    if (track && btnPrev && btnNext) {
        btnNext.addEventListener('click', () => {
            track.scrollBy({ left: 320, behavior: 'smooth' });
        });

        btnPrev.addEventListener('click', () => {
            track.scrollBy({ left: -320, behavior: 'smooth' });
        });
    }
}

// ==========================================
// INTEGRASI MODUL 7: FETCH API, JSON, & ASYNC/AWAIT
// ==========================================

let beritaAPI = []; // Menampung cache data untuk filter pencarian client-side

// [Sesuai Modul 7] Fallback Data Lokal saat API Publik Tidak Tersedia
const USE_LOCAL_DATA = true; // Set 'true' agar menggunakan file JSON lokal di Laragon
const endpoint_berita = USE_LOCAL_DATA 
    ? './data/berita.json' 
    : 'https://jsonplaceholder.typicode.com/posts?_limit=5';

// [Langkah Praktikum 1-5] Async function untuk konsumsi REST API / JSON Lokal
async function loadBeritaAPI() {
    const container = document.getElementById('berita-container');
    const statusBox = document.getElementById('berita-status');
    const btnRetry = document.getElementById('btn-retry-berita');
    
    if (!container || !statusBox) return;

    // [Langkah 5] Set Loading State
    statusBox.textContent = 'Memuat berita terkini...';
    statusBox.style.color = '#0053AA';
    btnRetry.style.display = 'none';
    container.replaceChildren(); // Bersihkan container dengan aman

    try {
        // [Langkah 2] GET Request menggunakan Fetch API
        const response = await fetch(endpoint_berita);
        
        // [Langkah 3] Pengecekan response.ok
        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        // [Langkah 4] Parsing JSON
        const data = await response.json();
        
        // Memetakan data sesuai sumber (Lokal vs API Publik)
        beritaAPI = USE_LOCAL_DATA ? data : data.map(item => ({
            judul: item.title,
            tanggal: "Dipublikasikan Hari Ini",
            img: "https://images.unsplash.com/photo-1586201375761-83865001e8ac?w=400&q=80"
        }));

        statusBox.textContent = ''; // Hapus teks loading jika sukses
        renderBeritaList(beritaAPI); // Render hasil fetch ke DOM

    } catch (error) {
        // [Langkah 5] Set Error State & Munculkan Tombol Retry
        console.error("Fetch Error:", error);
        statusBox.textContent = 'Data gagal dimuat. Pastikan Anda menjalankan proyek via Localhost (Laragon).';
        statusBox.style.color = '#dc2626';
        
        // [Latihan 1] Menampilkan tombol retry ketika request gagal
        btnRetry.style.display = 'inline-block'; 
    }
}

// Fungsi pembantu untuk merender data berita secara dinamis
function renderBeritaList(dataList) {
    const container = document.getElementById('berita-container');
    if (!container) return;
    container.innerHTML = '';

    if (dataList.length === 0) {
        container.innerHTML = '<p style="color:var(--text-muted); text-align:center; width:100%;">Tidak ada berita yang cocok dengan pencarian.</p>';
        return;
    }

    dataList.forEach(item => {
        const html = `
            <div class="card" style="min-width: 300px; text-align: left; align-items: flex-start;">
                <div class="card-img-wrap" style="height: 150px; width: 100%; border-radius: 8px; overflow: hidden; margin-bottom: 15px;">
                    <img src="${item.img}" alt="Berita" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 8px;">${item.tanggal}</div>
                <div class="card-title" style="font-size: 1.1rem; line-height: 1.4; text-transform: capitalize;">${item.judul}</div>
            </div>
        `;
        container.innerHTML += html;
    });
}

// Inisialisasi Event untuk Latihan Modul 
function initBeritaEvents() {
    const btnRetry = document.getElementById('btn-retry-berita');
    const searchInput = document.getElementById('search-berita');

    // [Latihan 1] Event listener tombol retry memanggil fetch ulang
    if (btnRetry) {
        btnRetry.addEventListener('click', loadBeritaAPI);
    }

    // [Latihan 2] Filter client-side berdasarkan input tanpa memanggil API setiap keypress
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase().trim();
            const hasilFilter = beritaAPI.filter(berita => 
                berita.judul.toLowerCase().includes(keyword)
            );
            renderBeritaList(hasilFilter);
        });
    }
}