<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        // DEBUG TEST (TEMPORARY)
        // echo $user['password']; exit();

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user;

            if($user['role'] == "admin"){
                header("Location: ../admin/dashboard.php");
            } elseif($user['role'] == "faculty"){
                header("Location: ../faculty/dashboard.php");
            } else {
                header("Location: ../student/dashboard.php");
            }

            exit();

        } else {
            $error = "Invalid Password";
        }

    } else {
        $error = "User Not Found";
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="hero"
    style="min-height:80vh;">
    <h1>Login</h1>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" style="margin-top:40px;">
        <input type="email" name="email" placeholder="Email" required style="padding:10px;width:250px;"><br><br>
        <input type="password" name="password" placeholder="Password" required style="padding:10px;width:250px;"><br><br>

        <button type="submit" name="login" class="btn">Login</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>