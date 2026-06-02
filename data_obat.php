<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Obat</title>
</head>
<body>

<h2>Data Obat</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kode Obat</th>
        <th>Nama Obat</th>
        <th>Stok</th>
        <th>Harga</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM obat");

if(!$query){
    die(mysqli_error($koneksi));
}

while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['kode_obat']; ?></td>
    <td><?php echo $data['nama_obat']; ?></td>
    <td><?php echo $data['stok']; ?></td>
    <td><?php echo $data['harga']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>