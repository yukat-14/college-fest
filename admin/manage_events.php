<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$result = $conn->query("SELECT * FROM events ORDER BY event_date DESC");

include("../includes/header.php");
?>

<div class="container">

    <div class="glass-card admin-card-wide">

        <h2 style="margin-bottom:30px;">Manage Events</h2>

        <?php if($result->num_rows == 0): ?>

            <p>No events created yet.</p>

        <?php else: ?>

        <table style="width:100%; border-collapse:collapse; text-align:center;">

            <tr style="border-bottom:1px solid rgba(255,255,255,0.2);">
                <th style="padding:10px;">Event</th>
                <th>Date</th>
                <th>Fee</th>
                <th>Actions</th>
            </tr>

            <?php while($event = $result->fetch_assoc()): ?>

            <tr style="border-bottom:1px solid rgba(255,255,255,0.1);">

                <td style="padding:12px;">
                    <?= htmlspecialchars($event['title']) ?>
                </td>

                <td>
                    <?= date("d M Y", strtotime($event['event_date'])) ?>
                </td>

                <td>
                    ₹<?= number_format($event['fee'],2) ?>
                </td>

                <td>

                    <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn">
                        Edit
                    </a>

                    <a href="delete_event.php?id=<?= $event['id'] ?>"
                       class="btn"
                       onclick="return confirm('Delete this event?')">
                        Delete
                    </a>

                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <?php endif; ?>

    </div>

</div>

<?php include("../includes/footer.php"); ?>