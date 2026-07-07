<html>
<body>
<?php
include "Buku_Koneksi.php";

// Menampilkan form untuk mengedit data jika parameter ubah tersedia
if (isset($_GET['ubah'])) {
    $id = $_GET['ubah']; // Gunakan ID sebagai parameter
    $sql = "SELECT * FROM tbltamu WHERE tb_id = '$id'"; // Identifikasi berdasarkan ID
    $result = mysqli_query($koneksi, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        ?>
        <form action="" method="post">
            <dl>
                <dt>Nama</dt>
                <dd><input type="text" name="nama" value="<?php echo htmlspecialchars($row['tb_nama']); ?>"></dd>
                <dt>Alamat</dt>
                <dd><input type="text" name="alamat" value="<?php echo htmlspecialchars($row['tb_alamat']); ?>"></dd>
                <dt>Email</dt>
                <dd><input type="text" name="email" value="<?php echo htmlspecialchars($row['tb_email']); ?>"></dd>
                <dt>Pesan</dt>
                <dd><input type="text" name="pesan" value="<?php echo htmlspecialchars($row['tb_pesan']); ?>"></dd>
                <dt></dt>
                <dd>
                    <!-- Kirim ID untuk identifikasi -->
                    <input type="hidden" name="id" value="<?php echo $row['tb_id']; ?>">
                    <input type="submit" name="update" value="Ubah">
                </dd>
            </dl>
        </form>
        <?php
    } else {
        echo "Data tidak ditemukan.";
    }
}

// Memproses perubahan data
if (isset($_POST['update'])) {
    $id = $_POST['id']; // ID sebagai kriteria
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    // Validasi sederhana sebelum update
    if (!empty($nama) && !empty($alamat) && !empty($email) && !empty($pesan)) {
        $sql = "UPDATE tbltamu 
                SET tb_nama = '$nama', tb_alamat = '$alamat', tb_email = '$email', tb_pesan = '$pesan' 
                WHERE tb_id = '$id'";
        if (mysqli_query($koneksi, $sql)) {
            echo "Data berhasil diubah.<br>";
        } else {
            echo "Gagal mengubah data: " . mysqli_error($koneksi);
        }
    } else {
        echo "Semua field harus diisi!";
    }
}

// Menampilkan daftar data dengan tombol Ubah
$sql = "SELECT * FROM tbltamu";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Email</th><th>Pesan</th><th>Aksi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['tb_id']}</td>"; // Tampilkan ID
        echo "<td>{$row['tb_nama']}</td>";
        echo "<td>{$row['tb_alamat']}</td>";
        echo "<td>{$row['tb_email']}</td>";
        echo "<td>{$row['tb_pesan']}</td>";

        // Gunakan ID untuk parameter ubah
        echo "<td><a href='?ubah={$row['tb_id']}'>Ubah</a></td>";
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
