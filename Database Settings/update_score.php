<?php
include 'config.php';
session_start();

if (!isset($_SESSION['email'])) {
    echo "User not authenticated";
    exit;
}

$scorer_email = $_SESSION['email'];

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['wpm'], $data['acr'])) {
    $wpm = floatval($data['wpm']);
    $accuracy = floatval($data['acr']);
    $score_date = date("Y-m-d H:i:s");

    $stmt = $db_con->prepare("
        UPDATE type_evo_users
        SET wpm = ?, accuracy = ?, score_date = ?
        WHERE email = ? AND wpm < ?
    ");
    $stmt->execute([$wpm, $accuracy, $score_date, $scorer_email, $wpm]);

    if ($stmt->affected_rows > 0) {
        echo "Score updated successfully";
    }

} else {
    echo "Missing input data!";
}
