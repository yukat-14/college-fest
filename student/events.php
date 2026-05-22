<?php
session_start();
include("../config/db.php");

$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<?php include("../includes/header.php"); ?>

<div style="max-width:1200px; margin:80px auto; padding:0 20px;">

    <h2 style="margin-bottom:40px; font-size:2.2rem;">
        Upcoming Events
    </h2>

    <?php if($result->num_rows == 0): ?>
        <p style="opacity:0.7;">No events available right now.</p>
    <?php else: ?>

    <div class="event-grid">
        <?php while($event = $result->fetch_assoc()): ?>
            <div class="event-card">

                <h3 style="font-size:1.4rem; margin-bottom:10px;">
                    <?= htmlspecialchars($event['title']) ?>
                </h3>

                <p style="opacity:0.8;">
                    <?= htmlspecialchars($event['category']) ?> 
                    | 
                    <?= ucfirst($event['type']) ?>
                </p>

                <p style="margin:10px 0;">
                    📅 <?= date("d M Y", strtotime($event['event_date'])) ?>
                </p>

                <p style="font-weight:600; margin-bottom:15px;">
                    ₹<?= number_format($event['fee'],2) ?>
                </p>

                <!-- <a href="event_details.php?id=<?= $event['id'] ?>" class="btn">
                    View Details
                </a> -->
                <a href="/college-fest/student/event_details.php?id=<?= $event['id'] ?>" class="btn">
    View Details
</a>

            </div>
        <?php endwhile; ?>
    </div>

    <?php endif; ?>

</div>

<?php include("../includes/footer.php"); ?>
