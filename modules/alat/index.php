<?php
// modules/alat/index.php

$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$is_admin = ($_SESSION['role'] == 'admin');

if ($is_admin && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama_alat']);
    $id_kat = $_POST['id_kategori'];
    $stok = $_POST['stok'];
    $merk = $conn->real_escape_string($_POST['merk']);
    $status = ($stok > 0) ? 'tersedia' : 'habis';

    if ($action == 'save_add') {
        $conn->query("INSERT INTO alat (nama_alat, id_kategori, stok, merk, status) VALUES ('$nama', '$id_kat', $stok, '$merk', '$status')");
        log_aktivitas($_SESSION['user_id'], "Menambah alat baru: $nama");
        header("Location: index.php?page=alat");
    } elseif ($action == 'save_edit') {
        $id = $_POST['id_alat'];
        $conn->query("UPDATE alat SET nama_alat='$nama', id_kategori='$id_kat', stok=$stok, merk='$merk', status='$status' WHERE id_alat=$id");
        log_aktivitas($_SESSION['user_id'], "Mengubah data alat: $nama");
        header("Location: index.php?page=alat");
    }
}

if ($is_admin && $action == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM alat WHERE id_alat=$id");
    header("Location: index.php?page=alat");
}
?>

<div class="page-header" style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 style="font-weight: 700; font-size: 1.75rem;">Stok Alat</h2>
        <p style="color: var(--text-muted); font-size: 0.9375rem;">Manajemen inventaris dan ketersediaan alat sekolah.</p>
    </div>
    <?php if ($is_admin && !($action == 'add' || $action == 'edit')): ?>
        <a href="index.php?page=alat&action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Alat</a>
    <?php endif; ?>
</div>

<?php if ($is_admin && ($action == 'add' || $action == 'edit')): 
    $alat_data = ['id_alat' => '', 'nama_alat' => '', 'id_kategori' => '', 'stok' => 0, 'merk' => ''];
    if ($action == 'edit') {
        $id = $_GET['id'];
        $alat_data = $conn->query("SELECT * FROM alat WHERE id_alat=$id")->fetch_assoc();
    }
?>
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-title"><?php echo $action == 'add' ? 'Tambah' : 'Edit'; ?> Alat</div>
        <form action="index.php?page=alat&action=<?php echo $action == 'add' ? 'save_add' : 'save_edit'; ?>" method="POST">
            <input type="hidden" name="id_alat" value="<?php echo $alat_data['id_alat']; ?>">
            <div class="form-group">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: Kamera Canon" value="<?php echo $alat_data['nama_alat']; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-control">
                    <?php
                    $cats = $conn->query("SELECT * FROM kategori");
                    while ($c = $cats->fetch_assoc()) {
                        $sel = ($c['id_kategori'] == $alat_data['id_kategori']) ? 'selected' : '';
                        echo "<option value='{$c['id_kategori']}' $sel>{$c['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Merk</label>
                <input type="text" name="merk" class="form-control" placeholder="Contoh: Canon" value="<?php echo $alat_data['merk']; ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?php echo $alat_data['stok']; ?>" required>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Perubahan</button>
                <a href="index.php?page=alat" class="btn btn-outline" style="flex: 1; text-align: center;">Batal</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Alat</th>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $tools = $conn->query("SELECT a.*, k.nama_kategori FROM alat a LEFT JOIN kategori k ON a.id_kategori = k.id_kategori");
                    while ($row = $tools->fetch_assoc()):
                        $status_class = ($row['status'] == 'tersedia') ? 'badge-success' : 'badge-danger';
                    ?>
                    <tr>
                        <td style="color: var(--text-muted);"><?php echo $no++; ?></td>
                        <td>
                            <div style="font-weight: 600;"><?php echo $row['nama_alat']; ?></div>
                            <small style="color: var(--text-muted); font-size: 0.75rem;">ID: #<?php echo $row['id_alat']; ?></small>
                        </td>
                        <td><span class="badge badge-info"><?php echo $row['nama_kategori']; ?></span></td>
                        <td><?php echo $row['merk']; ?></td>
                        <td style="font-weight: 500;"><?php echo $row['stok']; ?> <small>Unit</small></td>
                        <td>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 15px; align-items: center;">
                                <?php if ($is_admin): ?>
                                    <a href="index.php?page=alat&action=edit&id=<?php echo $row['id_alat']; ?>" style="color: var(--primary);" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="index.php?page=alat&action=delete&id=<?php echo $row['id_alat']; ?>" style="color: var(--danger);" onclick="return confirm('Hapus alat ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                <?php elseif ($_SESSION['role'] == 'peminjam' && $row['status'] == 'tersedia'): ?>
                                    <a href="index.php?page=peminjaman&action=pinjam&id=<?php echo $row['id_alat']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.75rem;">Pinjam</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

