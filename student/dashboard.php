<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "student"){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

/* =====================
   FETCH STATISTICS
===================== */

// Total registrations
$total = $conn->prepare("SELECT COUNT(*) as count FROM registrations WHERE user_id=?");
$total->bind_param("i", $user_id);
$total->execute();
$totalResult = $total->get_result()->fetch_assoc();

// Pending payments
$pending = $conn->prepare("SELECT COUNT(*) as count FROM registrations WHERE user_id=? AND payment_status='pending'");
$pending->bind_param("i", $user_id);
$pending->execute();
$pendingResult = $pending->get_result()->fetch_assoc();

// Paid registrations
$paid = $conn->prepare("SELECT COUNT(*) as count FROM registrations WHERE user_id=? AND payment_status='paid'");
$paid->bind_param("i", $user_id);
$paid->execute();
$paidResult = $paid->get_result()->fetch_assoc();

// Registered events list
$stmt = $conn->prepare("
    SELECT events.*, registrations.payment_status 
    FROM registrations
    JOIN events ON registrations.event_id = events.id
    WHERE registrations.user_id = ?
    ORDER BY events.event_date ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$events = $stmt->get_result();

include("../includes/header.php");
?>

<div class="container">

    <!-- HERO SECTION -->
    <div class="glass-card" style="width:100%; max-width:100%; margin-bottom:50px; text-align:center;">
        <h1 style="margin-bottom:10px;">
            Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?> 👋
        </h1>
        <p style="opacity:0.7;">
            Manage your registrations, payments, and event tickets here.
        </p>

        <div style="margin-top:25px;">
            <a href="events.php" class="btn">Browse Events</a>
        </div>
    </div>


    <!-- STATISTICS -->
    <h2 class="section-title">Your Overview</h2>

    <div class="event-grid" style="margin-bottom:50px;">

        <div class="event-card">
            <h3>Total Registrations</h3>
            <p style="font-size:1.8rem; font-weight:700;">
                <?= $totalResult['count'] ?>
            </p>
        </div>

        <div class="event-card">
            <h3>Pending Payments</h3>
            <p style="font-size:1.8rem; font-weight:700; color:#ff008c;">
                <?= $pendingResult['count'] ?>
            </p>
        </div>

        <div class="event-card">
            <h3>Paid Events</h3>
            <p style="font-size:1.8rem; font-weight:700; color:#00ff88;">
                <?= $paidResult['count'] ?>
            </p>
        </div>

    </div>


    <!-- REGISTERED EVENTS -->
    <h2 class="section-title">My Registered Events</h2>

    <?php if($events->num_rows == 0): ?>

        <div class="glass-card" style="text-align:center;">
            <p>You have not registered for any events yet.</p>
            <br>
            <a href="events.php" class="btn">Explore Events</a>
        </div>

    <?php else: ?>

        <div class="event-grid">
            <?php while($event = $events->fetch_assoc()): ?>
                <div class="event-card">

                    <h3><?= htmlspecialchars($event['title']) ?></h3>

                    <p>📅 <?= date("d M Y", strtotime($event['event_date'])) ?></p>

                    <?php if($event['payment_status'] == "paid"): ?>
                        <span class="badge" style="background:rgba(0,255,100,0.2); color:#00ff88;">
                            Paid
                        </span>
                    <?php else: ?>
                        <span class="badge">
                            Payment Pending
                        </span>
                    <?php endif; ?>

                    <br><br>

                    <?php if($event['payment_status'] == "pending"): ?>
                        <a href="payment.php?id=<?= $event['id'] ?>" class="btn">
                            Pay Now
                        </a>
                    <?php else: ?>
                        <a href="ticket.php?id=<?= $event['id'] ?>" class="btn">
                            View Ticket
                        </a>
                    <?php endif; ?>

                </div>
            <?php endwhile; ?>
        </div>

    <?php endif; ?>

</div>

<?php include("../includes/footer.php"); ?>