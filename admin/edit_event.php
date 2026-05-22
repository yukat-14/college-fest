<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if(!$event){
    die("Event not found");
}

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $fee = empty($_POST['fee']) ? 0 : $_POST['fee'];

    $stmt = $conn->prepare("UPDATE events SET title=?, category=?, type=?, description=?, event_date=?, fee=? WHERE id=?");
    $stmt->bind_param("sssssdi", $title, $category, $type, $description, $event_date, $fee, $id);
    $stmt->execute();

    header("Location: manage_events.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">

<div class="glass-card admin-card-wide">

<h2>Edit Event</h2>

<form method="POST" class="admin-form">

<input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>

<input type="text" name="category" value="<?= htmlspecialchars($event['category']) ?>">

<select name="type">
<option value="inter" <?= $event['type']=="inter" ? "selected" : "" ?>>Inter College</option>
<option value="intra" <?= $event['type']=="intra" ? "selected" : "" ?>>Intra College</option>
</select>

<textarea name="description"><?= htmlspecialchars($event['description']) ?></textarea>

<input type="date" name="event_date" value="<?= $event['event_date'] ?>">

<input type="number" name="fee" value="<?= $event['fee'] ?>">

<button name="update" class="btn">Update Event</button>

</form>

</div>

</div>

<?php include("../includes/footer.php"); ?>