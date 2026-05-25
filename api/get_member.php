<?php

header("Content-Type: application/json");

include "../config/database.php";

if (!isset($_GET['id'])) {

    echo json_encode([
        "message" => "ID required"
    ]);

    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM family_members WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$member = $result->fetch_assoc();

echo json_encode($member);

?>