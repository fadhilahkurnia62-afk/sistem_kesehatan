<?php
$conn = mysqli_connect("localhost","root","","sistem_kesehatan");

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO kesehatan VALUES(
        '$_POST[id_pasien]',
        '$_POST[nama_pasien]',
        '$_POST[umur]',
        '$_POST[jenis_kelamin]',
        '$_POST[alamat]',
        '$_POST[keluhan]'
    )");

    header("Location: index.php");
}
?>

<h2>Tambah Data Pasien</h2>

<form method="post">
    ID Pasien:<br>
    <input type="text" name="id_pasien"><br><br>

    Nama Pasien:<br>
    <input type="text" name="nama_pasien"><br><br>

    Umur:<br>
    <input type="number" name="umur"><br><br>

    Jenis Kelamin:<br>
    <select name="jenis_kelamin">
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select><br><br>

    Alamat:<br>
    <input type="text" name="alamat"><br><br>

    Keluhan:<br>
    <input type="text" name="keluhan"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>