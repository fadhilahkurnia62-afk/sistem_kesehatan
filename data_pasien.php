<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien</title>
</head>
<body>

<h2>Data Pasien</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Pasien</th>
        <th>Jenis Kelamin</th>
        <th>Umur</th>
        <th>Alamat</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi,"SELECT * FROM pasien");

if(!$query){
    die("Query Error: ".mysqli_error($koneksi));
}

while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['nama_pasien']; ?></td>
    <td><?php echo $data['jenis_kelamin']; ?></td>
    <td><?php echo $data['umur']; ?></td>
    <td><?php echo $data['alamat']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>