<?php
require 'dbconfig.php';

$sql = "SELECT members.name, trainers.name AS trainer, workouts.workout_name
FROM plans
JOIN members ON plans.member_id = members.member_id
JOIN trainers ON plans.trainer_id = trainers.trainer_id
JOIN workouts ON plans.workout_id = workouts.workout_id";

$stmt = $conn->prepare($sql);
$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result);
echo "</pre>";
?>