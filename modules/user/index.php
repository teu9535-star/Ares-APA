<?php
// modules/user/index.php

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Logic for Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $id_role = $_POST['id_role'];

    if ($action == 'save_add') {
        $password = md5($_POST['password']);
        $query = "INSERT INTO user (username, password, nama_lengkap, id_role) VALUES ('$username', '$password', '$nama', '$id_role')";
        if ($conn->query($query)) {
            log_aktivitas($_SESSION['user_id'], "Menambah user baru: $username");
            header("Location: index.php?page=user&msg=success");
        }
    } elseif ($action == 'save_edit') {
        $id = $_POST['id_user'];
        $query = "UPDATE user SET username='$username', nama_lengkap='$nama', id_role='$id_role' WHERE id_user=$id";
        
        // Update password only if provided
        if (!empty($_POST['password'])) {
            $password = md5($_POST['password']);
            $conn->query("UPDATE user SET password='$password' WHERE id_user=$id");
        }
        
        if ($conn->query($query)) {
            log_aktivitas($_SESSION['user_id'], "Mengubah data user: $username");
            header("Location: index.php?page=user&msg=updated");
        }
    }
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM user WHERE id_user=$id");
    log_aktivitas($_SESSION['user_id'], "Menghapus user ID: $id");
    header("Location: index.php?page=user&msg=deleted");
}

// VIEW Part
?>
<div class="top-navbar">
    <h2>Kelola Pengguna</h2>
    <a href="index.php?page=user&action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah User</a>
</div>

<?php if ($action == 'add' || $action == 'edit'): 
    $user_data = ['id_user' => '', 'username' => '', 'nama_lengkap' => '', 'id_role' => ''];
    $form_action = 'save_add';
    
    if ($action == 'edit') {
        $id = $_GET['id'];
        $user_data = $conn->query("SELECT * FROM user WHERE id_user=$id")->fetch_assoc();
        $form_action = 'save_edit';
    }
?>
    <div class="card">
        <h3><?php echo $action == 'add' ? 'Tambah' : 'Edit'; ?> User</h3>
        <form action="index.php?page=user&action=<?php echo $form_action; ?>" method="POST">
            <input type="hidden" name="id_user" value="<?php echo $user_data['id_user']; ?>">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $user_data['username']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $user_data['nama_lengkap']; ?>" required>
            </div>
            <div class="form-group">
                <label>Password <?php echo $action == 'edit' ? '(Kosongkan jika tidak diubah)' : ''; ?></label>
                <input type="password" name="password" class="form-control" <?php echo $action == 'add' ? 'required' : ''; ?>>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="id_role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <?php
                    $roles = $conn->query("SELECT * FROM roles");
                    while ($r = $roles->fetch_assoc()):
                    ?>
                        <option value="<?php echo $r['id_role']; ?>" <?php echo $user_data['id_role'] == $r['id_role'] ? 'selected' : ''; ?>>
                            <?php echo ucfirst($r['nama_role']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=user" class="btn btn-danger">Batal</a>
        </form>
    </div>

<?php else: ?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $users = $conn->query("SELECT u.*, r.nama_role FROM user u JOIN roles r ON u.id_role = r.id_role");
                while ($row = $users->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td><span class="badge"><?php echo $row['nama_role']; ?></span></td>
                    <td>
                        <a href="index.php?page=user&action=edit&id=<?php echo $row['id_user']; ?>" class="btn-sm text-primary"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=user&action=delete&id=<?php echo $row['id_user']; ?>" class="btn-sm text-danger" onclick="return confirm('Hapus user ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
