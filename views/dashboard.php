<?php
// dashboard.php logic to get counts
$total_alat = $conn->query("SELECT COUNT(*) as total FROM alat")->fetch_assoc()['total'];
$total_user = $conn->query("SELECT COUNT(*) as total FROM user")->fetch_assoc()['total'];
$total_pinjam = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status='pending' OR status='disetujui'")->fetch_assoc()['total'];

$role_name = [
    'admin' => 'Administrator',
    'petugas' => 'Petugas Sarana',
    'peminjam' => 'Peminjam / Siswa'
];
?>

<div class="page-header" style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 style="font-weight: 700; font-size: 1.75rem;">Dashboard</h2>
        <p style="color: var(--text-muted); font-size: 0.9375rem;">Selamat datang kembali, <strong><?php echo $_SESSION['nama'] ?? $_SESSION['username'] ?? 'User'; ?></strong></p>
    </div>
    <div class="header-actions">
        <span class="badge badge-info"><i class="fas fa-user-circle"></i> <?php echo $role_name[$_SESSION['role']]; ?></span>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--primary); background: var(--primary-light);">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-info">
            <span class="stat-label">Total Alat</span>
            <span class="stat-value"><?php echo $total_alat; ?></span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--info); background: #e0f2fe;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <span class="stat-label">User Terdaftar</span>
            <span class="stat-value"><?php echo $total_user; ?></span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="color: var(--danger); background: #fef2f2;">
            <i class="fas fa-exchange-alt"></i>
        </div>
        <div class="stat-info">
            <span class="stat-label">Peminjaman Aktif</span>
            <span class="stat-value"><?php echo $total_pinjam; ?></span>
        </div>
    </div>
</div>

<div class="grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <div class="card">
        <div class="card-title">
            <span>Aktivitas Terbaru</span>
            <a href="index.php?page=log" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.75rem;">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $logs = $conn->query("SELECT l.*, u.nama_lengkap FROM log_aktivitas l JOIN user u ON l.id_user = u.id_user ORDER BY l.waktu DESC LIMIT 5");
                    while ($row = $logs->fetch_assoc()):
                    ?>
                    <tr>
                        <td style="white-space: nowrap; font-size: 0.875rem; color: var(--text-muted);"><?php echo date('d M Y H:i', strtotime($row['waktu'])); ?></td>
                        <td style="font-weight: 500;"><?php echo $row['nama_lengkap']; ?></td>
                        <td><span class="badge" style="background: #f1f5f9; color: var(--text-main); font-weight: normal;"><?php echo $row['aktivitas']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="background: var(--bg-sidebar); color: white;">
        <h4 style="margin-bottom: 16px;">Info Sistem</h4>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                <span style="color: #94a3b8;">Status Server</span>
                <span class="text-success"><i class="fas fa-check-circle"></i> Online</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                <span style="color: #94a3b8;">Versi Aplikasi</span>
                <span>v<?php echo APP_VERSION; ?></span>
            </div>
            <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 8px 0;">
            <p style="font-size: 0.8125rem; color: #94a3b8; line-height: 1.4;">Terus pantau stok alat dan inventaris sekolah secara berkala.</p>
        </div>
    </div>
</div>

