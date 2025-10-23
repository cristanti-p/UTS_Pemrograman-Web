<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Produk Tas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fffafc;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      color: #f4a7b9;
      margin-top: 40px;
      margin-bottom: 30px;
    }

    table {
      width: 85%;
      margin: 0 auto 50px;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 18px;
      text-align: center;
      border-bottom: 1px solid #f4d4dd;
    }

    th {
      background-color: #f4a7b9;
      color: white;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: #fdf3f6;
    }

    tr:hover {
      background-color: #fde7ef;
    }

    a {
      color: #f4a7b9;
      font-weight: bold;
      text-decoration: none;
      margin: 0 5px;
      transition: color 0.2s ease;
    }

    a:hover {
      color: #d96c8a;
      text-decoration: underline;
    }

  </style>
</head>
<body>
  <h2>Daftar Produk Tas</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama Produk</th>
      <th>Kategori</th>
      <th>Deskripsi</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>

    <?php
      // --- Koneksi ke PostgreSQL ---
      include "koneksi.php";

      $result = pg_query($conn, 'SELECT * FROM "tb_produk" ORDER BY "id" ASC');
      $no = 1;

      if (!$result) {
        echo "<tr><td colspan='7'>Gagal mengambil data produk.</td></tr>";
      } else {
        while ($row = pg_fetch_assoc($result)) {
          echo "<tr>";
          echo "<td>{$row['id']}</td>";
          echo "<td>{$row['nama']}</td>";
          echo "<td>{$row['kategori']}</td>";
          echo "<td>{$row['deskripsi']}</td>";
          echo "<td>IDR " . number_format($row['harga'], 0, ',', '.') . "</td>";
          echo "<td>
                  <a href='edit.php?id={$row['id']}'>Edit</a> |
                  <a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Yakin ingin menghapus produk ini?')\">Hapus</a>
                </td>";
          echo "</tr>";
          $no++;
        }
      }
    ?>
  </table>
</body>
</html>

