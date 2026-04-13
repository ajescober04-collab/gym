<?php
require 'dbconfig.php';

$sql = "SELECT members.name, workouts.workout_name, workouts.difficulty
FROM plans
JOIN members ON plans.member_id = members.member_id
JOIN workouts ON plans.workout_id = workouts.workout_id
WHERE workouts.difficulty = 'Beginner'";

$stmt = $conn->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Filtered Results (Beginner Workouts)</h2>";

echo "<pre>";
print_r($result);
echo "</pre>";
?>