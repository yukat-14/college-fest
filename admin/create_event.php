<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['create'])){

    $title = $_POST['title'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $fee = empty($_POST['fee']) ? 0 : $_POST['fee'];
    $faculty_id = $_POST['faculty_id'];

    $brochurePath = NULL;

    if(isset($_FILES['brochure']) && $_FILES['brochure']['error'] == 0){
        $fileName = time() . "_" . $_FILES['brochure']['name'];
        $target = "../uploads/brochures/" . $fileName;

        move_uploaded_file($_FILES['brochure']['tmp_name'], $target);
        $brochurePath = "uploads/brochures/" . $fileName;
    }

    $stmt = $conn->prepare("INSERT INTO events (title, category, type, description, event_date, fee, faculty_id, brochure)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdss", $title, $category, $type, $description, $event_date, $fee, $faculty_id, $brochurePath);
    $stmt->execute();

    $success = "Event Created Successfully!";
}

$faculty = $conn->query("SELECT id, name FROM users WHERE role='faculty'");

include("../includes/header.php");
?>

<div class="container">

    <div class="glass-card admin-card-wide">

        <h2 style="margin-bottom:30px;">Create Event</h2>

        <?php if(isset($success)): ?>
            <p style="color:lime; margin-bottom:20px;">
                <?= $success ?>
            </p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-form">

            <input type="text" name="title" placeholder="Event Title" required>

            <input type="text" name="category" placeholder="Category">

            <select name="type">
                <option value="inter">Inter College </option>
                <option value="intra">Intra College</option>
            </select>

            <textarea name="description" placeholder="Description"></textarea>

            <input type="date" name="event_date">

            <input type="number" name="fee" placeholder="Fee">

            <select name="faculty_id">
                <option value="">Assign Faculty</option>
                <?php while($row = $faculty->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="file" name="brochure">

            <button name="create" class="btn">Create Event</button>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>