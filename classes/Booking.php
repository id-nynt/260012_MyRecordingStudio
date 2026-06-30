<?php
class Booking {
    private $bookingID;
    private $clientID;
    private $locationID;
    private $bookingDate;
    private $startTime;
    private $duration;
    private $endTime;
    private $totalCost;
    private $status;

    public function __construct($bookingID, $clientID, $locationID, $bookingDate, $startTime, $duration, $endTime, $totalCost, $status) {
        $this->bookingID = $bookingID;
        $this->clientID = $clientID;
        $this->locationID = $locationID;
        $this->bookingDate = $bookingDate;
        $this->startTime = $startTime;
        $this->duration = $duration;
        $this->endTime = $endTime;
        $this->totalCost = $totalCost;
        $this->status = $status;
    }

    // Getters
    public function getBookingID() {
        return $this->bookingID;
    }
    public function getClientID() {
        return $this->clientID;
    }
    public function getLocationID() {
        return $this->locationID;
    }
    public function getBookingDate() {
        return $this->bookingDate;
    }
    public function getStartTime() {
        return $this->startTime;
    }
    public function getDuration() {
        return $this->duration;
    }
    public function getEndTime() {
        return $this->endTime;
    }
    public function getTotalCost() {
        return $this->totalCost;
    }
    public function getStatus() {
        return $this->status;
    }

    public function canBeModifiedOrCancelled(): bool {
        $bookingStartDateTime = strtotime($this->bookingDate . ' ' . $this->startTime);
        return $this->status == 'active' && $bookingStartDateTime !== false && $bookingStartDateTime > time();
    }

    // Setters
    public function setClientID($clientID) {
        $this->clientID = $clientID;
    }
    public function setLocationID($locationID) {
        $this->locationID = $locationID;
    }
    public function setBookingDate($bookingDate) {
        $this->bookingDate = $bookingDate;
    }
    public function setStartTime($startTime) {
        $this->startTime = $startTime;
    }
    public function setDuration($duration) {
        $this->duration = $duration;
    }
    public function setEndTime($endTime) {
        $this->endTime = $endTime;
    }
    public function setTotalCost($totalCost) {
        $this->totalCost = $totalCost;
    }
    public function setStatus($status) {
        $this->status = $status;
    }

