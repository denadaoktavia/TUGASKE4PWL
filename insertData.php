<?php
include 'koneksi.php';

// sql to insert data
$sql = "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto) 
        values 
        (1, 'Pensil', 2000, 10, 'Pensil 2B', 'pensil.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
