<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MRS - Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- HEADER -->
    <h1>My Recording Studio</h1>
    <p>Welcome to My Recording Studio! Please register to create an account and book a studio.</p>
    <hr />

    <!-- REGISTER -->
    <h2>REGISTER</h2>
    <form method="POST" action="RegisterProcess.php">
        <table class="form-table-middle">
            <tr>
                <td>Type:</td>
                <td>
                    <input type="radio" name="type" value="client"> Client
                    <input type="radio" name="type" value="admin"> Admin
                </td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="text" name="email" ></td>
            </tr>
            <tr>
                <td>Name:</td>
                <td><input type="text" name="name" ></td>
            </tr>
            <tr>
                <td>Phone:</td>
                <td><input type="text" name="phone" ></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" ></td>
            </tr>
            <tr>
                <td>Confirm password:</td>
                <td><input type="password" name="confirmpassword" ></td>
            </tr>
            
        </table>
        <p><i>(Passwords are case-sensitive and must be at least 6 characters long)</i></p>

        <input type="reset" name="reset" value="Reset Registration Form" />
        <input type="submit" value="Register">
    </form>
    <br>
    <a href="Login.php">Back to Login</a>

    <!-- LOGIN -->

<?php include("../include/inc_footer.php"); ?>
</body>
</html>

