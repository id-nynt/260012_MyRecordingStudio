<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Clients Management</title>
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

    $searchTerm = "";
    ?>

    <!-------------- Navigation and page title -------------->
    <p><a href="AdminDashboard.php">Back to Dashboard</a></p>
    <h2>Clients Management</h2>

    <!-------------- Dashboard Options --------------->
    <details>
        <summary>View Clients</summary>
        <p><a href="AdminClientManage.php?action=viewAll">View All Clients</a></p>
        <p><a href="AdminClientManage.php?action=viewCurrent">View Clients Currently Using a Studio</a></p>
        <p><a href="AdminClientManage.php?action=viewFutureActive">View Clients With Future Bookings</a></p>
    </details>

    <details>
        <summary>Search Clients</summary>
            <form method="get" action="AdminClientManage.php">
                <table class="form-table">
                    <tr>
                        <td>Search field:</td>
                        <td>
                            <input type="text" name="searchField" value="<?php echo $searchTerm; ?>" >
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><i>(Search by ID, Name, phone, or email)</i></td>
                    </tr>
                    <tr>
                        <td colspan="2"><input type="submit" value="Search"></td>
                    </tr>
                </table>
            </form>
    </details>

    <hr>

    <?php
    

    //===============================
    // HANDLE VIEW ALL
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewAll") {
        try {
            $clients = User::getAllClients($conn);
            echo "<h3>All Clients</h3>";
            displayClients($clients);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE VIEW CURRENTLY USING STUDIO
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCurrent") {
        try {
            $clients = User::getClientsInCurrentSession($conn);
            echo "<h3>Clients Currently Using a Studio</h3>";
            displayClients($clients);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE VIEW FUTURE ACTIVE
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewFutureActive") {
        try {
            $clients = User::getClientsWithFutureActiveBookings($conn);
            echo "<h3>Clients With Future Bookings</h3>";
            displayClients($clients);
        } catch (Exception $e) {
            echo "<p>Error retrieving clients: " . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE SEARCH
    //===============================
    if (isset($_GET['searchField'])) {
        // Validate search term
        if (empty($_GET['searchField'])) {
            echo "<p>Please enter a search term.</p>";
            $searchTerm = "";
        } else {
            try {
                $searchTerm = stripslashes($_GET['searchField']);
                $searchTerm = trim($searchTerm);
                $clients = User::searchClients($conn, $searchTerm);
                echo "<h3>Search Results for '" . htmlspecialchars($searchTerm) . "'</h3>";
                displayClients($clients);
            } catch (Exception $e) {
                echo "<p>Error retrieving clients: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    $conn->close();
    // Footer
    include("../include/inc_footer.php");
    ?>
</body>
</html>
