<html>
<body>
<?php
include "Buku_Koneksi.php";
// Mendapatkan kode dari URL
$kode = $_GET['kode'];
if ($kode <> "") {
// Query untuk mendapatkan data berdasarkan kode
$sql = "SELECT * FROM bukutamu WHERE tb_kode = '$kode'";
$result = mysqli_query($koneksi, $sql);
// Periksa apakah data ditemukan
if ($hasil = mysqli_fetch_array($result)) {
?>
<form name="form1" action="" method="post">
<dl>
<dt>Kode</dt>
<dd><?=$hasil['tb_kode'] ?></dd>
<dt>Nama</dt>
<dd>
<input type="text" name="nama" value="<?=$hasil['tb_nama']?>" size="40">
</dd>
<dt>Harga</dt>
<dd>
<input type="text" name="harga" value="<?=$hasil['tb_harga']?>">
</dd>
<dt></dt>
<dd>
<input type="hidden" name="hkode" value="<?=$hasil['tb_kode']?>">
<input type="submit" value="Simpan">
</dd>
</dl>
</form>
<?php
 // Memproses data ketika form disubmit
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $nama = $_POST['nama'];
 $harga = $_POST['harga'];
 $hkode = $_POST['hkode'];
 // Query untuk update data
 $update_sql = "UPDATE bukutamu SET tb_nama = '$nama', tb_harga = '$harga’
WHERE tb_kode = '$hkode'";
 if (mysqli_query($koneksi, $update_sql)) {
 echo "Data telah diubah <br>";
 echo "<a href='Buku_Tampil.php'>Tampil Buku</a>";
 } else {
 echo "Gagal Perintah SQL: " . mysqli_error($koneksi);
 }
 }
 } else {
 echo "Data tidak ditemukan.";
 }
} else {
 echo "Kode tidak valid.";
}
?>
</body>
</html