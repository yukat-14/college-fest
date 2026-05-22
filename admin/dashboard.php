<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

include("../includes/header.php");
?>

<div class="hero">

    <h1>Admin Control Panel 👑</h1>
    <p>Manage FestSphere System</p>

    <div style="margin-top:30px; display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">

        <a href="create_event.php" class="btn">
            Create Event
        </a>

        <a href="manage_events.php" class="btn">
            Manage Events
        </a>

        <a href="#" class="btn">
            View Analytics
        </a>

    </div>

</div>

<?php include("../includes/footer.php"); ?>