<?php
include 'koneksi.php';

// sql to insert multiple data
$sql = "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto) 
        values (2, 'Penghapus', 1500, 15, 'Penghapus kecil', 'penghapus.jpg');";
$sql .= "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto) 
        values (3, 'Buku Tulis', 5000, 20, 'Buku Tulis 100 halaman', 'bukutulis.jpg');";

if ($conn->multi_query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
