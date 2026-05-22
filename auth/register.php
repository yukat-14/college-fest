<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(empty($name) || empty($email) || empty($password)){
        echo "<script>alert('All fields are required');</script>";
    }
    else{

        // 🔥 OFFICIAL COLLEGE DOMAIN
        $allowed_domain = "sfscollege.in";

        // Extract domain
        $domain = substr(strrchr($email, "@"), 1);

        if($domain === false){
            echo "<script>alert('Invalid Email Format');</script>";
        }
        else if(strtolower($domain) !== strtolower($allowed_domain)){
            echo "<script>alert('Only official college email (@$allowed_domain) allowed');</script>";
        }
        else{

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $result = $check->get_result();

            if($result->num_rows > 0){
                echo "<script>alert('Email already registered');</script>";
            }
            else{

                $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES (?,?,?,?)");
                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                if($stmt->execute()){
                    echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
                }
                else{
                    echo "<script>alert('Something went wrong');</script>";
                }
            }
        }
    }
}
?>

<div class="hero">
    <h1>Create Account</h1>

    <form method="POST" style="margin-top:40px;">

        <input type="text" name="name" placeholder="Full Name"
               required style="padding:10px;width:250px;"><br><br>

        <input type="email" name="email"
               placeholder="College Email (example@sfscollege.in)"
               required style="padding:10px;width:250px;"><br><br>

        <!-- PASSWORD FIELD WITH EYE TOGGLE -->
        <div style="position:relative; width:250px; margin:auto;">
            <input type="password" id="password" name="password"
                   placeholder="Password"
                   required style="padding:10px; width:100%;">

            <span onclick="togglePassword('password', this)"
                  style="position:absolute; right:10px; top:10px; cursor:pointer;">
                👁
            </span>
        </div>
        <br>

        <select name="role" style="padding:10px;width:250px;">
            <option value="student">Student</option>
            <option value="faculty">Faculty</option>
        </select><br><br>

        <button type="submit" name="register" class="btn">Register</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>