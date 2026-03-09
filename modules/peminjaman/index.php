<?php
// modules/peminjaman/index.php

$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$role = $_SESSION['role'];

// Logic for proposing loan (Peminjam Only)
if ($role == 'peminjam' && $action == 'save_pinjam') {
    $id_user = $_SESSION['user_id'];
    $id_alat = $_POST['id_alat'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    $query = "INSERT INTO peminjaman (id_user, id_alat, tgl_pinjam, tgl_kembali, status) VALUES ($id_user, $id_alat, '$tgl_pinjam', '$tgl_kembali', 'pending')";
    if ($conn->query($query)) {
        log_aktivitas($id_user, "Mengajukan peminjaman alat ID: $id_alat");
        header("Location: index.php?page=peminjaman&msg=success");
    }
}

// Logic for Approving (Admin/Petugas)
if (($role == 'admin' || $role == 'petugas') && isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE peminjaman SET status='disetujui' WHERE id_peminjaman=$id");
    log_aktivitas($_SESSION['user_id'], "Menyetujui peminjaman ID: $id");
    header("Location: index.php?page=peminjaman");
}

if (($role == 'admin' || $role == 'petugas') && isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE peminjaman SET status='ditolak' WHERE id_peminjaman=$id");
    log_aktivitas($_SESSION['user_id'], "Menolak peminjaman ID: $id");
    header("Location: index.php?page=peminjaman");
}

?>

<div class="top-navbar">
    <h2><?php echo ($role == 'peminjam') ? 'Pinjaman Saya' : 'Kelola Peminjaman'; ?></h2>
</div>

<?php if ($role == 'peminjam' && $action == 'pinjam'): 
    $id_alat = $_GET['id'];
    $alat = $conn->query("SELECT * FROM alat WHERE id_alat=$id_alat")->fetch_assoc();
?>
    <div class="card">
        <h3>Form Peminjaman: <?php echo $alat['nama_alat']; ?></h3>
        <form action="index.php?page=peminjaman&action=save_pinjam" method="POST">
            <input type="hidden" name="id_alat" value="<?php echo $id_alat; ?>">
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Rencana Kembali</label>
                <input type="date" name="tgl_kembali" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Ajukan Pinjam</button>
            <a href="index.php?page=alat" class="btn btn-danger">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <?php if ($role != 'peminjam'): ?><th>Peminjam</th><?php endif; ?>
                    <th>Alat</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <?php if ($role != 'peminjam'): ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = "SELECT p.*, a.nama_alat, u.nama_lengkap FROM peminjaman p 
                        JOIN alat a ON p.id_alat = a.id_alat 
                        JOIN user u ON p.id_user = u.id_user";
                if ($role == 'peminjam') {
                    $sql .= " WHERE p.id_user = " . $_SESSION['user_id'];
                }
                $sql .= " ORDER BY p.id_peminjaman DESC";
                
                $loans = $conn->query($sql);
                while ($row = $loans->fetch_assoc()):
                    $badge_class = 'opacity: 0.8;';
                    if ($row['status'] == 'pending') $badge_class = 'background: #fef3c7; color: #92400e;';
                    elseif ($row['status'] == 'disetujui') $badge_class = 'background: #dcfce7; color: #166534;';
                    elseif ($row['status'] == 'dikembalikan') $badge_class = 'background: #e0f2fe; color: #075985;';
                    else $badge_class = 'background: #fee2e2; color: #991b1b;';
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <?php if ($role != 'peminjam'): ?><td><?php echo $row['nama_lengkap']; ?></td><?php endif; ?>
                    <td><?php echo $row['nama_alat']; ?></td>
                    <td><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                    <td><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; <?php echo $badge_class; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </td>
                    <?php if ($role != 'peminjam'): ?>
                    <td>
                        <?php if ($row['status'] == 'pending'): ?>
                            <a href="index.php?page=peminjaman&approve=<?php echo $row['id_peminjaman']; ?>" class="btn-sm text-success"><i class="fas fa-check"></i> Setuju</a>
                            <a href="index.php?page=peminjaman&reject=<?php echo $row['id_peminjaman']; ?>" class="btn-sm text-danger"><i class="fas fa-times"></i> Tolak</a>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
