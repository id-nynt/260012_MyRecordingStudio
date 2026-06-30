<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Process</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>My Recording Studio</h1>

<hr>

<h2>REGISTER</h2>

<?php
    // Include necessary files
    include("../include/inc_dbconnect.php");
    include("../include/inc_functions.php");
    include("../classes/User.php");
    updateExpiredBookings($conn);

    $errors_arr = array();
    $type = "";
    $email = "";
    $name = "";
    $phone = "";
    $password = "";
    $confirmpassword = "";

    // =====================
    // VALIDATE INPUT FIELDS
    // =====================

    // Validate type
    if (empty($_POST['type'])) {
        $errors_arr[] = "You need to select a user type.";
    } else {
        $type = $_POST['type'];
    }

    // Validate email
    $email = stripslashes($_POST['email']);
    $email = trim($email);
    $email_errors = validateEmail($email);
    if (!empty($email_errors)) {
        $errors_arr = array_merge($errors_arr, $email_errors);
        $email = "";
    }

    // Validate name
    $name = stripslashes($_POST['name']);
    $name = trim($name);
    $name_errors = validateName($name);
    if (!empty($name_errors)) {
        $errors_arr = array_merge($errors_arr, $name_errors);
        $name = "";
    }

    // Validate phone number in Australian format
    $phone = stripslashes($_POST['phone']);
    $phone = trim($phone);
    $phone_errors = validatePhoneNumber($phone);
    if (!empty($phone_errors)) {
        $errors_arr = array_merge($errors_arr, $phone_errors);
        $phone = "";
    }

    // Validate password
    $password = stripslashes($_POST['password']);
    $confirmpassword = stripslashes($_POST['confirmpassword']);
    
    $password_errors = validatePassword($password, $confirmpassword);
    if (!empty($password_errors)) {
        $errors_arr = array_merge($errors_arr, $password_errors);
        $password = "";
        $confirmpassword = "";
    }

    // =====================
    // CHECK FOR DUPLICATE EMAIL AND PHONE IN DATABASE
    // =====================

    if (empty($errors_arr)) {
        try {            
            // Check if email already exists using class method
            $existingUser = User::getUserByEmail($conn, $email);
            if ($existingUser !== null) {
                $errors_arr[] = "An account with this email already exists. Please use a different email.";
            }
            // Check if phone number already exists using class method
            $existingUser = User::getUserByPhone($conn, $phone);
            if ($existingUser !== null) {
                $errors_arr[] = "An account with this phone number already exists. Please use a different phone number.";
            }
        }
        catch (Exception $e) {
            $errors_arr[] = "Error connecting to the database: " . $e->getMessage();
        }
    }

    // =====================
    // OUTPUT ERRORS IF ANY, OTHERWISE SAVE NEW USER TO DATABASE
    // =====================
    // Output errors if any
    if (!empty($errors_arr)) {
        echo "<p>Please use your browser's BACK button to return to the form and fix the errors indicated:</p>";
        echo "<ul>";
        foreach ($errors_arr as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>"
        ;
    }
    // If no errors
    else {
        try {
            
            // Hash the password using bcrypt
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Save new user to database
            $newUser = User::createUser($conn, $email, $name, $phone, $type, $hashed_password);

            echo "<p>Thank you, $name. Your account has been created successfully.</p><p>You can now <a href='Login.php'>login</a>.</p>";
            // Get auto-generated ID and store in session
            $UserID = $newUser->getUserID();  // Get auto-generated ID
            $_SESSION['UserID'] = $UserID;

        } catch (Exception $e) {
            echo "<p>Error saving to the database: " . $e->getMessage() . "</p>";
        }
    }
    $conn->close();
?>
</body>
</html>