<?php
// ==========================
// CONFIGURATION
// ==========================
// Function to check user access based on session
function checkUserAccess(string $requiredType) {
    // Check if user is logged in
    if (!isset($_SESSION['userID'])) {
        header("Location: Login.php");
        exit;
    }
    
    // Check if user type matches required type
    if ($_SESSION['type'] !== $requiredType) {
        echo "<h2>Access Denied</h2>";
        echo "<p>You do not have permission to access this page.</p>";
        echo "<p>Required access: " . htmlspecialchars($requiredType) . " | Your type: " . htmlspecialchars($_SESSION['type']) . "</p>";
        echo "<p><a href='Login.php'>Return to Login</a></p>";
        exit;
    }
}

// ==========================
// DATABASE AUTOUPDATE
// ==========================
// Function to update completed bookings
function updateExpiredBookings($conn) {
    try {
        $sql = "UPDATE Bookings 
                SET status = 'completed' 
                WHERE status = 'active' 
                AND (bookingDate < CURDATE() 
                     OR (bookingDate = CURDATE() AND endTime <= CURTIME()))";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        echo "<p>Error updating bookings: " . $e->getMessage() . "</p>";
    }
}

// ==========================
// VALIDATION FUNCTIONS
// ==========================

// VALIDATION FOR USER ATTRIBUTES

// Function to validate ID format (positive integer)
function validateID(string $id, string $field): array {
    $errors = [];
    if (empty($id)) {
        $errors[] = "You need to enter an $field ID.";
    } else if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        $errors[] = "You need to enter a valid $field ID (positive integer).";
    }
    return $errors;
}

// Function to validate email format
function validateEmail(string $email): array {
    $errors = [];
    if (empty($email)) {
        $errors[] = "You need to enter an e-mail address.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "You need to enter a valid e-mail address.";
    }
    return $errors;
}

// Function to validate name format
function validateName(string $name): array {
    $errors = [];
    if (empty($name)) {
        $errors[] = "You need to enter your name.";
    } else if (!preg_match("/^[a-zA-Z-' ]+$/", $name)) {
        $errors[] = "You need to enter a valid name using letters, hyphens, apostrophes, and spaces.";
    }
    return $errors;
}

// Function to validate phone number format
function validatePhoneNumber(string $phone): array {
    $errors = [];
    if (empty($phone)) {
        $errors[] = "You need to enter a phone number.";
    } else if (!preg_match("/^04[0-9]{8}$/", $phone)) {
        $errors[] = "You need to enter a valid Australian phone number (04 XXXX XXXX).";
    }
    return $errors;
}

// Function to validate password and confirmation password
function validatePassword(string $password, string $confirmPassword): array {
    $errors = [];
    if (empty($password)) {
        $errors[] = "You need to enter a password.";
    }
    if (empty($confirmPassword)) {
        $errors[] = "You need to enter a confirmation password.";
    }
    if (!empty($password) && !empty($confirmPassword)) {
        if (strlen($password) < 6) {
            $errors[] = "The password is too short.";
        }
        if ($password !== $confirmPassword) {
            $errors[] = "The passwords do not match.";
        }
    }
    return $errors;
}

// VALIDATION FOR LOCATION ATTRIBUTES

// Function to validate location name
function validateLocationName(string $locationName): array {
    $errors = [];
    if (empty($locationName)) {
        $errors[] = "You need to enter a location name.";
    } else if (!empty($locationName) && !preg_match("/^[a-zA-Z0-9-' ]+$/", $locationName)) {
        $errors[] = "You need to enter a valid location name.";
    }
    return $errors;
}

// Function to validate location description
function validateLocationDescription(string $description): array {
    $errors = [];
    if (empty($description)) {
        $errors[] = "You need to enter a description.";
    }
    return $errors;
}

// Function to validate number of studios
function validateNumberOfStudios(string $numberOfStudios): array {
    $errors = [];
    if (empty($numberOfStudios)) {
        $errors[] = "You need to enter the number of studios.";
    } else if (!filter_var($numberOfStudios, FILTER_VALIDATE_INT) || $numberOfStudios <= 0) {
        $errors[] = "You need to enter a valid number of studios (positive integer).";
    }
    return $errors;
}

// Function to validate cost per hour
function validateCostPerHour(string $costPerHour): array {
    $errors = [];
    if (empty($costPerHour)) {
        $errors[] = "You need to enter the cost per hour.";
    } else if (!filter_var($costPerHour, FILTER_VALIDATE_FLOAT) || $costPerHour <= 0) {
        $errors[] = "You need to enter a valid cost per hour (positive number).";
    }
    return $errors;
}

// VALIDATION FOR BOOKING ATTRIBUTES

