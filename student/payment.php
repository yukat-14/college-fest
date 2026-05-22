<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$event_id = intval($_GET['id']);

// Fetch event
$stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Invalid event.");
}

$event = $result->fetch_assoc();

// Check registration
$check = $conn->prepare("SELECT * FROM registrations WHERE user_id=? AND event_id=?");
$check->bind_param("ii", $user_id, $event_id);
$check->execute();
$registration = $check->get_result()->fetch_assoc();

if(!$registration){
    die("You are not registered for this event.");
}

// If already paid
if($registration['payment_status'] == "paid"){
    header("Location: ticket.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">
    <div class="glass-card">

        <h2><?= htmlspecialchars($event['title']) ?></h2>
        <p>Event Date: <?= date("d M Y", strtotime($event['event_date'])) ?></p>
        <p style="margin-top:15px;">
            Fee: ₹<?= number_format($event['fee'],2) ?>
        </p>

        <br>

        <br>

<?php if($event['fee'] == 0): ?>

<p style="color:lime;">This event is free.</p>

<a href="https://forms.gle/Parqb8PVa2Ri1KNy7" target="_blank" class="btn">
    Complete Registration
</a>

<?php else: ?>

<a href="payment_instructions.php?id=<?= $event_id ?>" class="btn">
    Pay Now
</a>

<?php endif; ?>

    </div>
</div>

<?php include("../includes/footer.php"); ?>