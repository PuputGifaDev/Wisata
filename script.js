// script.js - FINAL VERSION: Fix Reset Error + Data Tampil + Upload Aman

const API_URL = 'http://localhost/wisata/api.php';
let currentPage = { pelanggan: 1, paket_wisata: 1, pemesanan: 1, pembayaran: 1 };

function showSection(sectionId) {
    // Sembunyikan semua section
    document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');

    // Update tombol navbar aktif
    document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
    const activeBtn = Array.from(document.querySelectorAll('.nav-btn')).find(btn => 
        btn.getAttribute('onclick').includes(sectionId)
    );
    if (activeBtn) activeBtn.classList.add('active');

    // Load konten sesuai section
    if (sectionId === 'dashboard') {
        loadDashboard();
    } else {
        // Default buka tab Form, lalu load data daftar
        openTab(null, `form-${sectionId}`);
        loadData(sectionId, currentPage[sectionId] || 1);
    }
}

function openTab(evt, tabName) {
    const sectionId = document.querySelector('.section.active').id;

    // Sembunyikan semua tab content
    document.querySelectorAll(`#${sectionId} .tab-content`).forEach(content => {
        content.classList.remove('active');
    });

    // Nonaktifkan semua tab button
    document.querySelectorAll(`#${sectionId} .tab-btn`).forEach(btn => {
        btn.classList.remove('active');
    });

    // Tampilkan tab yang dipilih
    document.getElementById(tabName).classList.add('active');
    if (evt) evt.currentTarget.classList.add('active');

    // Jika buka tab "Daftar", load data
    if (tabName.includes('list-')) {
        const resource = sectionId;
        loadData(resource, currentPage[resource] || 1);
    }
}

async function loadDashboard() {
    try {
        const res = await fetch(`${API_URL}?resource=dashboard&action=summary`);
        const data = await res.json();
        document.getElementById('total-pelanggan').textContent = data.total_pelanggan || 0;
        document.getElementById('total-paket').textContent = data.total_paket || 0;
        document.getElementById('total-pemesanan').textContent = data.total_pemesanan || 0;
        document.getElementById('total-pendapatan').textContent = 'Rp ' + (data.total_pendapatan || 0).toLocaleString('id-ID');
        document.getElementById('pending').textContent = data.pending || 0;
        document.getElementById('confirmed').textContent = data.confirmed || 0;
    } catch (err) {
        console.error('Error load dashboard:', err);
    }
}

async function loadData(resource, page = 1) {
    currentPage[resource] = page;
    try {
        const res = await fetch(`${API_URL}?resource=${resource}&action=read&page=${page}&limit=10`);
        if (!res.ok) throw new Error('Gagal ambil data');
        const result = await res.json();

        const tbody = document.querySelector(`#table-${resource} tbody`);
        tbody.innerHTML = '';

        if (result.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="10" style="text-align:center; padding:30px;">Tidak ada data</td></tr>';
            return;
        }

        result.data.forEach(item => {
            const tr = document.createElement('tr');
            Object.keys(item).forEach(key => {
                const td = document.createElement('td');
                if (key === 'bukti_pembayaran' && item[key]) {
                    td.innerHTML = `<a href="${item[key]}" target="_blank"></a>`;
                } else {
                    td.textContent = item[key] ?? '-';
                }
                tr.appendChild(td);
            });
            const actionTd = document.createElement('td');
            actionTd.innerHTML = `
                <button class="edit" onclick="editData('${resource}', ${item.id})">✏️ Edit</button>
                <button class="delete" onclick="deleteData('${resource}', ${item.id})">🗑️ Hapus</button>
            `;
            tr.appendChild(actionTd);
            tbody.appendChild(tr);
        });

        // Pagination sederhana
        const paginationDiv = document.getElementById(`pagination-${resource}`);
        if (paginationDiv) {
            const totalPages = Math.ceil(result.total / 10);
            paginationDiv.innerHTML = `
                <button onclick="loadData('${resource}', ${page - 1})" ${page <= 1 ? 'disabled' : ''}>« Sebelumnya</button>
                <span>Halaman ${page} dari ${totalPages}</span>
                <button onclick="loadData('${resource}', ${page + 1})" ${page >= totalPages ? 'disabled' : ''}>Berikutnya »</button>
            `;
        }
    } catch (err) {
        alert('Gagal memuat data: ' + err.message);
        console.error(err);
    }
}

