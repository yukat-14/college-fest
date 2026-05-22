<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: events.php");
    exit();
}

$user_id  = $_SESSION['user']['id'];
$event_id = intval($_GET['id']);

/* ===== GET EVENT FEE ===== */
$stmt = $conn->prepare("SELECT fee FROM events WHERE id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: events.php");
    exit();
}

$event = $result->fetch_assoc();
$fee   = floatval($event['fee']);

/* ===== CHECK IF ALREADY REGISTERED ===== */
$check = $conn->prepare("SELECT id FROM registrations WHERE user_id=? AND event_id=?");
$check->bind_param("ii", $user_id, $event_id);
$check->execute();
$check_result = $check->get_result();

if($check_result->num_rows == 0){

    if($fee <= 0){
        // FREE EVENT
        $status = "paid";
    } else {
        // PAID EVENT
        $status = "pending";
    }

    $insert = $conn->prepare("INSERT INTO registrations (user_id, event_id, payment_status) VALUES (?, ?, ?)");
    $insert->bind_param("iis", $user_id, $event_id, $status);
    $insert->execute();
}

/* ===== FINAL REDIRECTION ===== */
if($fee <= 0){

    // FREE EVENT → GOOGLE FORM
    header("Location: https://forms.gle/Parqb8PVa2Ri1KNy7");

} else {

    // PAID EVENT → PAYMENT PAGE
    header("Location: payment.php?id=".$event_id);

}

exit();
exit();
?>

