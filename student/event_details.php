<?php
session_start();
include("../config/db.php");

if(!isset($_GET['id'])){
    header("Location: events.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    include("../includes/header.php");
    echo "<div class='container'><p>Event not found.</p></div>";
    include("../includes/footer.php");
    exit();
}

$event = $result->fetch_assoc();

include("../includes/header.php");
?>

<div class="container">

    <div class="event-card" style="max-width:700px; margin:auto;">

        <h2 style="margin-bottom:15px;">
            <?= htmlspecialchars($event['title']) ?>
        </h2>

        <span class="badge">
            <?= htmlspecialchars($event['category']) ?>
        </span>

        <p><strong>Type:</strong> <?= ucfirst($event['type']) ?></p>
        <p><strong>Date:</strong> <?= date("d M Y", strtotime($event['event_date'])) ?></p>
        <p><strong>Fee:</strong> ₹<?= number_format($event['fee'],2) ?></p>

        <p style="margin-top:20px;">
            <?= nl2br(htmlspecialchars($event['description'])) ?>
        </p>

        <?php if(!empty($event['brochure'])): ?>
            <br>
            <a href="../<?= htmlspecialchars($event['brochure']) ?>" target="_blank" class="btn">
                View Brochure
            </a>
        <?php endif; ?>

        <br><br>

        <?php if(isset($_SESSION['user'])): ?>
            <a href="register_event.php?id=<?= $event['id'] ?>" class="btn">
                Register Now
            </a>
        <?php else: ?>
            <a href="../auth/login.php" class="btn">
                Login to Register
            </a>
        <?php endif; ?>

    </div>

</div>

<?php include("../includes/footer.php"); ?>