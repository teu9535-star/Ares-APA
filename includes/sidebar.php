<?php
$role = $_SESSION['role'];
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-tools"></i> <span><?php echo APP_NAME; ?></span></h3>
        <p><?php echo ucwords($role); ?></p>
    </div>
    
    <nav class="sidebar-menu">
        <ul>
            <li>
                <a href="index.php?page=home" class="<?php echo $page == 'home' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>
            
            <?php if ($role == 'admin'): ?>
                <li>
                    <a href="index.php?page=user" class="<?php echo $page == 'user' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> <span>Kelola User</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=kategori" class="<?php echo $page == 'kategori' ? 'active' : ''; ?>">
                        <i class="fas fa-tags"></i> <span>Kategori Alat</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=alat" class="<?php echo $page == 'alat' ? 'active' : ''; ?>">
                        <i class="fas fa-box"></i> <span>Stok Alat</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=peminjaman" class="<?php echo $page == 'peminjaman' ? 'active' : ''; ?>">
                        <i class="fas fa-exchange-alt"></i> <span>Data Peminjaman</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=pengembalian" class="<?php echo $page == 'pengembalian' ? 'active' : ''; ?>">
                        <i class="fas fa-undo"></i> <span>Data Pengembalian</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=log" class="<?php echo $page == 'log' ? 'active' : ''; ?>">
                        <i class="fas fa-history"></i> <span>Log Aktivitas</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($role == 'petugas'): ?>
                <li>
                    <a href="index.php?page=peminjaman" class="<?php echo $page == 'peminjaman' ? 'active' : ''; ?>">
                        <i class="fas fa-check-circle"></i> <span>Persetujuan Pinjaman</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=pengembalian" class="<?php echo $page == 'pengembalian' ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-check"></i> <span>Monitor Pengembalian</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=laporan" class="<?php echo $page == 'laporan' ? 'active' : ''; ?>">
                        <i class="fas fa-file-pdf"></i> <span>Cetak Laporan</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($role == 'peminjam'): ?>
                <li>
                    <a href="index.php?page=alat" class="<?php echo $page == 'alat' ? 'active' : ''; ?>">
                        <i class="fas fa-search"></i> <span>Daftar Alat</span>
                    </a>
                </li>
                <li>
                    <a href="index.php?page=peminjaman" class="<?php echo $page == 'peminjaman' ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding"></i> <span>Pinjaman Saya</span>
                    </a>
                </li>
            <?php endif; ?>

            <li>
                <a href="index.php?page=logout" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

