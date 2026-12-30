<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $kode     = mysqli_real_escape_string($conn, $_POST['kode_anggota']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $hp       = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $kelompok = mysqli_real_escape_string($conn, $_POST['nama_kelompok']);
    $nominal  = (int)$_POST['nominal_setoran'];
    $bayar    = mysqli_real_escape_string($conn, $_POST['status_bayar']);
    $menang   = mysqli_real_escape_string($conn, $_POST['status_menang']);
    $tgl      = date('Y-m-d');

    mysqli_query($conn, "INSERT INTO peserta_arisan (kode_anggota, nama_lengkap, no_hp, nama_kelompok, nominal_setoran, status_bayar, status_menang, tanggal_daftar) 
                         VALUES ('$kode', '$nama', '$hp', '$kelompok', '$nominal', '$bayar', '$menang', '$tgl')");
    header("Location: peserta.php?pesan=berhasil_tambah");
    exit;
}

if (isset($_POST['update'])) {
    $id       = (int)$_POST['id_peserta'];
    $kode     = mysqli_real_escape_string($conn, $_POST['kode_anggota']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $hp       = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $kelompok = mysqli_real_escape_string($conn, $_POST['nama_kelompok']);
    $nominal  = (int)$_POST['nominal_setoran'];
    $bayar    = mysqli_real_escape_string($conn, $_POST['status_bayar']);
    $menang   = mysqli_real_escape_string($conn, $_POST['status_menang']);

    mysqli_query($conn, "UPDATE peserta_arisan SET 
                         kode_anggota='$kode', nama_lengkap='$nama', no_hp='$hp', 
                         nama_kelompok='$kelompok', nominal_setoran='$nominal', 
                         status_bayar='$bayar', status_menang='$menang' 
                         WHERE id_peserta='$id'");
    header("Location: peserta.php?pesan=berhasil_update");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM peserta_arisan WHERE id_peserta='$id'");
    header("Location: peserta.php?pesan=berhasil_hapus");
    exit;
}

$edit_mode = false;
$data_edit = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_edit = (int)$_GET['edit'];
    $q_edit = mysqli_query($conn, "SELECT * FROM peserta_arisan WHERE id_peserta='$id_edit'");
    $data_edit = mysqli_fetch_assoc($q_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peserta Arisan (CRUD) - SinarAris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); color: white; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 12px 18px; display: block; border-radius: 8px; margin: 5px 12px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #0d9488; color: #fff; font-weight: 500; }
        .card-fintech { border: none; border-radius: 14px; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar">
            <div class="p-3 text-center border-bottom border-secondary border-opacity-50">
                <h5 class="mb-0 fw-bold text-info"><i class="bi bi-shield-check"></i> SinarAris</h5>
                <small class="text-light opacity-75">Fintech Arisan Mikro</small>
            </div>
            <div class="mt-3">
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="peserta.php" class="active"><i class="bi bi-people-fill me-2"></i> Kelola Peserta (CRUD)</a>
            </div>
        </div>

        <div class="col-md-10 p-4">
            <h3 class="fw-bold mb-3 text-dark">Manajemen Peserta & Setoran Arisan (CRUD)</h3>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <?php 
                        if ($_GET['pesan'] == 'berhasil_tambah') echo "Data peserta berhasil ditambahkan!";
                        if ($_GET['pesan'] == 'berhasil_update') echo "Data peserta berhasil diperbarui!";
                        if ($_GET['pesan'] == 'berhasil_hapus') echo "Data peserta berhasil dihapus!";
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-fintech p-4 bg-white">
                        <h5 class="fw-bold mb-3">
                            <?= $edit_mode ? '<i class="bi bi-pencil-square text-warning"></i> Edit Data Peserta' : '<i class="bi bi-plus-circle-fill text-primary"></i> Tambah Peserta Baru' ?>
                        </h5>
                        <form method="POST" action="peserta.php">
                            <?php if ($edit_mode): ?>
                                <input type="hidden" name="id_peserta" value="<?= $data_edit['id_peserta'] ?>">
                            <?php endif; ?>

                            <div class="mb-2">
                                <label class="form-label small fw-bold">Kode Anggota</label>
                                <input type="text" name="kode_anggota" class="form-control" placeholder="Contoh: ARS-011" value="<?= $edit_mode ? htmlspecialchars($data_edit['kode_anggota']) : '' ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" value="<?= $edit_mode ? htmlspecialchars($data_edit['nama_lengkap']) : '' ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= $edit_mode ? htmlspecialchars($data_edit['no_hp']) : '' ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Kelompok Arisan</label>
                                <input type="text" name="nama_kelompok" class="form-control" placeholder="Contoh: UMKM Pasar Pagi" value="<?= $edit_mode ? htmlspecialchars($data_edit['nama_kelompok']) : '' ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Nominal Setoran (Rp)</label>
                                <input type="number" name="nominal_setoran" class="form-control" placeholder="250000" value="<?= $edit_mode ? $data_edit['nominal_setoran'] : '' ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Status Pembayaran</label>
                                <select name="status_bayar" class="form-select">
                                    <option value="Lunas" <?= ($edit_mode && $data_edit['status_bayar'] == 'Lunas') ? 'selected' : '' ?>>Lunas</option>
                                    <option value="Belum Bayar" <?= ($edit_mode && $data_edit['status_bayar'] == 'Belum Bayar') ? 'selected' : '' ?>>Belum Bayar</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Status Giliran Arisan</label>
                                <select name="status_menang" class="form-select">
                                    <option value="Belum Dapat" <?= ($edit_mode && $data_edit['status_menang'] == 'Belum Dapat') ? 'selected' : '' ?>>Belum Dapat</option>
                                    <option value="Sudah Dapat" <?= ($edit_mode && $data_edit['status_menang'] == 'Sudah Dapat') ? 'selected' : '' ?>>Sudah Dapat</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <?php if ($edit_mode): ?>
                                    <button type="submit" name="update" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                                    <a href="peserta.php" class="btn btn-outline-secondary">Batal</a>
                                <?php else: ?>
                                    <button type="submit" name="tambah" class="btn btn-primary fw-bold">Simpan Data</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-fintech p-4 bg-white">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <h5 class="fw-bold mb-0"><i class="bi bi-table text-primary"></i> Daftar Peserta Arisan</h5>
                            <div class="d-flex gap-2">
                                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari nama / kode / kelompok...">
                                <select id="filterStatus" class="form-select form-select-sm" style="width: auto;">
                                    <option value="">Semua Status</option>
                                    <option value="Lunas">Lunas</option>
                                    <option value="Belum Bayar">Belum Bayar</option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="tabelPeserta">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama & HP</th>
                                        <th>Kelompok</th>
                                        <th>Setoran</th>
                                        <th>Bayar</th>
                                        <th>Giliran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($conn, "SELECT * FROM peserta_arisan ORDER BY id_peserta DESC");
                                    while ($row = mysqli_fetch_assoc($query)):
                                    ?>
                                    <tr data-status="<?= htmlspecialchars($row['status_bayar']) ?>">
                                        <td><span class="fw-bold"><?= htmlspecialchars($row['kode_anggota']) ?></span></td>
                                        <td>
                                            <?= htmlspecialchars($row['nama_lengkap']) ?><br>
                                            <small class="text-muted"><?= htmlspecialchars($row['no_hp']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_kelompok']) ?></td>
                                        <td>Rp <?= number_format($row['nominal_setoran'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($row['status_bayar'] == 'Lunas'): ?>
                                                <span class="badge bg-success">Lunas</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Belum Bayar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status_menang'] == 'Sudah Dapat'): ?>
                                                <span class="badge bg-info text-dark">Sudah Dapat</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Belum Dapat</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="peserta.php?edit=<?= $row['id_peserta'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="peserta.php?hapus=<?= $row['id_peserta'] ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
const searchInput = document.getElementById('searchInput');
const filterStatus = document.getElementById('filterStatus');
const rows = document.querySelectorAll('#tabelPeserta tbody tr');

function filterTable() {
    const keyword = searchInput.value.toLowerCase();
    const status = filterStatus.value;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const rowStatus = row.getAttribute('data-status');
        const matchText = text.includes(keyword);
        const matchStatus = (status === '' || rowStatus === status);
        row.style.display = (matchText && matchStatus) ? '' : 'none';
    });
}

searchInput.addEventListener('keyup', filterTable);
filterStatus.addEventListener('change', filterTable);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>