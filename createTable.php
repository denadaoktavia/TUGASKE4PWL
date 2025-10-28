<?php
include 'koneksi.php';

// Sql to create table
$sql = "CREATE TABLE barang (
        id INT(11) NOT NULL,
        nama VARCHAR(40) DEFAULT NULL,
        hrg double DEFAULT NULL,
        jml INT(11) DEFAULT NULL,   
        keterangan VARCHAR(100) DEFAULT NULL,
        foto VARCHAR(100) DEFAULT NULL,
        PRIMARY KEY (id)
        )";

if ($conn->query($sql) === TRUE) {
    echo "Table barang created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
