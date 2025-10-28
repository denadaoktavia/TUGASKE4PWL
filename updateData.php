<?php
include 'koneksi.php';

// sql to update data
$sql = "UPDATE barang SET jml = 200 WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
echo "<br>";
include 'selectData.php';
?>
