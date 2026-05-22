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

// Check registration
$stmt = $conn->prepare("
SELECT events.*, registrations.payment_status
FROM registrations
JOIN events ON registrations.event_id = events.id
WHERE registrations.user_id=? AND registrations.event_id=?
");
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: dashboard.php");
    exit();
}

$data = $result->fetch_assoc();

if($data['payment_status'] != 'paid'){
    header("Location: dashboard.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">
    <div class="glass-card" style="max-width:700px;">

        <h2>🎫 Event Ticket</h2>

        <p><strong>Event:</strong> <?= htmlspecialchars($data['title']) ?></p>
        <p><strong>Date:</strong> <?= date("d M Y", strtotime($data['event_date'])) ?></p>
        <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['user']['name']) ?></p>
        <p><strong>Status:</strong> <span class="badge" style="background:rgba(0,255,100,0.2);color:#00ff88;">Confirmed</span></p>

        <br>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>

    </div>
</div>

<?php include("../includes/footer.php"); ?>