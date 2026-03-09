<?php
// modules/log/index.php
check_role(['admin']);
?>

<div class="top-navbar">
    <h2>Log Aktivitas Sistem</h2>
</div>

<div class="card">
    <div style="margin-bottom: 20px;">
        <p>Log mencatat setiap aksi login, logout, dan perubahan data penting dalam sistem.</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $logs = $conn->query("SELECT l.*, u.nama_lengkap, u.username FROM log_aktivitas l 
                                LEFT JOIN user u ON l.id_user = u.id_user 
                                ORDER BY l.waktu DESC");
            while ($row = $logs->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo date('d M Y H:i:s', strtotime($row['waktu'])); ?></td>
                <td><?php echo $row['nama_lengkap']; ?> (<?php echo $row['username']; ?>)</td>
                <td><?php echo $row['aktivitas']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
