<?php

header("Content-Type: application/json");

include "../config/database.php";

if (!isset($_GET['member_id'])) {

    echo json_encode([
        "message" => "Member ID required"
    ]);

    exit();
}

$member_id = $_GET['member_id'];

$sql = "
SELECT 
    r.id,
    r.relationship_type,
    f.id AS relative_id,
    f.full_name,
    f.gender,
    f.photo
FROM relationships r
JOIN family_members f
ON r.relative_id = f.id
WHERE r.person_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $member_id);

$stmt->execute();

$result = $stmt->get_result();

$relationships = [];

while($row = $result->fetch_assoc()) {

    $relationships[] = $row;
}

echo json_encode($relationships);

?>