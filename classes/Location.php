<?php
class Location {
    private $locationID;
    private $locationName;
    private $description;
    private $numberOfStudios;
    private $costPerHour;

    public function __construct($locationID, $locationName, $description, $numberOfStudios, $costPerHour) {
        $this->locationID = $locationID;
        $this->locationName = $locationName;
        $this->description = $description;
        $this->numberOfStudios = $numberOfStudios;
        $this->costPerHour = $costPerHour;
    }

    // ==============================
    // Getters
    // ==============================
    public function getLocationID() {
        return $this->locationID;
    }
    public function getLocationName() {
        return $this->locationName;
    }
    public function getDescription() {
        return $this->description;
    }
    public function getNumberOfStudios() {
        return $this->numberOfStudios;
    }
    public function getCostPerHour() {
        return $this->costPerHour;
    }

    // ==============================
    // Setters
    // ==============================
    public function setLocationName($locationName) {
        $this->locationName = $locationName;
    }
    public function setDescription($description) {
        $this->description = $description;
    }
    public function setNumberOfStudios($numberOfStudios) {
        $this->numberOfStudios = $numberOfStudios;
    }
    public function setCostPerHour($costPerHour) {
        $this->costPerHour = $costPerHour;
    }

    // ==============================
    // GET ALL LOCATIONS
    // ==============================
    public static function getAllLocations(mysqli $conn): array {
        $locations = [];
        try {
            $sql = "SELECT * FROM Locations";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $locations[] = new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            }
            $stmt->close();
        } catch (Exception $e) {
            echo "<p>Error retrieving locations: " . $e->getMessage() . "</p>";
        }
        return $locations;
    }
    // ==============================
    // GET LOCATION BY ID
    // ==============================
    public static function getLocationByID(mysqli $conn, int $locationID): ?Location {
        try {
            $sql = "SELECT * FROM Locations WHERE locationID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $locationID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            } else {
                $stmt->close();
                return null; // No location found with that ID
             }
        } catch (Exception $e) {
            throw new Exception("Error retrieving location by ID: " . $e->getMessage());
        }
    }

    // ==============================
    // GET LOCATION BY NAME
    // ==============================
    public static function getLocationByName(mysqli $conn, string $locationName): ?Location {
        try {
            $sql = "SELECT * FROM Locations WHERE locationName = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $locationName);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            } else {
                $stmt->close();
                return null; // No location found with that name
            }
        } catch (Exception $e) {
            throw new Exception("Error retrieving location by name: " . $e->getMessage());
        }
    }

    // ==============================
    // GET AVAILABLE LOCATIONS AT A SPECIFIC PERIOD
    // ==============================
    public static function getAvailableLocations(mysqli $conn, string $checkDate, string $checkStartTime, string $checkEndTime): array {
        $locations = [];
        try {
            // Check for overlap: existing booking's startTime < new booking's endTime AND existing booking's endTime > new booking's startTime
            $sql = "SELECT l.*, 
                    (SELECT COUNT(*) FROM Bookings 
                    WHERE locationID = l.locationID 
                    AND bookingDate = ? 
                    AND startTime < ? 
                    AND endTime > ? 
                    AND status = 'active') as bookedCount
                    FROM Locations l
                    HAVING bookedCount < l.numberOfStudios
                    ORDER BY bookedCount ASC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $checkDate, $checkEndTime, $checkStartTime);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $locations[] = new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            }
            $stmt->close();
            return $locations;
        } catch (Exception $e) {
            throw new Exception("Error retrieving available locations: " . $e->getMessage());
        }
        return $locations;
    }

    // ==============================
    // GET FULLY BOOKED LOCATIONS AT A SPECIFIC PERIOD
    // ==============================
    public static function getFullyBookedLocations(mysqli $conn, string $checkDate, string $checkStartTime, string $checkEndTime): array {
        $locations = [];
        try {
            $sql = "SELECT l.*, 
                    (SELECT COUNT(*) FROM Bookings 
                    WHERE locationID = l.locationID 
                    AND bookingDate = ? 
                    AND startTime < ? 
                    AND endTime > ? 
                    AND status = 'active') as bookedCount
                    FROM Locations l
                    HAVING bookedCount >= l.numberOfStudios
                    ORDER BY bookedCount DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $checkDate, $checkEndTime, $checkStartTime);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $locations[] = new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            }
            $stmt->close();
            return $locations;
        } catch (Exception $e) {
            throw new Exception("Error retrieving fully booked locations: " . $e->getMessage());
        }
        return $locations;
    }

    // ==============================
    // GET LOCATIONS BY SEARCH TERM
    // ==============================
    public static function searchLocations(mysqli $conn, string $searchTerm): array {
        $locations = [];
        try {
            // Add wildcards for LIKE search
            $searchTerm = "%" . stripslashes($searchTerm) . "%";
            $sql = "SELECT * FROM Locations
                    WHERE locationName LIKE ? 
                        OR description LIKE ? 
                        OR CAST(locationID AS CHAR) LIKE ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $locations[] = new Location(
                    $row['locationID'],
                    $row['locationName'],
                    $row['description'],
                    $row['numberOfStudios'],
                    $row['costPerHour']
                );
            }
            $stmt->close();
            return $locations;
        } catch (Exception $e) {
            throw new Exception("Error searching locations: " . $e->getMessage());
        }
    }

    // ==============================
    // CREATE LOCATION
    // ==============================
    public static function createLocation(mysqli $conn, string $locationName, string $description, int $numberOfStudios, float $costPerHour): ?Location {
        try {
            $sql = "INSERT INTO Locations (locationName, description, numberOfStudios, costPerHour) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssid", $locationName, $description, $numberOfStudios, $costPerHour);
            $stmt->execute();
            $newLocationID = $stmt->insert_id;
            $stmt->close();
            return new Location($newLocationID, $locationName, $description, $numberOfStudios, $costPerHour);
        } catch (Exception $e) {
            throw new Exception("Error creating location: " . $e->getMessage());
        }
    }

    // ==============================
    // UPDATE LOCATION
    // ==============================
    public function updateLocation(mysqli $conn): bool {
        try {
            $sql = "UPDATE Locations SET locationName = ?, description = ?, numberOfStudios = ?, costPerHour = ? WHERE locationID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssidi", $this->locationName, $this->description, $this->numberOfStudios, $this->costPerHour, $this->locationID);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (Exception $e) {
            throw new Exception("Error updating location: " . $e->getMessage());
        }
    }
    
    // ==============================
    // CHECK IF SPECIFIC LOCATION IS AVAILABLE FOR PERIOD
    // ==============================
    // Used for new booking creation - checks if location has vacancies
    public static function isLocationAvailableForPeriod(mysqli $conn, int $locationID, string $checkDate, string $checkStartTime, string $checkEndTime): bool {
        try {
            // First get the location to check numberOfStudios
            $location = self::getLocationByID($conn, $locationID);
            if (!$location) {
                throw new Exception("Location not found");
            }

            // Count active bookings for this location at this time
            $sql = "SELECT COUNT(*) as bookedCount FROM Bookings 
                    WHERE locationID = ? 
                    AND bookingDate = ? 
                    AND startTime < ? 
                    AND endTime > ? 
                    AND status = 'active'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isss", $locationID, $checkDate, $checkEndTime, $checkStartTime);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            $bookedCount = $row['bookedCount'];
            // Location is available if booked studios < total studios
            return $bookedCount < $location->getNumberOfStudios();
        } catch (Exception $e) {
            throw new Exception("Error checking location availability: " . $e->getMessage());
        }
    }
    
    // ==============================
    // CHECK IF SPECIFIC LOCATION IS AVAILABLE FOR PERIOD (EXCLUDING CURRENT BOOKING)
    // ==============================
    public static function isLocationAvailableForPeriodExcludingBooking(mysqli $conn, int $locationID, string $checkDate, string $checkStartTime, string $checkEndTime, int $excludeBookingID): bool {
        try {
            // First get the location to check numberOfStudios
            $location = self::getLocationByID($conn, $locationID);
            if (!$location) {
                throw new Exception("Location not found");
            }

            // Count active bookings for this location at this time, excluding current booking
            $sql = "SELECT COUNT(*) as bookedCount FROM Bookings 
                    WHERE locationID = ? 
                    AND bookingDate = ? 
                    AND startTime < ? 
                    AND endTime > ? 
                    AND status = 'active'
                    AND bookingID != ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isssi", $locationID, $checkDate, $checkEndTime, $checkStartTime, $excludeBookingID);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            $bookedCount = $row['bookedCount'];
            // Location is available if booked studios < total studios
            return $bookedCount < $location->getNumberOfStudios();
        } catch (Exception $e) {
            throw new Exception("Error checking location availability: " . $e->getMessage());
        }
    }

}
?>