<!DOCTYPE html>
<html>
<head>
<title>Create Table</title>
</head>
<body>
<?php
    // Include database connection settings
    include '../include/inc_dbconnect.php';

    // -------------------------
    // Create table Users
    // -------------------------
    try {
        $sql = "CREATE TABLE Users (
            userID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(10) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            type ENUM('admin', 'client') NOT NULL,
            passwordHash VARCHAR(255) NOT NULL
            )";

        $conn->query($sql);
        echo "<p>Table Users created successfully</p>";
    }
    catch (mysqli_sql_exception $e) {
            die("Error creating table Users: " . $e->getCode(). ": " . $e->getMessage());
    }

    // -------------------------
    // Create table Locations
    // -------------------------
    try {
        $sql = "CREATE TABLE Locations (
            locationID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            locationName VARCHAR(100) NOT NULL,
            description VARCHAR(255) NOT NULL,
            numberOfStudios INT NOT NULL,
            costPerHour DECIMAL(10, 2) NOT NULL
            )";

        $conn->query($sql);
        echo "<p>Table Locations created successfully</p>";
    }
    catch (mysqli_sql_exception $e) {
            die("Error creating table Locations: " . $e->getCode(). ": " . $e->getMessage());
    }

    // -------------------------
    // Create table Bookings
    // -------------------------
    try {
        $sql = "CREATE TABLE Bookings (
            bookingID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            clientID INT UNSIGNED NOT NULL,
            locationID INT UNSIGNED NOT NULL,
            bookingDate DATE NOT NULL,
            startTime TIME NOT NULL,
            endTime TIME NOT NULL,
            duration INT NOT NULL,
            totalCost DECIMAL(10, 2) NOT NULL,
            status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
            FOREIGN KEY (clientID) REFERENCES Users(userID),
            FOREIGN KEY (locationID) REFERENCES Locations(locationID))";

        $conn->query($sql);
        echo "<p>Table Bookings created successfully</p>";
    }
    catch (mysqli_sql_exception $e) {
            die("Error creating table Bookings: " . $e->getCode(). ": " . $e->getMessage());
    }

    // End connection
    $conn->close();
?>
</body>
</html>