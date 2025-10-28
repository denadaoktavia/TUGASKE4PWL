<?php
include 'koneksi.php';

// sql to select data
$sql = "SELECT * FROM barang";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Data barang:<br>";
    echo "ID - Nama - Harga - Jumlah - Keterangan - Foto<br>";
    while ($row = $result->fetch_assoc()) {
        echo $row["id"] . " - " . $row["nama"] . " - " . $row["hrg"] . " - " . $row["jml"] . " - " . $row["keterangan"] . " - " . $row["foto"] . "<br>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
