<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/database/koneksi.php';

if (!isset($_SESSION['login'], $_SESSION['id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int) $_SESSION['id'];

// =====================================
// DATA DANA AKTIF
// =====================================
$stmtDana = mysqli_prepare($conn, "
    SELECT *
    FROM danaawal
    WHERE user_id = ? AND status = 'aktif'
    LIMIT 1
");

mysqli_stmt_bind_param($stmtDana, "i", $user_id);
mysqli_stmt_execute($stmtDana);

$resultDana = mysqli_stmt_get_result($stmtDana);
$dataDana = mysqli_fetch_assoc($resultDana);

mysqli_stmt_close($stmtDana);

// =====================================
// DATA CATATAN PENGELUARAN
// =====================================
$stmtCatatan = mysqli_prepare($conn, "
    SELECT *
    FROM catatan_pengeluaran
    WHERE user_id = ?
    ORDER BY tanggal DESC, id_cp DESC
");

mysqli_stmt_bind_param($stmtCatatan, "i", $user_id);
mysqli_stmt_execute($stmtCatatan);

$queryCatatan = mysqli_stmt_get_result($stmtCatatan);
?>

<link rel="stylesheet" href="css/lihat_catatan.css">

<!-- ======================================
     CARD DANA
======================================= -->
<div class="card shadow mb-4">

  <div class="card-header bg-success text-white">
    <h5 class="mb-0">
      <i class="fas fa-wallet mr-2"></i>
      Dana Saya
    </h5>
  </div>

  <div class="card-body">

    <?php if ($dataDana): ?>

      <div class="row align-items-center">

        <div class="col-lg-6">
          <small class="text-muted">Saldo Saat Ini</small>

          <h2 class="text-success font-weight-bold my-2">
            Rp <?= number_format($dataDana['jumlah'], 0, ',', '.'); ?>
          </h2>

          <small class="text-muted">
            <i class="far fa-calendar-alt"></i>
            Dibuat:
            <?= date('d-m-Y H:i', strtotime($dataDana['created_at'])); ?>
          </small>
        </div>

        <div class="col-lg-6 text-lg-right mt-4 mt-lg-0">

          <button
            type="button"
            class="btn btn-primary"
            data-toggle="collapse"
            data-target="#formTambahDana">

            <i class="fas fa-plus"></i>
            Tambah Dana
          </button>

          <form
            action="/OGIKFINANC/proses/Proses logika/proses_dana_awal.php"
            method="POST"
            class="d-inline">

            <input type="hidden" name="action" value="reset">

            <button
              type="submit"
              class="btn btn-danger"
              onclick="return confirm('Yakin ingin mengakhiri dana ini? Dana akan dinonaktifkan.')">

              <i class="fas fa-power-off"></i>
              Reset Dana
            </button>

          </form>

        </div>

      </div>

      <!-- FORM TAMBAH DANA -->
      <div id="formTambahDana" class="collapse mt-4">
        <hr>

        <form
          action="/OGIKFINANC/proses/Proses logika/proses_dana_awal.php"
          method="POST">

          <input type="hidden" name="action" value="tambah">

          <div class="form-group">
            <label>Tambah Dana</label>

            <input
              type="text"
              name="jumlah"
              class="form-control format-rupiah"
              inputmode="numeric"
              autocomplete="off"
              placeholder="Masukkan nominal..."
              required>
          </div>

          <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i>
            Tambah Dana
          </button>

        </form>
      </div>

    <?php else: ?>

      <div class="alert alert-warning">
        <i class="fas fa-wallet"></i>
        Belum ada dana aktif. Silakan masukkan dana awal terlebih dahulu.
      </div>

      <form
        action="/OGIKFINANC/proses/Proses logika/proses_dana_awal.php"
        method="POST">

        <input type="hidden" name="action" value="tambah">

        <div class="form-group">
          <label>Dana Awal</label>

          <input
            type="text"
            name="jumlah"
            class="form-control format-rupiah"
            inputmode="numeric"
            autocomplete="off"
            placeholder="Masukkan dana awal..."
            required>
        </div>

        <button type="submit" class="btn btn-success">
          <i class="fas fa-save"></i>
          Simpan Dana Awal
        </button>

      </form>

    <?php endif; ?>

  </div>
</div>


<!-- ======================================
     CATATAN PENGELUARAN
======================================= -->
<div class="card shadow mb-4">

  <div class="card-header py-3">
    <h5 class="m-0 font-weight-bold text-primary">
      <i class="fas fa-book mr-2"></i>
      Catatan Pengeluaran
    </h5>
  </div>

  <div class="card-body">

    <div id="pesanEdit" class="alert d-none" role="alert"></div>

    <div class="table-responsive">

      <table
        class="table table-bordered"
        id="dataTable"
        width="100%"
        cellspacing="0">

        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Lokasi</th>
            <th>Jenis Barang</th>
            <th>Harga</th>
            <th>Metode Pembayaran</th>
            <th>Catatan</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>

        <tbody>

          <?php
          $no = 1;

          while ($row = mysqli_fetch_assoc($queryCatatan)):
          ?>

            <tr
              class="baris-catatan"
              data-id="<?= (int) $row['id_cp']; ?>"
              data-nama="<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES, 'UTF-8'); ?>"
              data-lokasi="<?= htmlspecialchars($row['lokasi'], ENT_QUOTES, 'UTF-8'); ?>"
              data-jenis="<?= htmlspecialchars($row['jenis_barang'], ENT_QUOTES, 'UTF-8'); ?>"
              data-metode="<?= htmlspecialchars($row['metode_pembayaran'], ENT_QUOTES, 'UTF-8'); ?>"
              data-catatan="<?= htmlspecialchars($row['catatan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

              <td><?= $no++; ?></td>

              <td>
                <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
              </td>

              <td class="kolom-nama">
                <?= htmlspecialchars($row['nama_barang']); ?>
              </td>

              <td class="kolom-lokasi">
                <?= htmlspecialchars($row['lokasi']); ?>
              </td>

              <td class="kolom-jenis">
                <?= htmlspecialchars($row['jenis_barang']); ?>
              </td>

              <td>
                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
              </td>

              <td class="kolom-metode">
                <?= htmlspecialchars($row['metode_pembayaran']); ?>
              </td>

              <td class="kolom-catatan">
                <?= htmlspecialchars($row['catatan'] ?? ''); ?>
              </td>

              <td class="text-center kolom-aksi">

                <button
                  type="button"
                  class="btn btn-warning btn-sm tombol-edit"
                  title="Edit">

                  <i class="fas fa-edit"></i>
                </button>

                <a
                  href="/OGIKFINANC/proses/Proses logika/hapus_catatan.php?id=<?= (int) $row['id_cp']; ?>"
                  class="btn btn-danger btn-sm"
                  title="Hapus"
                  onclick="return confirm('Yakin ingin menghapus data ini?')">

                  <i class="fas fa-trash"></i>
                </a>

              </td>

            </tr>

          <?php endwhile; ?>

        </tbody>

      </table>

    </div>

  </div>

  <div class="card-footer text-right">
    <a href="user.php" class="btn btn-primary">
      <i class="fas fa-arrow-left mr-1"></i>
      Kembali
    </a>
  </div>

</div>

<?php
mysqli_stmt_close($stmtCatatan);
?>


<!-- ======================================
     JAVASCRIPT INLINE EDIT
======================================= -->
<script>
  document.addEventListener('DOMContentLoaded', function() {

    const endpointEdit = '/OGIKFINANC/proses/Proses logika/edit_catatan.php';
    const pesanEdit = document.getElementById('pesanEdit');

    // Tampilkan pesan
    function tampilkanPesan(pesan, jenis) {
      pesanEdit.textContent = pesan;
      pesanEdit.className = 'alert alert-' + jenis;
    }

    // Membuat input
    function buatInput(nilai, nama) {
      const input = document.createElement('input');
      input.type = 'text';
      input.name = nama;
      input.className = 'form-control form-control-sm';
      input.value = nilai;
      return input;
    }

    // Membuat textarea
    function buatTextarea(nilai, nama) {
      const textarea = document.createElement('textarea');
      textarea.name = nama;
      textarea.className = 'form-control form-control-sm';
      textarea.rows = 2;
      textarea.value = nilai;
      return textarea;
    }

    // Kembalikan baris ke tampilan biasa
    function tampilkanBarisNormal(row) {

      row.querySelector('.kolom-nama').textContent = row.dataset.nama;
      row.querySelector('.kolom-lokasi').textContent = row.dataset.lokasi;
      row.querySelector('.kolom-jenis').textContent = row.dataset.jenis;
      row.querySelector('.kolom-metode').textContent = row.dataset.metode;
      row.querySelector('.kolom-catatan').textContent = row.dataset.catatan;

      row.querySelector('.kolom-aksi').innerHTML = `
            <button type="button"
                class="btn btn-warning btn-sm tombol-edit"
                title="Edit">
                <i class="fas fa-edit"></i>
            </button>

            <a href="/OGIKFINANC/proses/Proses logika/hapus_catatan.php?id=${row.dataset.id}"
                class="btn btn-danger btn-sm"
                title="Hapus"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="fas fa-trash"></i>
            </a>
        `;
    }

    // Aktifkan mode edit
    function aktifkanEdit(row) {

      const nama = row.dataset.nama;
      const lokasi = row.dataset.lokasi;
      const jenis = row.dataset.jenis;
      const metode = row.dataset.metode;
      const catatan = row.dataset.catatan;

      const kolomNama = row.querySelector('.kolom-nama');
      const kolomLokasi = row.querySelector('.kolom-lokasi');
      const kolomJenis = row.querySelector('.kolom-jenis');
      const kolomMetode = row.querySelector('.kolom-metode');
      const kolomCatatan = row.querySelector('.kolom-catatan');

      kolomNama.replaceChildren(buatInput(nama, 'nama_barang'));
      kolomLokasi.replaceChildren(buatInput(lokasi, 'lokasi'));
      kolomJenis.replaceChildren(buatInput(jenis, 'jenis_barang'));
      kolomMetode.replaceChildren(buatInput(metode, 'metode_pembayaran'));
      kolomCatatan.replaceChildren(buatTextarea(catatan, 'catatan'));

      row.querySelector('.kolom-aksi').innerHTML = `
            <button type="button" class="btn btn-success btn-sm tombol-simpan" title="Simpan">
                <i class="fas fa-save"></i>
            </button>

            <button type="button" class="btn btn-secondary btn-sm tombol-batal" title="Batal">
                <i class="fas fa-times"></i>
            </button>
        `;
    }

    // Klik tombol Edit, Simpan, atau Batal
    document.addEventListener('click', async function(event) {

      const tombolEdit = event.target.closest('.tombol-edit');
      const tombolSimpan = event.target.closest('.tombol-simpan');
      const tombolBatal = event.target.closest('.tombol-batal');

      if (tombolEdit) {

        const row = tombolEdit.closest('tr');

        // Tutup mode edit baris lain jika ada
        document.querySelectorAll('.baris-catatan').forEach(function(baris) {
          if (baris !== row && baris.dataset.editing === 'true') {
            tampilkanBarisNormal(baris);
            baris.dataset.editing = 'false';
          }
        });

        aktifkanEdit(row);
        row.dataset.editing = 'true';

        pesanEdit.classList.add('d-none');
      }

      if (tombolBatal) {

        const row = tombolBatal.closest('tr');

        tampilkanBarisNormal(row);
        row.dataset.editing = 'false';
      }

      if (tombolSimpan) {

        const row = tombolSimpan.closest('tr');

        const formData = new FormData();

        formData.append('id_cp', row.dataset.id);

        formData.append(
          'nama_barang',
          row.querySelector('[name="nama_barang"]').value.trim()
        );

        formData.append(
          'lokasi',
          row.querySelector('[name="lokasi"]').value.trim()
        );

        formData.append(
          'jenis_barang',
          row.querySelector('[name="jenis_barang"]').value.trim()
        );

        formData.append(
          'metode_pembayaran',
          row.querySelector('[name="metode_pembayaran"]').value.trim()
        );

        formData.append(
          'catatan',
          row.querySelector('[name="catatan"]').value.trim()
        );

        tombolSimpan.disabled = true;
        tombolSimpan.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {

          const response = await fetch(endpointEdit, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          const hasil = await response.json();

          if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal memperbarui catatan.');
          }

          // Perbarui data pada baris tanpa reload
          row.dataset.nama = formData.get('nama_barang');
          row.dataset.lokasi = formData.get('lokasi');
          row.dataset.jenis = formData.get('jenis_barang');
          row.dataset.metode = formData.get('metode_pembayaran');
          row.dataset.catatan = formData.get('catatan');

          tampilkanBarisNormal(row);
          row.dataset.editing = 'false';

          tampilkanPesan('Catatan berhasil diperbarui!', 'success');

        } catch (error) {

          tampilkanPesan(error.message, 'danger');

          tombolSimpan.disabled = false;
          tombolSimpan.innerHTML = '<i class="fas fa-save"></i>';

        }

      }

    });

  });
</script>