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

$user_id = $_SESSION['user']['id'];
$event_id = intval($_GET['id']);

/* =========================
   FETCH EVENT
========================= */
$stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Invalid event.");
}

$event = $result->fetch_assoc();

/* =========================
   CHECK IF STUDENT REGISTERED
========================= */
$check = $conn->prepare("SELECT id FROM registrations WHERE user_id=? AND event_id=?");
$check->bind_param("ii", $user_id, $event_id);
$check->execute();
$reg = $check->get_result();

if($reg->num_rows == 0){
    header("Location: events.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">

    <div class="glass-card" style="max-width:700px; width:100%;">

        <h2 style="margin-bottom:20px;">
            Payment Instructions
        </h2>

        <p style="margin-bottom:15px;">
            Event: <strong><?= htmlspecialchars($event['title']) ?></strong>
        </p>

        <p style="margin-bottom:20px;">
            Amount to Pay: <strong>₹<?= number_format($event['fee'],2) ?></strong>
        </p>

        <hr style="margin:25px 0; opacity:0.3;">

        <?php if($event['fee'] > 0): ?>

            <h3>💳 UPI Payment</h3>

            <p style="margin-top:10px;">
                UPI ID: <strong id="upi-id">collegefest@sbi</strong>
            </p>

            <button onclick="copyUPI()" class="btn" style="margin-top:10px;">
                Copy UPI ID
            </button>

            <div style="margin-top:20px; text-align:center;">
                <img src="../assets/upi_qr.png" 
                     alt="UPI QR" 
                     style="width:200px; border-radius:15px;">
            </div>

            <hr style="margin:30px 0; opacity:0.3;">

            <h3>🏦 Net Banking Details</h3>

            <p style="margin-top:10px;">
                Account Name: XYZ College<br>
                Account No: 1234567890<br>
                IFSC Code: SBIN0001234<br>
                Bank: State Bank of India
            </p>

            <hr style="margin:30px 0; opacity:0.3;">

            <div style="text-align:center;">
                <a href="https://forms.gle/Parqb8PVa2Ri1KNy7"
                   target="_blank" 
                   class="btn">
                    Submit Payment Details
                </a>
            </div>

        <?php else: ?>

            <p>This event is free. No payment required.</p>

        <?php endif; ?>

    </div>

</div>

<script>
function copyUPI() {
    const upi = document.getElementById("upi-id").innerText;
    navigator.clipboard.writeText(upi);
    alert("UPI ID copied!");
}
</script>

<?php include("../includes/footer.php"); ?>