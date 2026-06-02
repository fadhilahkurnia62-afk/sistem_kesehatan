<?php
include "koneksi.php";
?>

<h2>Data Pemeriksaan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>ID Pemeriksaan</th>
    <th>Pasien</th>
    <th>Tanggal</th>
    <th>Diagnosa</th>
</tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM pemeriksaan");

if(!$query){
    die(mysqli_error($koneksi));
}

while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['id_pemeriksaan']; ?></td>
    <td><?php echo $data['nama_pasien']; ?></td>
    <td><?php echo $data['tanggal']; ?></td>
    <td><?php echo $data['diagnosa']; ?></td>
</tr>
<?php } ?>
</table>