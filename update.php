<?php
require 'dbconfig.php';

$sql = "UPDATE members 
SET name = 'Updated Name'
WHERE member_id = 1";

$conn->exec($sql);

echo "Updated successfully";
?>