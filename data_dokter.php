<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dokter</title>
</head>
<body>

<h2>Data Dokter</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kode Dokter</th>
        <th>Nama Dokter</th>
        <th>Spesialis</th>
        <th>No HP</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi,"SELECT * FROM dokter");

if(!$query){
    die("Query Error: ".mysqli_error($koneksi));
}

while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['kode_dokter']; ?></td>
    <td><?php echo $data['nama_dokter']; ?></td>
    <td><?php echo $data['spesialis']; ?></td>
    <td><?php echo $data['no_hp']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>