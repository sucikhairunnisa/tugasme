<html>
<body>
<?php
include "buku_koneksi.php";

// Menghapus data berdasarkan kode
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    $sql = "DELETE FROM tbltamu WHERE tb_nama = '$kode'";
    if (mysqli_query($koneksi, $sql)) {
        echo "Data berhasil dihapus.<br>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi) . "<br>";
    }
}

// Menampilkan data buku
$sql = "SELECT * FROM tbltamu";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Nama</th><th>Alamat</th><th>Email</th><th>Email<th>Aksi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['tb_nama']}</td>";
        echo "<td>{$row['tb_alamat']}</td>";
        echo "<td>{$row['tb_email']}</td>";
        echo "<td>{$row['tb_pesan']}</td>";

        echo "<td><a href='?hapus={$row['tb_nama']}'>Hapus</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data untuk ditampilkan.";
}

mysqli_close($koneksi);
?>
</body>
</html>