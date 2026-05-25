<?php

header("Content-Type: application/json");

include "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

$sql = "
UPDATE family_members
SET
full_name=?,
gender=?,
birth_date=?,
biography=?
WHERE id=?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssi",
    $data->full_name,
    $data->gender,
    $data->birth_date,
    $data->biography,
    $data->id
);

if($stmt->execute()){

    echo json_encode([
        "message" => "Member updated successfully"
    ]);

}else{

    echo json_encode([
        "message" => "Update failed"
    ]);
}

?>