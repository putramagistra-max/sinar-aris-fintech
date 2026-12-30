<?php
include 'koneksi.php';

$q_total_peserta = mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta_arisan");
$total_peserta = mysqli_fetch_assoc($q_total_peserta)['total'] ?? 0;

$q_total_dana = mysqli_query($conn, "SELECT SUM(nominal_setoran) as total FROM peserta_arisan WHERE status_bayar='Lunas'");
$total_dana = mysqli_fetch_assoc($q_total_dana)['total'] ?? 0;

$q_target_dana = mysqli_query($conn, "SELECT SUM(nominal_setoran) as total FROM peserta_arisan");
$target_dana = mysqli_fetch_assoc($q_target_dana)['total'] ?? 0;

$q_lunas = mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta_arisan WHERE status_bayar='Lunas'");
$total_lunas = mysqli_fetch_assoc($q_lunas)['total'] ?? 0;

$q_belum = mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta_arisan WHERE status_bayar='Belum Bayar'");
$total_belum = mysqli_fetch_assoc($q_belum)['total'] ?? 0;

$persen_lunas = ($total_peserta > 0) ? round(($total_lunas / $total_peserta) * 100) : 0;

$labels_kelompok = [];
$data_kelompok = [];
$q_kelompok = mysqli_query($conn, "SELECT nama_kelompok, SUM(CASE WHEN status_bayar='Lunas' THEN nominal_setoran ELSE 0 END) as dana_lunas FROM peserta_arisan GROUP BY nama_kelompok");
while ($row_k = mysqli_fetch_assoc($q_kelompok)) {
    $labels_kelompok[] = $row_k['nama_kelompok'];
    $data_kelompok[] = (int)$row_k['dana_lunas'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SinarAris - Dashboard Admin Fintech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f1f5f9; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); color: white; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 12px 18px; display: block; border-radius: 8px; margin: 5px 12px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #0d9488; color: #fff; font-weight: 500; }
        .card-fintech { border: none; border-radius: 14px; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card-fintech:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(15, 23, 42, 0.09); }
        .hero-fintech { background: linear-gradient(135deg, #0f766e 0%, #0284c7 100%); color: white; border-radius: 14px; }
        @media print {
            .sidebar, .no-print { display: none !important; }
            .col-md-10 { width: 100% !important; padding: 0 !important; }
            body { background: #fff; }
        }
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
                <a href="index.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="peserta.php"><i class="bi bi-people-fill me-2"></i> Kelola Peserta (CRUD)</a>
            </div>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h3 class="fw-bold mb-0 text-dark">Dashboard Utama Admin</h3>
                    <p class="text-muted mb-0">Pemantauan kas, pelunasan iuran & pencairan arisan UMKM</p>
                </div>
                <div class="d-flex align-items-center gap-2 no-print">
                    <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-3">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan
                    </button>
                    <span class="badge bg-dark px-3 py-2 rounded-3"><i class="bi bi-person-circle me-1"></i> Admin SinarAris</span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card card-fintech hero-fintech p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="opacity-75">Dana Terkumpul (Siap Cair)</small>
                                <h4 class="fw-bold mt-1 mb-1">Rp <?= number_format($total_dana, 0, ',', '.') ?></h4>
                                <small class="opacity-75">Target: Rp <?= number_format($target_dana, 0, ',', '.') ?></small>
                            </div>
                            <i class="bi bi-wallet2 fs-2 opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-fintech bg-white p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Total Peserta</small>
                                <h4 class="fw-bold mt-1 mb-1 text-dark"><?= $total_peserta ?> Orang</h4>
                                <small class="text-teal fw-semibold" style="color:#0d9488;">Tingkat bayar: <?= $persen_lunas ?>%</small>
                            </div>
                            <i class="bi bi-people fs-2 text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-fintech bg-white p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Sudah Lunas</small>
                                <h4 class="fw-bold mt-1 mb-1 text-success"><?= $total_lunas ?> Orang</h4>
                                <small class="text-muted">Iuran terverifikasi</small>
                            </div>
                            <i class="bi bi-check-circle-fill fs-2 text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-fintech bg-white p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Belum Bayar</small>
                                <h4 class="fw-bold mt-1 mb-1 text-danger"><?= $total_belum ?> Orang</h4>
                                <small class="text-muted">Menunggu setoran</small>
                            </div>
                            <i class="bi bi-exclamation-circle-fill fs-2 text-danger opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <div class="card card-fintech bg-white p-3 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-1"></i> Proporsi Status Pembayaran</h6>
                        <div style="max-height: 240px; display:flex; justify-content:center;">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card card-fintech bg-white p-3 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-success me-1"></i> Dana Lunas per Kelompok Arisan (Rp)</h6>
                        <div style="max-height: 240px;">
                            <canvas id="chartKelompok"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-fintech p-4 bg-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-1">Panel Kontrol Arisan & Tabungan Mikro SinarAris</h5>
                        <p class="text-muted mb-0">
                            Kelola data peserta, pantau status setoran iuran secara real-time, dan perbarui giliran pencairan dana anggota.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0 no-print">
                        <a href="peserta.php" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                            <i class="bi bi-arrow-right-circle me-1"></i> Kelola Data Peserta (CRUD)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Sudah Lunas', 'Belum Bayar'],
        datasets: [{
            data: [<?= $total_lunas ?>, <?= $total_belum ?>],
            backgroundColor: ['#16a34a', '#dc2626'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});

new Chart(document.getElementById('chartKelompok'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels_kelompok) ?>,
        datasets: [{
            label: 'Dana Lunas (Rp)',
            data: <?= json_encode($data_kelompok) ?>,
            backgroundColor: '#0d9488',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>