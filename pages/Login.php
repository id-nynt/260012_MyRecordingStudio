<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Recording Studio - User Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <meta name="google-site-verification" content="Kb1Mh_cKIHb3id_1JZJu3uuUC1fkpyRN-1MjoreGTpo" />
</head>

<body>

    <!-- HEADER -->
    <h1>My Recording Studio</h1>
    <p>Welcome to My Recording Studio! Please log in to access your account and book a studio.</p>
    <hr />
    
    <!-- LOGIN -->
    <h2>LOGIN</h2>
    <form method="POST" action="LoginProcess.php">
        <table class="form-table-middle">
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password"></td>
            </tr>
        </table>
        <p><i>(Passwords are case-sensitive and must be at least 6 characters long)</i></p>

        <input type="reset" name="reset" value="Reset Login Form" />
        <input type="submit" value="Login">
    </form>
    <br />

    <i>Don't have an account? <a href="Register.php">Register new account</a></i>

<?php include("../include/inc_footer.php"); ?>
</body>
</html>

