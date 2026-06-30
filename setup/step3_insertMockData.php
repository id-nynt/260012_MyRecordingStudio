<!DOCTYPE html>
<html>
<head>
<title>Insert Mock Data - With Test Cases</title>
</head>
<body>
<?php
    // Include database connection settings
    include '../include/inc_dbconnect.php';
    
    // Insert mock data into Users table
    try {
        // prepare and bind
        $statement = $conn->prepare("INSERT INTO Users (name, phone, email, type, passwordHash) VALUES (?, ?, ?, ?, ?)"); 
        $statement->bind_param("sssss", $name, $phone, $email, $type, $password);

        // Add clients
        $name = "Taylor Swift";
        $phone = "0434567890";
        $email = "taylor@mail.com";
        $type = "client";
        $password = password_hash("blankpage", PASSWORD_DEFAULT);
        $statement->execute();

        $name = "Ed Sheeran";
        $phone = "0434567891";
        $email = "ed@mail.com";
        $type = "client";
        $password = password_hash("shapeofwho", PASSWORD_DEFAULT);
        $statement->execute();

        $name = "Adele";
        $phone = "0434567892";
        $email = "adele@mails.com";
        $type = "client";
        $password = password_hash("rollinginthemud", PASSWORD_DEFAULT);
        $statement->execute();

        $name = "Michael Jackson";
        $phone = "0434567893";
        $email = "michael@mail.com";
        $type = "client";
        $password = password_hash("heeltheworld", PASSWORD_DEFAULT);
        $statement->execute();  

        // Add an admin
        $name = "Amy Black";
        $phone = "0434567894";
        $email = "amy@mail.com";
        $type = "admin";
        $password = password_hash("securepassword", PASSWORD_DEFAULT);
        $statement->execute();

        echo "<p><strong>Users:</strong> 5 records inserted</p>";
        
        $statement->close();
    }
    catch (mysqli_sql_exception $e){
            die("Unable to insert into Users table" . $e->getCode(). ": " . $e->getMessage());
    }
    
    // Insert mock data into Locations table
    try {
        // prepare and bind
        $statement = $conn->prepare("INSERT INTO Locations (locationName, description, numberOfStudios, costPerHour) VALUES (?, ?, ?, ?)"); 
        $statement->bind_param("ssid", $locationName, $description, $numberOfStudios, $costPerHour);

        // Add locations
        $locationName = "Sydney";
        $description = "Located in the Sydney CBD.";
        $numberOfStudios = 4;
        $costPerHour = 50.0;
        $statement->execute();

        $locationName = "Wollongong";
        $description = "On Crown Street in Wollongong.";
        $numberOfStudios = 2;
        $costPerHour = 45.0;
        $statement->execute();

        $locationName = "Canberra";
        $description = "Located in the heart of Canberra.";
        $numberOfStudios = 3;
        $costPerHour = 55.0;
        $statement->execute();
        
        echo "<p><strong>Locations:</strong> 3 records inserted</p>";
        
        $statement->close();
    }
    catch (mysqli_sql_exception $e){
            die("Unable to insert into Locations table" . $e->getCode(). ": " . $e->getMessage());
    }

    // Insert mock data into Bookings table
    try {
         echo "<p><strong>Bookings:</strong></p>";
        // prepare and bind
        $statement = $conn->prepare("INSERT INTO Bookings (clientID, locationID, bookingDate, startTime, endTime, duration, totalCost, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"); 
        $statement->bind_param("iisssdds", $clientID, $locationID, $bookingDate, $startTime, $endTime, $duration, $totalCost, $status);

        // ============================================================
        // SECTION 1: PAST BOOKINGS FOR HISTORY TESTING
        // ============================================================
        // Past Booking 1: Completed booking (for client history)
        $clientID = 1;
        $locationID = 2;
        $bookingDate = "2025-12-01";
        $startTime = "14:00:00";
        $endTime = "17:00:00";
        $duration = 3;
        $totalCost = 135.00;
        $status = "completed";
        $statement->execute();

        // Past Booking 2: Cancelled booking (for client history)
        $clientID = 2;
        $locationID = 1;
        $bookingDate = "2025-12-01";
        $startTime = "14:00:00";
        $endTime = "17:00:00";
        $duration = 3;
        $totalCost = 150.00;
        $status = "cancelled";
        $statement->execute();

        echo "<p>- 2 past bookings added</p>";

        // ============================================================
        // SECTION 2: BOUNDARY CASES - OPERATING HOURS LIMITS
        // ============================================================

        // Test Case 1: Booking at exact start time (10:00)
        $clientID = 3;
        $locationID = 1;
        $bookingDate = "2026-07-02";
        $startTime = "10:00:00";
        $endTime = "11:00:00";
        $duration = 1;
        $totalCost = 50.00;
        $status = "active";
        $statement->execute();
        echo "<p>- 1 booking at 10:00 (start of operating hours)</p>";

        // Test Case 2: Booking ending exactly at 22:00
        $clientID = 4;
        $locationID = 2;
        $bookingDate = "2026-07-02";
        $startTime = "21:00:00";
        $endTime = "22:00:00";
        $duration = 1;
        $totalCost = 45.00;
        $status = "active";
        $statement->execute();
        echo "<p>- 1 booking from 21:00 to 22:00 (end of operating hours)</p>";

        // Test Case 3: Long booking utilizing full range (10:00-22:00 = 12 hours max)
        $clientID = 1;
        $locationID = 2;
        $bookingDate = "2026-07-03";
        $startTime = "10:00:00";
        $endTime = "22:00:00";
        $duration = 12;
        $totalCost = 540.00;
        $status = "active";
        $statement->execute();
        echo "<p>- 12-hour maximum duration booking (10:00-22:00)</p>";

        // ============================================================
        // SECTION 3: FULL LOCATION BOOKING SCENARIO
        // ============================================================

        // Fill all 4 studios in Sydney for same time slot
        $bookingDate = "2026-07-04";
        $startTime = "14:00:00";
        $endTime = "17:00:00";
        $duration = 3;
        $totalCost = 150.00;
        $status = "active";

        // Studio 1
        $clientID = 1;
        $locationID = 1;
        $statement->execute();

        // Studio 2
        $clientID = 2;
        $locationID = 1;
        $statement->execute();

        // Studio 3
        $clientID = 3;
        $locationID = 1;
        $statement->execute();

        // Studio 4 (last studio)
        $clientID = 4;
        $locationID = 1;
        $statement->execute();

        echo "<p>- 4 bookings created for Sydney location (fully booked scenario)</p>";

        // ============================================================
        // SECTION 5: CURRENT/FUTURE BOOKINGS FOR CLIENT VIEW
        // ============================================================
        // Current/Future booking 1
        $clientID = 1;
        $locationID = 1;
        $bookingDate = "2026-07-01";
        $startTime = "14:00:00";
        $endTime = "17:00:00";
        $duration = 3;
        $totalCost = 150.00;
        $status = "active";
        $statement->execute();

        // Current/Future booking 2
        $clientID = 2;
        $locationID = 1;
        $bookingDate = "2026-07-01";
        $startTime = "14:00:00";
        $endTime = "17:00:00";
        $duration = 3;
        $totalCost = 150.00;
        $status = "active";
        $statement->execute();

        // Current/Future booking 3
        $clientID = 3;
        $locationID = 1;
        $bookingDate = "2026-07-01";
        $startTime = "14:30:00";
        $endTime = "16:30:00";
        $duration = 2;
        $totalCost = 100.00;
        $status = "active";
        $statement->execute();

        // Current/Future booking 4 (far future)
        $clientID = 4;
        $locationID = 2;
        $bookingDate = "2026-08-15";
        $startTime = "10:00:00";
        $endTime = "12:00:00";
        $duration = 2;
        $totalCost = 90.00;
        $status = "active";
        $statement->execute();

        // Wollongong booking
        $clientID = 1;
        $locationID = 2;
        $bookingDate = "2026-06-20";
        $startTime = "10:00:00";
        $endTime = "12:00:00";
        $duration = 2;
        $totalCost = 90.00;
        $status = "active";
        $statement->execute();

        echo "<p>- 5 future/current bookings added</p>";

        // ============================================================
        // SECTION 6: EDGE CASES - SINGLE HOUR BOOKINGS
        // ============================================================
        // Single hour booking - earliest time
        $clientID = 2;
        $locationID = 1;
        $bookingDate = "2026-07-05";
        $startTime = "10:00:00";
        $endTime = "11:00:00";
        $duration = 1;
        $totalCost = 50.00;
        $status = "active";
        $statement->execute();

        // Single hour booking - latest time
        $clientID = 3;
        $locationID = 2;
        $bookingDate = "2026-07-05";
        $startTime = "21:00:00";
        $endTime = "22:00:00";
        $duration = 1;
        $totalCost = 45.00;
        $status = "active";
        $statement->execute();

        echo "<p>- 2 single-hour bookings added (min duration test)</p>";

        // ============================================================
        // SECTION 7: DIFFERENT LOCATIONS TO TEST SEARCH
        // ============================================================
        // Booking for Sydney location
        $clientID = 1;
        $locationID = 1;
        $bookingDate = "2026-07-06";
        $startTime = "15:00:00";
        $endTime = "18:00:00";
        $duration = 3;
        $totalCost = 150.00;
        $status = "active";
        $statement->execute();

        // Booking for Wollongong location
        $clientID = 2;
        $locationID = 2;
        $bookingDate = "2026-07-06";
        $startTime = "15:00:00";
        $endTime = "18:00:00";
        $duration = 3;
        $totalCost = 135.00;
        $status = "active";
        $statement->execute();

        // Booking for Canberra location
        $clientID = 1;
        $locationID = 3;
        $bookingDate = "2026-03-06";
        $startTime = "15:00:00";
        $endTime = "17:00:00";
        $duration = 2;
        $totalCost = 110.00;
        $status = "cancelled";
        $statement->execute();

        $clientID = 1;
        $locationID = 3;
        $bookingDate = "2026-05-11";
        $startTime = "10:00:00";
        $endTime = "14:00:00";
        $duration = 4;
        $totalCost = 220.00;
        $status = "completed";
        $statement->execute();

        echo "<p>- 4 bookings across different locations added</p>";
        
        $statement->close();

    }
    catch (mysqli_sql_exception $e){
            die("Unable to insert into Bookings table" . $e->getCode(). ": " . $e->getMessage());
    }

    // End connection
    $conn->close();
?>
</body>
</html>
