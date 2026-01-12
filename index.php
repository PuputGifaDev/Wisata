<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Biro Wisata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar Horizontal di Atas -->
    <nav class="navbar">
        <div class="navbar-brand">
            <h2>🌴 Biro Wisata</h2>
        </div>
        <div class="nav-menu">
            <button class="nav-btn active" onclick="showSection('dashboard')">🏠 Dashboard</button>
            <button class="nav-btn" onclick="showSection('pelanggan')">👥 Pelanggan</button>
            <button class="nav-btn" onclick="showSection('paket_wisata')">🎒 Paket Wisata</button>
            <button class="nav-btn" onclick="showSection('pemesanan')">📅 Pemesanan</button>
            <button class="nav-btn" onclick="showSection('pembayaran')">💳 Pembayaran</button>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="main-content">

        <!-- DASHBOARD SECTION -->
        <section id="dashboard" class="section active">
            <header class="page-header">
                <h1>Dashboard Manajemen Biro Wisata</h1>
                <p>Kelola data dengan mudah dan cepat</p>
            </header>
            <div class="dashboard-cards">
                <div class="card"><h3>Total Pelanggan</h3><p id="total-pelanggan">0</p></div>
                <div class="card"><h3>Total Paket Wisata</h3><p id="total-paket">0</p></div>
                <div class="card"><h3>Total Pemesanan</h3><p id="total-pemesanan">0</p></div>
                <div class="card"><h3>Total Pendapatan</h3><p id="total-pendapatan">Rp 0</p></div>
                <div class="card pending"><h3>Pemesanan Pending</h3><p id="pending">0</p></div>
                <div class="card confirmed"><h3>Pemesanan Confirmed</h3><p id="confirmed">0</p></div>
            </div>
        </section>

        <!-- PELANGGAN SECTION -->
        <section id="pelanggan" class="section">
            <header class="page-header">
                <h1>Kelola Pelanggan</h1>
            </header>
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab(event, 'form-pelanggan')">Form Pelanggan</button>
                <button class="tab-btn" onclick="openTab(event, 'list-pelanggan')">Daftar Pelanggan</button>
            </div>
            <div id="form-pelanggan" class="tab-content active">
                <div class="form-card">
                    <form id="form-pelanggan">
                        <input type="hidden" id="id-pelanggan">
                        <label>Nama Lengkap</label>
                        <input type="text" id="nama-pelanggan" required>
                        <label>Email</label>
                        <input type="email" id="email-pelanggan">
                        <label>Telepon</label>
                        <input type="text" id="telepon-pelanggan">
                        <label>Alamat</label>
                        <textarea id="alamat-pelanggan"></textarea>
                        <div class="form-actions">
                            <button type="button" onclick="saveData('pelanggan')">💾 Simpan</button>
                            <button type="button" onclick="clearForm('pelanggan')">❌ Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="list-pelanggan" class="tab-content">
                <div class="table-card">
                    <table id="table-pelanggan">
                        <thead>
                            <tr>
                                <th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Tgl Daftar</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="pagination" id="pagination-pelanggan"></div>
                </div>
            </div>
        </section>

        <!-- PAKET WISATA SECTION -->
        <section id="paket_wisata" class="section">
            <header class="page-header">
                <h1>Kelola Paket Wisata</h1>
            </header>
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab(event, 'form-paket_wisata')">Form Paket</button>
                <button class="tab-btn" onclick="openTab(event, 'list-paket_wisata')">Daftar Paket</button>
            </div>
            <div id="form-paket_wisata" class="tab-content active">
                <div class="form-card">
                    <form id="form-paket_wisata">
                        <input type="hidden" id="id-paket_wisata">
                        <label>Nama Paket</label><input type="text" id="nama_paket-paket_wisata" required>
                        <label>Deskripsi</label><textarea id="deskripsi-paket_wisata"></textarea>
                        <label>Destinasi</label><input type="text" id="destinasi-paket_wisata">
                        <label>Durasi (Hari)</label><input type="number" id="durasi_hari-paket_wisata">
                        <label>Harga (Rp)</label><input type="number" step="0.01" id="harga-paket_wisata">
                        <label>Kuota</label><input type="number" id="kuota-paket_wisata">
                        <label>Tersedia</label>
                        <select id="tersedia-paket_wisata"><option value="1">Ya</option><option value="0">Tidak</option></select>
                        <div class="form-actions">
                            <button type="button" onclick="saveData('paket_wisata')">💾 Simpan</button>
                            <button type="button" onclick="clearForm('paket_wisata')">❌ Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="list-paket_wisata" class="tab-content">
                <div class="table-card">
                    <table id="table-paket_wisata">
                        <thead>
                            <tr><th>ID</th><th>Nama Paket</th><th>Destinasi</th><th>Durasi</th><th>Harga</th><th>Kuota</th><th>Tersedia</th><th>Aksi</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="pagination" id="pagination-paket_wisata"></div>
                </div>
            </div>
        </section>

        <!-- PEMESANAN SECTION -->
        <section id="pemesanan" class="section">
            <header class="page-header">
                <h1>Kelola Pemesanan</h1>
            </header>
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab(event, 'form-pemesanan')">Form Pemesanan</button>
                <button class="tab-btn" onclick="openTab(event, 'list-pemesanan')">Daftar Pemesanan</button>
            </div>
            <div id="form-pemesanan" class="tab-content active">
                <div class="form-card">
                    <form id="form-pemesanan">
                        <input type="hidden" id="id-pemesanan">
                        <label>ID Pelanggan</label><input type="number" id="pelanggan_id-pemesanan" required>
                        <label>ID Paket Wisata</label><input type="number" id="paket_wisata_id-pemesanan" required>
                        <label>Tanggal Keberangkatan</label><input type="date" id="tanggal_keberangkatan-pemesanan" required>
                        <label>Jumlah Peserta</label><input type="number" id="jumlah_peserta-pemesanan" required>
                        <label>Total Harga</label><input type="number" step="0.01" id="total_harga-pemesanan">
                        <label>Status</label>
                        <select id="status-pemesanan">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <label>Catatan</label><textarea id="catatan-pemesanan"></textarea>
                        <div class="form-actions">
                            <button type="button" onclick="saveData('pemesanan')">💾 Simpan</button>
                            <button type="button" onclick="clearForm('pemesanan')">❌ Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="list-pemesanan" class="tab-content">
                <div class="table-card">
                    <table id="table-pemesanan">
                        <thead>
                            <tr><th>ID</th><th>ID Pelanggan</th><th>ID Paket</th><th>Tgl Keberangkatan</th><th>Peserta</th><th>Total Harga</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="pagination" id="pagination-pemesanan"></div>
                </div>
            </div>
        </section>

        <!-- PEMBAYARAN SECTION -->
        <section id="pembayaran" class="section">
            <header class="page-header">
                <h1>Kelola Pembayaran</h1>
            </header>
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab(event, 'form-pembayaran')">Form Pembayaran</button>
                <button class="tab-btn" onclick="openTab(event, 'list-pembayaran')">Daftar Pembayaran</button>
            </div>
            <div id="form-pembayaran" class="tab-content active">
                <div class="form-card">
                    <form id="form-pembayaran">
                        <input type="hidden" id="id-pembayaran">
                        <label>ID Pemesanan</label><input type="number" id="pemesanan_id-pembayaran" required>
                        <label>Jumlah Bayar</label><input type="number" step="0.01" id="jumlah_bayar-pembayaran" required>
                        <label>Metode Pembayaran</label>
                        <select id="metode_pembayaran-pembayaran">
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="kartu_kredit">Kartu Kredit</option>
                            <option value="cash">Cash</option>
                            <option value="ewallet">E-Wallet</option>
                        </select>
                        <label>Status</label>
                        <select id="status-pembayaran">
                            <option value="dp">DP</option>
                            <option value="lunas">Lunas</option>
                            <option value="belum_lunas">Belum Lunas</option>
                        </select>
                        <label>Bukti Pembayaran</label>
                        <input type="file" id="bukti_file-pembayaran" accept="image/*,application/pdf">
                        <button type="button" onclick="uploadBukti('pembayaran')">📤 Upload Bukti</button>
                        <input type="hidden" id="bukti_pembayaran-pembayaran">
                        <div id="preview-bukti-pembayaran"></div>
                        <div class="form-actions">
                            <button type="button" onclick="saveData('pembayaran')">💾 Simpan</button>
                            <button type="button" onclick="clearForm('pembayaran')">❌ Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="list-pembayaran" class="tab-content">
                <div class="table-card">
                    <table id="table-pembayaran">
                        <thead>
                            <tr><th>ID</th><th>ID Pemesanan</th><th>Jumlah</th><th>Tgl Bayar</th><th>Metode</th><th>Status</th><th>Bukti</th><th>Aksi</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="pagination" id="pagination-pembayaran"></div>
                </div>
            </div>
        </section>

    </main>

    <script src="script.js"></script>
</body>
</html>