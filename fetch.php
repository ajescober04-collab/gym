<?php
require 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM members WHERE member_id = 1");
$stmt->execute();

$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result);
echo "</pre>";
?>