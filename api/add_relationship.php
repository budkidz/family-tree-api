<?php

header("Content-Type: application/json");

include "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if (
    isset($data->person_id) &&
    isset($data->relative_id) &&
    isset($data->relationship_type)
) {

    $sql = "INSERT INTO relationships
    (person_id, relative_id, relationship_type)
    VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iis",
        $data->person_id,
        $data->relative_id,
        $data->relationship_type
    );

    if ($stmt->execute()) {

        echo json_encode([
            "message" => "Relationship added"
        ]);

    } else {

        echo json_encode([
            "message" => "Failed"
        ]);

    }

} else {

    echo json_encode([
        "message" => "Invalid input"
    ]);

}

?>
