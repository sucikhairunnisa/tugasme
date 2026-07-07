<html>
<body>
<a href="Buku_Tambah.php">Tambah Buku</a>
<table width = "623" border = "1">
<tr>
<td width ="5%">NO</td>
<td width ="17%">NAMA</td>
<td width ="30%">ALAMAT</td>
<td width ="17%">EMAIL</td>
<td width ="30%">PESAN</td>
<td width="10%">AKSI</td>
</tr>
<?php
$koneksi=mysqli_connect("localhost","root","","tamu");
if (!$koneksi) {
die("Koneksi gagal: " . mysqli_connect_error());
}
$no=1;
$hasil=mysqli_query($koneksi,"SELECT * FROM tbltamu");
while($tampil=mysqli_fetch_array($hasil)){
?>
<tr>
<td align="right"><?=$no?></td>
<td><?=$tampil['tb_nama']?></td>
<td><?=$tampil['tb_alamat']?></td>
<td><?=$tampil['tb_email']?></td>
<td><?=$tampil['tb_pesan']?></td>

<td>
<a href="Buku_Ubah.php?kode=<?=$tampil['tb_nama']?>">Ubah</a>
<a href="Buku_Hapus.php?kode=<?=$tampil['tb_nama']?>">Hapus</a>
</td>
</tr>
<?php
$no++;
}
mysqli_close($koneksi);
?>
</table>
</body>
</html>
