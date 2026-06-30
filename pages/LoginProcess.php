<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Verification</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>My Recording Studio</h1>
<hr>
<h2>Login</h2>

<?php
$errors = 0;

try {
    include ("../include/inc_dbconnect.php");
    include ("../include/inc_functions.php");
    include ("../classes/User.php");

    // Get form input
    $email = stripslashes($_POST['email']);
    $password = stripslashes($_POST['password']);
    
    if (empty($email) || empty($password)) {
        echo "<p> Email and password required.</p>";
        $errors++;
    }

    if ($errors == 0) {
        # Get user record by email
        $user = User::getUserByEmail($conn, $email);
        if ($user === null) {
            echo "<p>Cannot find user with that email.</p>\n";
            ++$errors;
        } else {
            if (password_verify($password, $user->getPasswordHash())) {
                $name = $user->getName();
                echo "<p>Welcome, $name!</p>";
                
                # Store user information in session variables
                $_SESSION['userID'] = $user->getUserID();
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['type'] = $user->getType();
                if ($user->getType() == 'admin') {
                    header("Location: AdminDashboard.php");
                } else {
                    header("Location: ClientDashboard.php");
                }
                exit();
            }
            else {
                echo "<p>The e-mail address/password combination entered is not valid.</p>\n";
                ++$errors;
            }
        }
    }
    $conn->close();  
}
catch(mysqli_sql_exception $e) {
    echo "<p>Error: unable to connect/insert record in the database.</p>";
    ++$errors;
}
if ($errors > 0) {
	echo "<p>Please use your browser's BACK button to return to the form and fix the errors indicated.</p>\n";
}


?>
</body>
</html>