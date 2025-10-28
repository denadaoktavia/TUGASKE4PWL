<?php
include 'koneksi.php';

// sql to delete data
$sql = "DELETE FROM barang WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
echo "<br>";
include 'selectData.php';
?>
