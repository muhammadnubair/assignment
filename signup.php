<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>

    <form method="post" name="signupForm">
        <table class="table text-center m-auto w-50 mt-5 border border-3 border-dark rounded">
            <tr class="table-dark ">
                <th colspan="2">SignUp Form</th>
            </tr>
            <tr>
                <td><label class="form-label">First Name</label></td>
                <td><input class="form-control" type="text" name="fname" required></td>
            </tr>
            <tr>
                <td><label>Last Name</label></td>
                <td><input class="form-control" type="text" name="lname" required></td>
            </tr>
            <tr>
                <td><label>Gender</label></td>
                <td>
                    <select class="form-control" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label>Age</label></td>
                <td><input class="form-control" type="number" min="10" max="50" name="age" required></td>
            </tr>
            <tr>
                <td><label>Email</label></td>
                <!-- type text bcz it only checks @ , abc@abc -->
                <td><input class="form-control" type="text" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Invalid Email" name="email" required></td>
            </tr>
            <tr>
                <td><label>Username</label></td>
                <td><input class="form-control" type="text" name="username" required></td>
            </tr>
            <tr>
                <!-- uppercase, lowercase, numbers, symbols and min 8 characters -->
                <td><label>Password</label></td>
                <td><input class="form-control" type="text" pattern="(?=^.{8,}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" title="Invalid Passsword" name="password" required></td>
            </tr>
            <tr>
                <td><label>Confirm Password</label></td>
                <td><input class="form-control" type="text" name="confirmPassword" required></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="signupBtn" onclick="return checkPassword()" value="signUp" class="btn btn-dark"></td>
            </tr>
        </table>
    </form>
    <?php
    include './db.php';

    if(isset($_POST['signupBtn'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
     $age = $_POST['age'];
    $email = $_POST['email'];
     $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    
    $query = "INSERT INTO signup VALUES (NULL,'$fname','$lname' ,'$gender','$age','$email','$username','$password' ,'admin')";


    $result = mysqli_query($conn, $query);
    if ($result){

    echo "<script>alert('signup succesfull please login'); window.location.href='login.php';</script>";
    } else{
    echo "<script>alert('signup failed! please try again.');</script>";
}
    }
    
    
    ?>



    <script>
        function checkPassword() {

            var password = signupForm.password.value;
            var confirmPassword = signupForm.confirmPassword.value;

            if (password != confirmPassword) {
                alert("Password do not match");
                return false;
            } else {
                return true;
            }
        }
    </script>
</body>

</html>