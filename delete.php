<?php
require 'dbconfig.php';

$sql = "DELETE FROM members WHERE member_id = 1";

$conn->exec($sql);

echo "Deleted successfully";
?>