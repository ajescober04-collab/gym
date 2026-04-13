<?php
require 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM members");
$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result);
echo "</pre>";
?>