// Function to validate bookingDate
function validateBookingDate(string $bookingDate): array {
    $errors = [];
    if (empty($bookingDate)) {
        $errors[] = "You need to enter a booking date.";
    } else if ($bookingDate < date("Y-m-d")) {
        $errors[] = "Please select a date today or in the future.";
    }
    return $errors;
}

// Function to validate start time
function validateStartTime(string $startTime, string $bookingDate): array {
    $errors = [];
    if (empty($startTime)) {
        $errors[] = "You need to enter a start time.";
    }
    if (!empty($startTime) && (strtotime($startTime) < strtotime("10:00:00") || strtotime($startTime) > strtotime("22:00:00"))) {
        $errors[] = "Our operating hours are from 10:00AM to 10:00PM. Please ensure your start time is within this range.";
    }
    // If booking date is today, start time must be in the future
    if (!empty($startTime) && !empty($bookingDate) && $bookingDate == date("Y-m-d") && $startTime <= date("H:i:s")) {
        $errors[] = "For today's bookings, the start time must be in the future.";
    }
    return $errors;
}

// Function to validate duration
function validateDuration(string $duration, string $startTime): array {
    $errors = [];
    if (empty($duration)) {
        $errors[] = "You need to enter a duration.";
    } else if (!filter_var($duration, FILTER_VALIDATE_INT) || $duration < 1 || $duration > 12) {
        $errors[] = "You need to enter a duration in integer between 1 and 12 in hour unit.";
    }
    
    // Check if end time exceeds operating hours or crosses midnight
    if (!empty($duration) && !empty($startTime) && filter_var($duration, FILTER_VALIDATE_INT)) {
        $endTime = date("H:i:s", strtotime($startTime) + ($duration * 3600));
        if (strtotime($endTime) > strtotime("22:00:00")) {
            $errors[] = "Our operating hours are from 10:00AM to 10:00PM. Please ensure your session duration is within this range.";
        }
        // Check if end time is before start time (crossed midnight)
        if (strtotime($endTime) < strtotime($startTime)) {
            $errors[] = "Bookings cannot cross midnight. Please ensure your session fits within a single day (before 22:00).";
        }
    }
    
    return $errors;
}

// ==========================
// DISPLAY FUNCTIONS
// ==========================

