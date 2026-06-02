<?php
header("Content-Type: application/json");
if (!isset($_FILES["observation_db"])) {
    echo json_encode([
        "observations" => [],
    ]);
    exit();
}
move_uploaded_file($_FILES["observation_db"]["tmp_name"], "data/observation.db");
$db = new SQLite3("data/observation.db");
$result = $db->query("
    SELECT
        id,
        source_file
    FROM observations
    ORDER BY source_file
");
$observations = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $observations[] = $row;
}
$db->close();
echo json_encode([
    "observations" => $observations,
]);
