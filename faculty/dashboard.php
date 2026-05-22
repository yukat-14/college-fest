<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'faculty'){
    header("Location: ../auth/login.php");
    exit();
}

include("../includes/header.php");
?>

<div class="hero">
    <h1>Faculty Dashboard 👨‍🏫</h1>
    <p>Manage events & upload results</p>

    <a href="#" class="btn">Manage Events</a>
    <a href="#" class="btn">Upload Results</a>
</div>

<?php include("../includes/footer.php"); ?>