    // ==============================
    // GET BOOKING BY ID
    // ==============================
    public static function getBookingByID(mysqli $conn, int $bookingID): ?Booking {
        try {
            $sql = "SELECT * FROM Bookings WHERE bookingID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $bookingID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return new Booking($row['bookingID'], $row['clientID'], $row['locationID'], $row['bookingDate'], $row['startTime'], $row['duration'], $row['endTime'], $row['totalCost'], $row['status']);
            } else {
                return null;
            }
        } catch (Exception $e) {
            throw new Exception("Error retrieving booking by ID: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ALL BOOKINGS (JOIN WITH CLIENT AND LOCATION DETAILS)
    // ==============================
    public static function getAllBookings(mysqli $conn): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'], $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving all bookings: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ALL COMPLETED BOOKINGS
    // ==============================
    public static function getCompletedBookings(mysqli $conn): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE b.status = 'completed'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving completed bookings: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ALL CURRENT OR FUTURE BOOKINGS
    // ==============================
    public static function getCurrentOrFutureBookings(mysqli $conn): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE (b.bookingDate > CURDATE() 
                    OR (b.bookingDate = CURDATE() AND b.startTime > CURTIME()))";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving current or future bookings: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ALL CANCELLED BOOKINGS
    // ==============================
    public static function getCancelledBookings(mysqli $conn): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE b.status = 'cancelled'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving cancelled bookings: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ACTIVE BOOKINGS BY LOCATION ID
    // ==============================
    public static function getActiveBookingsByLocationID(mysqli $conn, int $locationID): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM Bookings WHERE locationID = ? AND status = 'active'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $locationID);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                                $row['bookingDate'], $row['startTime'], $row['duration'],
                                $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving active bookings by location: " . $e->getMessage());
        }
    }

    // ==============================
    // GET ALL BOOKINGS BY CLIENT ID
    // ==============================
    public static function getBookingsByClientID(mysqli $conn, int $clientID): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE b.clientID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $clientID);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving bookings by client ID: " . $e->getMessage());
        }
    }

    // ==============================
    // GET COMPLETED BOOKINGS BY CLIENT ID
    // ==============================
    public static function getCompletedBookingsByClientID(mysqli $conn, int $clientID): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE b.status = 'completed' AND b.clientID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $clientID);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving completed bookings by client ID: " . $e->getMessage());
        }
    }

    // ==============================
    // GET CURRENT OR FUTURE BOOKINGS BY CLIENT ID
    // ==============================
    public static function getCurrentOrFutureBookingsByClientID(mysqli $conn, int $clientID): array {
        $bookings = [];
        try {
            $sql = "SELECT * FROM bookings b
                    JOIN users c ON b.clientID = c.userID
                    JOIN locations l ON b.locationID = l.locationID
                    WHERE (b.bookingDate > CURDATE() 
                    OR (b.bookingDate = CURDATE() AND b.startTime > CURTIME())) AND b.clientID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $clientID);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            while ($row = $result->fetch_assoc()) {
                $booking = new Booking($row['bookingID'], $row['clientID'], $row['locationID'],
                            $row['bookingDate'], $row['startTime'], $row['duration'],
                            $row['endTime'], $row['totalCost'], $row['status']);
                $bookings[] = $booking;
            }
            return $bookings;
        } catch (Exception $e) {
            throw new Exception("Error retrieving current or future bookings by client ID: " . $e->getMessage());
        }
    }

    // ==============================
    // CREATE NEW BOOKING
    // ==============================
    public static function createBooking(mysqli $conn, int $clientID, int $locationID, string $bookingDate, string $startTime, int $duration, string $endTime, string $status, float $totalCost): ?Booking {
        try {
            $sql = "INSERT INTO Bookings (clientID, locationID, bookingDate, startTime, duration, endTime, totalCost, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissisds", $clientID, $locationID, $bookingDate, $startTime, $duration, $endTime, $totalCost, $status);
            $stmt->execute();
            $insert_id = $stmt->insert_id;
            $stmt->close();
            return new Booking($insert_id, $clientID, $locationID, $bookingDate, $startTime, $duration, $endTime, $totalCost, $status);

        } catch (Exception $e) {
            throw new Exception("Error creating booking: " . $e->getMessage());
        }
    }

    // ==============================
    // UPDATE BOOKING
    // ==============================
    public function updateBooking(mysqli $conn): bool {
        try {
            $sql = "UPDATE Bookings SET clientID = ?, locationID = ?, bookingDate = ?, startTime = ?, duration = ?, endTime = ?, totalCost = ?
                    WHERE bookingID = ?
                    AND status = 'active'
                    AND (bookingDate > CURDATE() OR (bookingDate = CURDATE() AND startTime > CURTIME()))";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissisdi", $this->clientID, $this->locationID, $this->bookingDate, $this->startTime, $this->duration, $this->endTime, $this->totalCost, $this->bookingID);
            $stmt->execute();
            $result = $stmt->affected_rows > 0;
            $stmt->close();
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error updating booking: " . $e->getMessage());
        }
    }

    // ==============================
    // UPDATE ACTIVE BOOKING TO CANCELLED BY BOOKING ID
    // ==============================
    public function cancelBooking(mysqli $conn): bool {
        try {
            $sql = "UPDATE Bookings SET status = 'cancelled'
                    WHERE bookingID = ?
                    AND status = 'active'
                    AND (bookingDate > CURDATE() OR (bookingDate = CURDATE() AND startTime > CURTIME()))";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $this->bookingID);
            $stmt->execute();
            $result = $stmt->affected_rows > 0;
            if ($result) {
                $this->status = 'cancelled'; // Update the status in the object as well
            }
            $stmt->close();
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error cancelling booking: " . $e->getMessage());
        }
    }

    // ==============================
    // DELETE BOOKING BY ID
    // ==============================
    public static function deleteBookingByID(mysqli $conn, int $bookingID): bool {
        try {
            $sql = "DELETE FROM Bookings WHERE bookingID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $bookingID);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error deleting booking: " . $e->getMessage());
        }
    }

}
?>
