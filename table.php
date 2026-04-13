<?php
require 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM members");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Join Date</th>
</tr>

<?php foreach ($members as $m): ?>
<tr>
    <td><?= $m['member_id'] ?></td>
    <td><?= $m['name'] ?></td>
    <td><?= $m['email'] ?></td>
    <td><?= $m['phone'] ?></td>
    <td><?= $m['join_date'] ?></td>
</tr>
<?php endforeach; ?>
</table>