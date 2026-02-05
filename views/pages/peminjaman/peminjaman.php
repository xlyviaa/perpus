<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="row">
  <div class="col-lg-5"> <div class="card shadow-sm p-4">
      <form>
        <div class="mb-3">
          <label for="searchAnggota" class="form-label fw-bold">Nama Anggota</label>
          <div class="input-group">
            <input type="text" class="form-control" id="searchAnggota" placeholder="Masukkan nama atau ID...">
            <button class="btn btn-primary" type="button" onclick="cariData('anggota')">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="mb-3">
          <label for="searchBuku" class="form-label fw-bold">Nama Buku</label>
          <div class="input-group">
            <input type="text" class="form-control" id="searchBuku" placeholder="Judul buku atau ISBN...">
            <button class="btn btn-primary" type="button" onclick="cariData('buku')">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="text-muted d-block small fw-bold">TANGGAL PINJAM</label>
            <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>">
          </div>

          <div class="col-md-6 mb-3">
            <label class="text-muted d-block small fw-bold">DURASI (HARI)</label>
            <input type="number" name="durasi" class="form-control" placeholder="0">
          </div>
        </div>
        
        <hr>
        <button type="submit" class="btn btn-success w-100">  Simpan Pinjaman
        </button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-journal-text text-primary me-2"></i>Data Peminjaman Aktif
        </h5>
        <div class="badge bg-primary-subtle text-primary px-3 rounded-pill">Total: 2 Transaksi</div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr class="text-muted small uppercase">
                        <th class="ps-4 py-3" style="width: 30%;">Status & Peminjam</th>
                        <th style="width: 30%;">Informasi Buku</th>
                        <th style="width: 25%;">Waktu Pinjam</th>
                        <th class="text-center" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark mb-0">Rendi Pangalila</div>
                            <div class="text-muted small">ID Anggota: AGT-202401</div>
                            <span class="badge bg-success-subtle text-success mt-2 border border-success-subtle fw-medium" style="font-size: 0.7rem;">
                                <i class="bi bi-dot"></i> DIPINJAM
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark mb-0">Psikologi Uang</div>
                            <div class="text-muted small italic">Morgan Housel</div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="small d-flex align-items-center">
                                    <i class="bi bi-calendar-check me-2 text-muted"></i> 29 Jan 2026
                                </span>
                                <span class="small d-flex align-items-center text-danger fw-bold">
                                    <i class="bi bi-calendar-x me-2"></i> 05 Feb 2026
                                </span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm border rounded bg-white">
                                <button class="btn btn-link btn-sm text-success p-2" title="Kembalikan Buku">
                                    <i class="bi bi-check2-circle fs-5"></i>
                                </button>
                                <button class="btn btn-link btn-sm text-primary p-2 border-start" title="Edit Transaksi">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-4 text-bg-light-subtle">
                            <div class="fw-bold text-dark mb-0">Siska Kohl</div>
                            <div class="text-muted small">ID Anggota: AGT-202409</div>
                            <span class="badge bg-danger-subtle text-danger mt-2 border border-danger-subtle fw-medium" style="font-size: 0.7rem;">
                                <i class="bi bi-exclamation-triangle"></i> TERLAMBAT
                            </span>
                        </td>
                        <td>
                          </div>
</div>

<script>
  // Fungsi sederhana untuk menangani klik tombol cari
  function cariData(tipe) {
    if(tipe === 'anggota') {
      const nama = document.getElementById('searchAnggota').value;
      alert('Mencari anggota: ' + (nama || 'Semua data'));
      // Di sini Anda bisa memanggil Modal atau AJAX untuk mencari ke database
    } else {
      const buku = document.getElementById('searchBuku').value;
      alert('Mencari buku: ' + (buku || 'Semua data'));
    }
  }
</script>