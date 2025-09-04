<?php

$mysqli = new mysqli(
    "data",
    "root",
    getenv('MARIADB_ROOT_PASSWORD'),
    getenv('MARIADB_DATABASE')
);

$mysqli->query("INSERT INTO user_visit VALUES (CURRENT_TIMESTAMP)");
$result = $mysqli->query("SELECT * FROM user_visit");

$rows = $result->fetch_all();

header('Content-Type: application/json');

echo json_encode([
    'nb_visit' => count($rows),
    'last_visit' => $rows[count($rows) - 1][0]
]);