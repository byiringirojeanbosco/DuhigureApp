<?php
require_once "session.php";
require_login();
require_once "db.php";

header('Content-Type: application/json');

$contract_id = isset($_GET['contract_id']) ? (int)$_GET['contract_id'] : 0;

if ($contract_id > 0) {
    $sql = "SELECT fm.id, CONCAT(fm.first_name, ' ', fm.last_name) as name 
            FROM family_members fm 
            JOIN contracts c ON fm.family_id = c.family_id 
            WHERE c.id = $contract_id 
            ORDER BY fm.first_name";
    $res = mysqli_query($conn, $sql);
    $members = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $members[] = $row;
    }
    echo json_encode($members);
} else {
    echo json_encode([]);
}
?>
