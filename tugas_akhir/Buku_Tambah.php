<html>
<body>
<form name="form1" action="" method="post">
<dl>
<dt>Nama</dt><dd><input type="text" name="nama"></dd>
<dt>Alamat</dt><dd><input type="text" name="alamat"></dd>
<dt>Email</dt><dd><input type="text" name="email"></dd>
<dt>Pesan</dt><dd><input type="text" name="pesan"></dd>

<dt></dt><dd><input type="submit" value="Simpan"></dd>
</dl>
</form>
<?php
include "Buku_Koneksi.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];
// Validasi sederhana sebelum insert
if (!empty($nama) && !empty($alamat) && !empty($email) && !empty($pesan)) {
$sql = "INSERT INTO tbltamu (tb_nama, tb_alamat, tb_email, tb_pesan) VALUES ('$nama', '$alamat', '$email', '$pesan')";
if (mysqli_query($koneksi, $sql)) {
echo "Data Tersimpan <br>";
echo "<a href='Buku_Tampil.php'>Tampil Buku</a>";
} else {
echo "Gagal Perintah SQL: " . mysqli_error($koneksi);
}
} else {
echo "Semua field harus diisi!";
}
}
?>
</body>
</html>
