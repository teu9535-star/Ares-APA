<?php
// modules/laporan/index.php
check_role(['petugas']);

$start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

?>

<div class="top-navbar no-print">
    <h2>Laporan Peminjaman & Pengembalian</h2>
    <div>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak PDF</button>
    </div>
</div>

<div class="card no-print">
    <h3>Filter Laporan</h3>
    <form action="index.php" method="GET">
        <input type="hidden" name="page" value="laporan">
        <div style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Dari Tanggal</label>
                <input type="date" name="start" class="form-control" value="<?php echo $start_date; ?>">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Sampai Tanggal</label>
                <input type="date" name="end" class="form-control" value="<?php echo $end_date; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="index.php?page=laporan" class="btn btn-danger">Reset</a>
        </div>
    </form>
</div>

<div class="card print-area">
    <div class="print-header" style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px;">
        <h2>LAPORAN PEMINJAMAN ALAT SEKOLAH</h2>
        <p>Periode: <?php echo date('d M Y', strtotime($start_date)); ?> s/d <?php echo date('d M Y', strtotime($end_date)); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = "SELECT p.*, a.nama_alat, u.nama_lengkap, pg.denda 
                    FROM peminjaman p 
                    JOIN alat a ON p.id_alat = a.id_alat 
                    JOIN user u ON p.id_user = u.id_user 
                    LEFT JOIN pengembalian pg ON p.id_peminjaman = pg.id_peminjaman 
                    WHERE (p.tgl_pinjam BETWEEN '$start_date' AND '$end_date') 
                    ORDER BY p.tgl_pinjam DESC";
            $res = $conn->query($sql);
            $total_denda = 0;
            
            while ($row = $res->fetch_assoc()):
                $total_denda += $row['denda'];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nama_lengkap']; ?></td>
                <td><?php echo $row['nama_alat']; ?></td>
                <td><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                <td><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                <td><?php echo strtoupper($row['status']); ?></td>
                <td>Rp <?php echo number_format((float)$row['denda'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background: #f9f9f9;">
                <td colspan="6" align="right">Total Denda Terkumpul:</td>
                <td>Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="print-footer" style="margin-top: 50px; text-align: right; display: none;">
        <p>Dicetak pada: <?php echo date('d M Y H:i'); ?></p>
        <p style="margin-top: 60px;">( ..................................... )</p>
        <p>Petugas Sarpras</p>
    </div>
</div>

<style>
@media print {
    .sidebar, .top-navbar, .no-print { display: none !important; }
    .content-wrapper { padding: 0 !important; margin: 0 !important; width: 100% !important; }
    .card { box-shadow: none !important; border: none !important; padding: 0 !important; }
    .print-footer { display: block !important; }
    body { background: white !important; }
}
</style>
