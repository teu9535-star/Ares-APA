<?php
// modules/kategori/index.php

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama_kategori']);

    if ($action == 'save_add') {
        $conn->query("INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
        log_aktivitas($_SESSION['user_id'], "Menambah kategori baru: $nama");
        header("Location: index.php?page=kategori");
    } elseif ($action == 'save_edit') {
        $id = $_POST['id_kategori'];
        $conn->query("UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id");
        log_aktivitas($_SESSION['user_id'], "Mengubah kategori: $nama");
        header("Location: index.php?page=kategori");
    }
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM kategori WHERE id_kategori=$id");
    header("Location: index.php?page=kategori");
}
?>

<div class="top-navbar">
    <h2>Kategori Alat</h2>
    <a href="index.php?page=kategori&action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
</div>

<?php if ($action == 'add' || $action == 'edit'): 
    $cat_data = ['id_kategori' => '', 'nama_kategori' => ''];
    if ($action == 'edit') {
        $id = $_GET['id'];
        $cat_data = $conn->query("SELECT * FROM kategori WHERE id_kategori=$id")->fetch_assoc();
    }
?>
    <div class="card">
        <h3><?php echo $action == 'add' ? 'Tambah' : 'Edit'; ?> Kategori</h3>
        <form action="index.php?page=kategori&action=<?php echo $action == 'add' ? 'save_add' : 'save_edit'; ?>" method="POST">
            <input type="hidden" name="id_kategori" value="<?php echo $cat_data['id_kategori']; ?>">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?php echo $cat_data['nama_kategori']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=kategori" class="btn btn-danger">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $cats = $conn->query("SELECT * FROM kategori");
                while ($row = $cats->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_kategori']; ?></td>
                    <td>
                        <a href="index.php?page=kategori&action=edit&id=<?php echo $row['id_kategori']; ?>" class="text-primary"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=kategori&action=delete&id=<?php echo $row['id_kategori']; ?>" class="text-danger" onclick="return confirm('Hapus kategori ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