async function uploadBukti(resource) {
    const fileInput = document.getElementById(`bukti_file-${resource}`);
    if (!fileInput || !fileInput.files.length) {
        alert('Pilih file terlebih dahulu!');
        return;
    }

    const formData = new FormData();
    formData.append('bukti', fileInput.files[0]);

    try {
        const res = await fetch(`${API_URL}?resource=pembayaran&action=upload`, {
            method: 'POST',
            body: formData
        });

        const text = await res.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            console.error('Respons bukan JSON:', text);
            alert('Error server: ' + text.substring(0, 200));
            return;
        }

        if (result.path) {
            document.getElementById(`bukti_pembayaran-${resource}`).value = result.path;
            document.getElementById(`preview-bukti-${resource}`).innerHTML = 
                `<img src="${result.path}" style="max-width:100%; border-radius:10px; margin-top:15px; box-shadow:0 8px 20px rgba(0,0,0,0.6);">`;
            alert('Upload berhasil!');
        } else {
            alert('Gagal: ' + result.error);
        }
    } catch (err) {
        alert('Koneksi error: ' + err.message);
    }
}

async function saveData(resource) {
    const id = document.getElementById(`id-${resource}`)?.value || '';
    const form = document.getElementById(`form-${resource}`);
    const inputs = form.querySelectorAll('input:not([type=hidden]):not([type=file]), textarea, select');
    
    const data = {};
    inputs.forEach(input => {
        const fieldName = input.id.replace(`-${resource}`, '');
        data[fieldName] = input.value;
    });

    // Tambah bukti jika ada
    const bukti = document.getElementById(`bukti_pembayaran-${resource}`);
    if (bukti && bukti.value) {
        data.bukti_pembayaran = bukti.value;
    }

    const method = id ? 'PUT' : 'POST';
    const url = id 
        ? `${API_URL}?resource=${resource}&action=update&id=${id}`
        : `${API_URL}?resource=${resource}&action=create`;

    try {
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        alert(result.message || 'Berhasil disimpan!');
        clearForm(resource);
        loadData(resource);
        loadDashboard();
    } catch (err) {
        alert('Gagal simpan: ' + err.message);
    }
}

function clearForm(resource) {
    const form = document.getElementById(`form-${resource}`);
    if (form && typeof form.reset === 'function') {
        form.reset();
    }
    document.getElementById(`id-${resource}`).value = '';
    const preview = document.getElementById(`preview-bukti-${resource}`);
    if (preview) preview.innerHTML = '';
}

async function editData(resource, id) {
    try {
        const res = await fetch(`${API_URL}?resource=${resource}&action=read&id=${id}`);
        const item = await res.json();

        Object.keys(item).forEach(key => {
            const el = document.getElementById(`${key}-${resource}`);
            if (el) el.value = item[key] || '';
        });
        document.getElementById(`id-${resource}`).value = id;

        // Tampilkan preview bukti jika ada
        if (item.bukti_pembayaran) {
            const preview = document.getElementById(`preview-bukti-${resource}`);
            if (preview) {
                preview.innerHTML = `<img src="${item.bukti_pembayaran}" style="max-width:100%; border-radius:10px; margin-top:15px;">`;
            }
        }

        // Pindah ke tab Form
        openTab(null, `form-${resource}`);
    } catch (err) {
        alert('Gagal load data edit');
    }
}

async function deleteData(resource, id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        try {
            await fetch(`${API_URL}?resource=${resource}&action=delete&id=${id}`, { method: 'DELETE' });
            alert('Data berhasil dihapus');
            loadData(resource);
            loadDashboard();
        } catch (err) {
            alert('Gagal hapus');
        }
    }
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
    showSection('dashboard');
});