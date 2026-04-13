<?php
require 'dbconfig.php';

$sql = "INSERT INTO members (name, email, phone, join_date)
VALUES ('John Doe', 'john@gmail.com', '09123456789', '2026-04-13')";

$conn->exec($sql);

echo "Inserted successfully";
?>