// Function to display locations for admin (with update and delete options)
function displayLocations(array $locations): void {
    if (count($locations) > 0) {
        echo "<table class='display-table'><tr><th>Location ID</th><th>Location Name</th><th>Description</th><th>Number of Studios</th><th>Cost per Hour</th><th>Manage</th></tr>";
        foreach ($locations as $location) {
            echo "<tr>
                    <td>" . $location->getLocationID() . "</td>
                    <td>" . $location->getLocationName() . "</td>
                    <td>" . $location->getDescription() . "</td>
                    <td>" . $location->getNumberOfStudios() . "</td>
                    <td>" . $location->getCostPerHour() . "</td>
                    <td><a href='AdminUpdateLocation.php?locationID=" . $location->getLocationID() . "'>Update Location</a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No locations found.</p>";
    }
}

// Function to display locations for clients
function displayLocationsForClients(array $locations): void {
    if (count($locations) > 0) {
        echo "<table class='display-table'><tr><th>Location ID</th><th>Location Name</th><th>Description</th><th>Number of Studios</th><th>Cost per Hour</th></tr>";
        foreach ($locations as $location) {
            echo "<tr>
                    <td>" . $location->getLocationID() . "</td>
                    <td>" . $location->getLocationName() . "</td>
                    <td>" . $location->getDescription() . "</td>
                    <td>" . $location->getNumberOfStudios() . "</td>
                    <td>" . $location->getCostPerHour() . "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No locations found.</p>";
    }
}

// Function to display bookings for admin (with update and delete options)
function displayBookings(array $bookings, mysqli $conn): void {
    if (count($bookings) > 0) {
        // Display bookings in a table
        echo "<table class='display-table'><tr><th>Booking ID</th><th>Client ID</th><th>Client Name</th><th>Location ID</th><th>Location Name</th><th>Booking Date</th><th>Start Time</th><th>End Time</th><th>Duration</th><th>Total Cost</th><th>Status</th><th>Update</th><th>Cancel</th><th>Delete</th></tr>";
        foreach ($bookings as $booking) {
            // For each object, look up the client name and location name from the database and display them in the table
            try {
                // Get client name
                $client = User::getClientByID($conn, $booking->getClientID());
                $clientName = $client->getName();

                // Get location name
                $location = Location::getLocationByID($conn, $booking->getLocationID());
                $locationName = $location->getLocationName();

            } catch (Exception $e) {
                echo "<p>Error retrieving booking details: " . $e->getMessage() . "</p>";
            }

            // Display update / cancel / delete options only for active bookings
            echo "<tr>
                    <td>" . $booking->getBookingID() . "</td>
                    <td>" . $booking->getClientID() . "</td>
                    <td>" . $clientName . "</td>
                    <td>" . $booking->getLocationID() . "</td>
                    <td>" . $locationName . "</td>
                    <td>" . $booking->getBookingDate() . "</td>
                    <td>" . $booking->getStartTime() . "</td>
                    <td>" . $booking->getEndTime() . "</td>
                    <td>" . $booking->getDuration() . "h</td>
                    <td>$" . $booking->getTotalCost() . "</td>
                    <td>" . $booking->getStatus() . "</td>
                    <td>";
            if ($booking->getStatus() == "active") {
                echo "<a href='AdminUpdateBooking.php?bookingID=" . $booking->getBookingID() . "'>Update</a>";
            } else {
                echo "N/A";
            }
                    
            echo "</td>
                    <td>";
            if ($booking->getStatus() == "active") {
                echo "<a href='AdminManageBooking.php?action=CancelBooking&bookingID=" . $booking->getBookingID() . "'>Cancel</a>";
            } else {
                echo "N/A";
            }
                echo "</td>
                    <td><a href='AdminManageBooking.php?action=DeleteBooking&bookingID=" . $booking->getBookingID() . "'>Delete</a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No bookings found.</p>";
    }
}

// Function to display bookings for clients (with update and cancel options)
function displayBookingsForClient(array $bookings, mysqli $conn): void {
    if (count($bookings) > 0) {
        echo "<table class='display-table'><tr><th>Booking ID</th><th>Client ID</th><th>Client Name</th><th>Location ID</th><th>Location Name</th><th>Booking Date</th><th>Start Time</th><th>End Time</th><th>Duration</th><th>Total Cost</th><th>Status</th><th>Update</th><th>Cancel</th></tr>";
        foreach ($bookings as $booking) {
            // For each object, look up the location name
            try {
                // Get client name
                $client = User::getClientByID($conn, $booking->getClientID());
                $clientName = $client->getName();

                // Get location name
                $location = Location::getLocationByID($conn, $booking->getLocationID());
                $locationName = $location->getLocationName();

            } catch (Exception $e) {
                echo "<p>Error retrieving booking details: " . $e->getMessage() . "</p>";
            }

            // Display update / cancel options only for active bookings
            echo "<tr>
                    <td>" . $booking->getBookingID() . "</td>
                    <td>" . $booking->getClientID() . "</td>
                    <td>" . $clientName . "</td>
                    <td>" . $booking->getLocationID() . "</td>
                    <td>" . $locationName . "</td>
                    <td>" . $booking->getBookingDate() . "</td>
                    <td>" . $booking->getStartTime() . "</td>
                    <td>" . $booking->getEndTime() . "</td>
                    <td>" . $booking->getDuration() . "h</td>
                    <td>$" . $booking->getTotalCost() . "</td>
                    <td>" . $booking->getStatus() . "</td>
                    <td>";
            if ($booking->getStatus() == "active") {
                echo "<a href='ClientUpdateBooking.php?bookingID=" . $booking->getBookingID() . "'>Update</a>";
            } else {
                echo "N/A";
            }
                    
            echo "</td>
                    <td>";
            if ($booking->getStatus() == "active") {
                echo "<a href='ClientManageBooking.php?action=CancelBooking&bookingID=" . $booking->getBookingID() . "'>Cancel</a>";
            } else {
                echo "N/A";
            }
                echo "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No bookings found.</p>";
    }
}

// Function to display clients
function displayClients(array $clients): void {
    if (count($clients) > 0) {
        echo "<table class='display-table'><tr><th>Client ID</th><th>Name</th><th>Phone</th><th>Email</th></tr>";
        foreach ($clients as $client) {
            echo "<tr>
                    <td>" . $client->getUserID() . "</td>
                    <td>" . $client->getName() . "</td>
                    <td>" . $client->getPhone() . "</td>
                    <td>" . $client->getEmail() . "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No clients found.</p>";
    }
}

// ==========================
// OTHER FUNCTIONS
// ==========================

// Function to calculate end time based on start time and duration
function calculateEndTime(string $startTime, int $duration): string {
    return date("H:i:s", strtotime($startTime) + ($duration * 3600));
}

// Function to calculate total cost for a booking based on duration and location ID
function calculateTotalCost($conn, $locationID, $duration) {
    // Retrieve cost per hour from location and calculate total cost
    try {
        $sql = "SELECT costPerHour FROM Locations WHERE locationID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $locationID);
        $stmt->execute();
        $stmt->bind_result($costPerHour);
        $stmt->fetch();
        $stmt->close();

        return $costPerHour * $duration;
    } catch (Exception $e) {
        echo "<p>Error calculating total cost: " . $e->getMessage() . "</p>";
    }
}

// Function to display error messages in a consistent format
function displayErrors(array $errors): void {
    if (!empty($errors)) {
        echo "<div class='display-errors'><p>Errors:</p><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul></div>";
    }
}
?>