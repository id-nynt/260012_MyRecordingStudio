<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Location</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
    // Include necessary files and check access
    include("../include/inc_dbconnect.php");
    include("../include/inc_header.php");
    include("../include/inc_functions.php");
    include("../classes/User.php");
    include("../classes/Location.php");
    include("../classes/Booking.php");
    updateExpiredBookings($conn);
    checkUserAccess('admin');
    ?>

    <!-------------- Navigation and page title -------------->
    <p><a href="AdminDashboard.php">Back to Dashboard</a> / <a href="AdminManageLocation.php">Locations Management</a></p>
    <h2>Create New Location</h2>
    
    <!-------------- Location form --------------->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <table class="form-table-middle">
            <tr>
                <td>Location Name:</td>
                <td><input type="text" name="locationName"></td>
            </tr>
            <tr>
                <td>Description:</td>
                <td><textarea name="description" rows="4" cols="22"></textarea></td>
            </tr>
            <tr>
                <td>Number of Studios:</td>
                <td><input type="text" name="numberOfStudios"></td>
            </tr>
            <tr>
                <td>Cost per Hour:</td>
                <td><input type="text" name="costPerHour"></td>
            </tr>
        </table>
        <input type="submit" name="submit" value="Create Location">
    </form>
    <hr>

    <?php
    if (isset($_POST['submit'])) {
        // =====================
        // VALIDATE INPUT FIELDS
        // =====================
        $errors_arr = array();
        
        // Validate location name
        $locationName = stripslashes($_POST['locationName']);
        $locationName = trim($locationName);
        $locationName_errors = validateLocationName($locationName);
        if (!empty($locationName_errors)) {
            $errors_arr = array_merge($errors_arr, $locationName_errors);
            $locationName = "";
        }
        
        // Validate description
        $description = stripslashes($_POST['description']);
        $description = trim($description);
        $description_errors = validateLocationDescription($description);
        if (!empty($description_errors)) {
            $errors_arr = array_merge($errors_arr, $description_errors);
            $description = "";
        }

        // Validate number of studios
        $numberOfStudios = stripslashes($_POST['numberOfStudios']);
        $numberOfStudios = trim($numberOfStudios);
        $numberOfStudios_errors = validateNumberOfStudios($numberOfStudios);
        if (!empty($numberOfStudios_errors)) {
            $errors_arr = array_merge($errors_arr, $numberOfStudios_errors);
            $numberOfStudios = "";
        }

        // Validate cost per hour
        $costPerHour = stripslashes($_POST['costPerHour']);
        $costPerHour = trim($costPerHour);
        $costPerHour_errors = validateCostPerHour($costPerHour);
        if (!empty($costPerHour_errors)) {
            $errors_arr = array_merge($errors_arr, $costPerHour_errors);
            $costPerHour = "";
        }

        // =====================
        // CHECK IF LOCATION NAME ALREADY EXISTS
        // =====================
        if (count($errors_arr) == 0) {
            try {
                $existingLocation = Location::getLocationByName($conn, $locationName);
                if ($existingLocation !== null) {
                    $errors_arr[] = "A location with that name already exists. Please choose a different name.";
                    $locationName = "";
                }
            } catch (Exception $e) {
                $errors_arr[] = $e->getMessage();
            }
        }

        // =====================
        // OUTPUT ERRORS IF ANY, OTHERWISE SAVE NEW LOCATION TO DATABASE
        // =====================

        // Check errors
        if (count($errors_arr) > 0) {
            displayErrors($errors_arr);
        } else {
            try {
                $newLocation = Location::createLocation($conn, $locationName, $description, $numberOfStudios, $costPerHour);
                if ($newLocation !== null) {
                    echo "<div class='display-list'><p>New location created successfully with following details:</p>";
                    echo "<ul>";
                    echo "<li>Location ID: " . $newLocation->getLocationID() . "</li>";
                    echo "<li>Location Name: " . $newLocation->getLocationName() . "</li>";
                    echo "<li>Description: " . $newLocation->getDescription() . "</li>";
                    echo "<li>Number of Studios: " . $newLocation->getNumberOfStudios() . "</li>";
                    echo "<li>Cost per Hour: $" . $newLocation->getCostPerHour() . "</li>";
                    echo "</ul></div>";
                }
            } catch (Exception $e) {
                echo "<p>" . $e->getMessage() . "</p>";
            }
        }
    }
    $conn->close();
    
    // Footer
    include("../include/inc_footer.php");
    ?>
</body>
</html>