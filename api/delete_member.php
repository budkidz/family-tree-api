<?php

header("Content-Type: application/json");

include "../config/database.php";

if(!isset($_GET['id'])){

    echo json_encode([
        "message" => "ID required"
    ]);

    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM family_members WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

if($stmt->execute()){

    echo json_encode([
        "message" => "Member deleted"
    ]);

}else{

    echo json_encode([
        "message" => "Delete failed"
    ]);
}

?>