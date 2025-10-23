<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk GRIV Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 style="text-align:center; margin-top:20px;">Data Produk dari Database (PostgreSQL)</h2>

    <table border="1" cellpadding="10" cellspacing="0" style="margin:20px auto; border-collapse:collapse;">
        <tr style="background:#f4a7b9; color:white;">
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
        </tr>

        <?php
        $query = "SELECT * FROM tb_produk ORDER BY id ASC";
        $result = pg_query($conn, $query);

        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['kategori']."</td>";
            echo "<td>".$row['deskripsi']."</td>";
            echo "<td><img src='".$row['gambar']."' width='100'></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div style="text-align:center;">
        <a href="index.php" class="btn">Kembali ke Web GRIV</a>
    </div>
</body>
</html>
