
<!DOCTYPE html>
<html>
<head>
    <title>Festro🔥</title>
    <link rel="stylesheet" href="/college-fest/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <!-- <div class="logo"> Welcome to Festro🔥🎉</div> -->
    <a href="index.php" class="logo">
    <span class="welcome-text">Welcome to</span> 
    <span class="festro-text">Festro🔥🎉</span>
    </a>
    <div class="nav-links">
        <a href="/college-fest/index.php">Home</a>
        <a href="#">Events</a>

        <?php if(isset($_SESSION['user'])): ?>
            <a href="/college-fest/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/college-fest/auth/login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>