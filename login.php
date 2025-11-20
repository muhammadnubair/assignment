<?php
include('./db.php');
session_start();

// Agar already login hai to dashboard par bhejo
if (isset($_SESSION['username'])) {
    header('location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">

    <form action="" method="post" class="m-auto w-50 mt-5 border border-3 border-dark rounded p-4">
        <input class="form-control" type="text" name="username" required placeholder="Enter your username">
        <br>
        <input class="form-control" type="password" name="password" required placeholder="Enter your password" id="showPass">
        <br>

        <label class="form-label">Show password</label>
        <input type="checkbox" onclick="togglePassword()">
        <br><br>

        <button class="btn btn-dark" name="loginbtn">Login</button>

        <a href="./singup.php" class="btn btn-dark text-decoration-none text-light">Signup</a>
    </form>

<?php
// ---------- LOGIN LOGIC ----------
if (isset($_POST['loginbtn'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query
    $query = "SELECT * FROM signup WHERE username='$username' AND password='$password'";
    $run = mysqli_query($conn, $query);

    // Count rows
    $total_rows = mysqli_num_rows($run);

    if ($total_rows == 1) {

        $_SESSION['username'] = $username;
        $_SESSION['last_time'] = time();

        header("location: dashboard.php");
        exit();

    } else {
        echo "<script>alert('Username or password is incorrect!')</script>";
    }
}
?>

<script>
function togglePassword() {
    var showPass = document.getElementById("showPass");
    showPass.type = (showPass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>