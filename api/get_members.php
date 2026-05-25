<?php

header("Content-Type: application/json");

include "../config/database.php";

$sql = "SELECT * FROM family_members";

$result = $conn->query($sql);

$members = [];

while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode($members);

?>
