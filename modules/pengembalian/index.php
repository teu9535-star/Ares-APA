<?php
// modules/pengembalian/index.php

$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$role = $_SESSION['role'];

// Logic for Recording Return (Admin/Petugas)
if (($role == 'admin' || $role == 'petugas') && $action == 'save_return') {
    $id_pinjam = $_POST['id_peminjaman'];
    $tgl_kembali_act = $_POST['tgl_dikembalikan'];
    
    // Get target return date to calculate fine via PHP first (or just call DB function)
    $loan = $conn->query("SELECT tgl_kembali FROM peminjaman WHERE id_peminjaman=$id_pinjam")->fetch_assoc();
    $target = $loan['tgl_kembali'];
    
    // Call MySQL Function hitung_denda
    $res_denda = $conn->query("SELECT hitung_denda('$target', '$tgl_kembali_act') as denda")->fetch_assoc();
    $denda = $res_denda['denda'];

    // Insert into pengembalian (Trigger will handle the rest)
    $query = "INSERT INTO pengembalian (id_peminjaman, tgl_dikembalikan, denda) VALUES ($id_pinjam, '$tgl_kembali_act', $denda)";
    
    if ($conn->query($query)) {
        log_aktivitas($_SESSION['user_id'], "Mencatat pengembalian ID Pinjam: $id_pinjam. Denda: $denda");
        header("Location: index.php?page=pengembalian&msg=success");
    }
}
?>

<div class="top-navbar">
    <h2>Monitoring Pengembalian Alat</h2>
</div>

<?php if (($role == 'admin' || $role == 'petugas') && $action == 'return_form'): 
    $id_pinjam = $_GET['id'];
    $data = $conn->query("SELECT p.*, a.nama_alat, u.nama_lengkap FROM peminjaman p 
                         JOIN alat a ON p.id_alat = a.id_alat 
                         JOIN user u ON p.id_user = u.id_user 
                         WHERE p.id_peminjaman=$id_pinjam")->fetch_assoc();
?>
    <div class="card">
        <h3>Form Pengembalian: <?php echo $data['nama_alat']; ?></h3>
        <p>Peminjam: <strong><?php echo $data['nama_lengkap']; ?></strong></p>
        <p>Jatuh Tempo: <strong><?php echo date('d M Y', strtotime($data['tgl_kembali'])); ?></strong></p>
        
        <form action="index.php?page=pengembalian&action=save_return" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="id_peminjaman" value="<?php echo $id_pinjam; ?>">
            <div class="form-group">
                <label>Tanggal Dikembalikan</label>
                <input type="date" name="tgl_dikembalikan" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Konfirmasi Pengembalian</button>
            <a href="index.php?page=pengembalian" class="btn btn-danger">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="card">
        <h3>Alat Belum Kembali</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Jatuh Tempo</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = "SELECT p.*, a.nama_alat, u.nama_lengkap FROM peminjaman p 
                        JOIN alat a ON p.id_alat = a.id_alat 
                        JOIN user u ON p.id_user = u.id_user 
                        WHERE p.status = 'disetujui' ORDER BY p.tgl_kembali ASC";
                $list = $conn->query($sql);
                while ($row = $list->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td><?php echo $row['nama_alat']; ?></td>
                    <td><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                    <td>
                        <?php if ($role != 'peminjam'): ?>
                            <a href="index.php?page=pengembalian&action=return_form&id=<?php echo $row['id_peminjaman']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Proses Kembali</a>
                        <?php else: ?>
                            <span class="text-muted">Menunggu Pengembalian</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; if($list->num_rows == 0) echo "<tr><td colspan='5' align='center'>Tidak ada alat yang sedang dipinjam.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 30px;">
        <h3>Riwayat Pengembalian</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Alat</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = "SELECT pg.*, a.nama_alat FROM pengembalian pg 
                        JOIN peminjaman p ON pg.id_peminjaman = p.id_peminjaman 
                        JOIN alat a ON p.id_alat = a.id_alat ORDER BY pg.tgl_dikembalikan DESC";
                $hist = $conn->query($sql);
                while ($row = $hist->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_alat']; ?></td>
                    <td><?php echo date('d M Y', strtotime($row['tgl_dikembalikan'])); ?></td>
                    <td style="color: <?php echo $row['denda'] > 0 ? 'var(--danger-color)' : 'var(--success-color)'; ?>; font-weight: bold;">
                        Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
