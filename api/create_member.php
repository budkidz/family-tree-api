<?php

header("Content-Type: application/json");

include "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if (
    isset($data->full_name) &&
    isset($data->gender)
) {

    $full_name = $data->full_name;
    $gender = $data->gender;
    $birth_date = $data->birth_date ?? null;
    $father_id = $data->father_id ?? null;
    $mother_id = $data->mother_id ?? null;
    $spouse_id = $data->spouse_id ?? null;

    $sql = "INSERT INTO family_members
    (full_name, gender, birth_date, father_id, mother_id, spouse_id)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssiii",
        $full_name,
        $gender,
        $birth_date,
        $father_id,
        $mother_id,
        $spouse_id
    );

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "Family member added successfully"
        ]);
    } else {
        echo json_encode([
            "message" => "Failed to add member"
        ]);
    }

} else {

    echo json_encode([
        "message" => "Invalid input"
    ]);

}

?>
