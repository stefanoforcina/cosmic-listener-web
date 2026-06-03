<?php
$db = new SQLite3("../data/observation.db");
$id = (int) $_POST["id"];
$stmt = $db->prepare("DELETE FROM observations WHERE id = :id");
$stmt->bindValue(":id", $id, SQLITE3_INTEGER);
$stmt->execute();
echo "OK";
