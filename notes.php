<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include __DIR__ . '/database/koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: /OGIKFINANC/login.php");
    exit;
}

// ID pengguna
$user_id = $_SESSION['id'];

// Ambil catatan berdasarkan pengguna
$query = mysqli_query($conn, "
    SELECT * FROM notes
    WHERE user_id = '$user_id'
    ORDER BY created_at DESC
");
?>

<!-- CSS NOTES -->
<link rel="stylesheet" href="/OGIKFINANC/css/notes.css">

<div class="card notes-card">

    <!-- HEADER -->
    <div class="notes-header">
        <h4>
            <i class="fas fa-sticky-note mr-2"></i>
            Catatan Saya
        </h4>
    </div>

    <div class="card-body notes-body">

        <!-- FORM TAMBAH CATATAN -->
        <form action="/OGIKFINANC/proses/Proses logika/proses_notes.php" method="POST">

            <input type="hidden" name="action" value="tambah">

            <div class="form-group">

                <label for="isi_note" class="font-weight-bold">
                    Tulis Catatan
                </label>

                <textarea
                    id="isi_note"
                    name="isi_note"
                    class="form-control auto-list notes-input"
                    rows="4"
                    placeholder="Tulis sesuatu..."
                    required></textarea>

            </div>

            <button type="submit" class="btn btn-success notes-save">
                <i class="fas fa-save"></i>
                Simpan Note
            </button>

        </form>

        <hr>

        <!-- CEK CATATAN KOSONG -->
        <?php if (mysqli_num_rows($query) == 0) { ?>

            <div class="notes-empty">
                <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                <p class="mb-0">Belum ada catatan.</p>
            </div>

        <?php } else { ?>

            <!-- GRID CATATAN -->
            <div class="notes-list">

                <?php while ($note = mysqli_fetch_assoc($query)) { ?>

                    <div class="notes-item">

                        <!-- TAMPILAN CATATAN -->
                        <div id="view<?= $note['id']; ?>">

                            <p class="notes-content mb-3" style="white-space: pre-line;">
                                <?= htmlspecialchars(
                                    $note['isi_note'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </p>

                            <small class="notes-date">
                                <i class="far fa-clock"></i>
                                Dibuat :
                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($note['created_at'])
                                ); ?>
                            </small>

                        </div>


                        <!-- FORM EDIT CATATAN -->
                        <div id="edit<?= $note['id']; ?>" style="display:none;">

                            <form
                                action="/OGIKFINANC/proses/Proses logika/proses_notes.php"
                                method="POST">

                                <input type="hidden" name="action" value="update">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $note['id']; ?>">

                                <textarea
                                    name="isi_note"
                                    class="form-control auto-list notes-input notes-edit-area mb-2"
                                    rows="4"
                                    required><?= htmlspecialchars(
                                                    $note['isi_note'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ); ?></textarea>

                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-save"></i>
                                    Simpan
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-secondary btn-sm"
                                    onclick="batalEdit(<?= $note['id']; ?>)">
                                    <i class="fas fa-times"></i>
                                    Batal
                                </button>

                            </form>

                        </div>


                        <!-- PEMISAH -->
                        <div class="notes-divider"></div>


                        <!-- TOMBOL AKSI -->
                        <div class="notes-actions">

                            <button
                                type="button"
                                class="btn btn-warning btn-sm"
                                onclick="editNote(<?= $note['id']; ?>)">
                                <i class="fas fa-edit"></i>
                                Edit
                            </button>

                            <a
                                href="/OGIKFINANC/proses/Proses logika/proses_notes.php?action=hapus&id=<?= $note['id']; ?>"
                                onclick="return confirm('Hapus catatan ini?')"
                                class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                                Hapus
                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </div>
</div>


<!-- JAVASCRIPT -->
<script>
    // TAMPILKAN FORM EDIT
    function editNote(id) {

        document.getElementById("view" + id).style.display = "none";

        document.getElementById("edit" + id).style.display = "block";

    }


    // BATAL EDIT
    function batalEdit(id) {

        document.getElementById("view" + id).style.display = "block";

        document.getElementById("edit" + id).style.display = "none";

    }


    // FITUR PENOMORAN OTOMATIS
    function installAutoList(el) {

        if (el.dataset.ready) return;

        el.dataset.ready = "1";

        el.addEventListener("keydown", function(e) {

            if (e.key !== "Enter") return;

            const pos = this.selectionStart;

            const before = this.value.substring(0, pos);

            const line = before.split("\n").pop();

            let m;


            // PENOMORAN ANGKA (1. 2. 3.)
            m = line.match(/^(\d+)\.\s*(.*)$/);

            if (m) {

                e.preventDefault();

                const next = parseInt(m[1]) + 1;

                this.setRangeText("\n" + next + ". ", pos, pos, "end");

                return;

            }


            // PENOMORAN HURUF (a. b. c.)
            m = line.match(/^([a-zA-Z])\.\s*(.*)$/);

            if (m) {

                e.preventDefault();

                const c = m[1];

                const next = String.fromCharCode(c.charCodeAt(0) + 1);

                this.setRangeText("\n" + next + ". ", pos, pos, "end");

                return;

            }


            // BULLET (-)
            m = line.match(/^\-\s*(.*)$/);

            if (m) {

                e.preventDefault();

                this.setRangeText("\n- ", pos, pos, "end");

                return;

            }


            // BULLET (*)
            m = line.match(/^\*\s*(.*)$/);

            if (m) {

                e.preventDefault();

                this.setRangeText("\n* ", pos, pos, "end");

            }

        });

    }


    // AKTIFKAN FITUR PADA SEMUA TEXTAREA
    document.querySelectorAll(".auto-list").forEach(installAutoList);
</script>