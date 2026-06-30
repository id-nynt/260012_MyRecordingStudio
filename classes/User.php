<?php
class User {
    private $userID;
    private $email;
    private $name;
    private $phone;
    private $type;
    private $passwordHash;

    public function __construct($userID, $email, $name, $phone, $type, $passwordHash) {
        $this->userID = $userID;
        $this->email = $email;
        $this->name = $name;
        $this->phone = $phone;
        $this->type = $type;
        $this->passwordHash = $passwordHash;
    }

    // ==============================
    // Getters
    // ==============================
    public function getUserID() {
        return $this->userID;
    }
    public function getEmail() {
        return $this->email;
    }
    public function getName() {
        return $this->name;
    }
    public function getPhone() {
        return $this->phone;
    }
    public function getType() {
        return $this->type;
    }
    public function getPasswordHash() {
        return $this->passwordHash;
    }

    // ==============================
    // Setters
    // ==============================
    public function setEmail($email) {
        $this->email = $email;
    }
    public function setName($name) {
        $this->name = $name;
    }
    public function setPhone($phone) {
        $this->phone = $phone;
    }
    public function setType($type) {
        $this->type = $type;
    }
    public function setPasswordHash($passwordHash) {
        $this->passwordHash = $passwordHash;
    }

    // ==============================
    // GET ALL CLIENTS
    // ==============================
    public static function getAllClients($conn): array {
        $clients = [];
        try {
            $sql = "SELECT * FROM Users WHERE type = 'client'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $clients[] = new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            }
            $stmt->close();
            return $clients;
        } catch (Exception $e) {
            throw new Exception("Error retrieving all clients: " . $e->getMessage());
        }
    }

    // ==============================
    // GET CLIENT BY ID
    // ==============================
    public static function getClientByID(mysqli $conn, int $userID): ?User {
        try {
            # Use prepared statement to prevent SQL injection
            $sql = "SELECT * FROM Users WHERE userID = ? AND type = 'client'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $userID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            } else {
                $stmt->close();
                return null; // No client found with that ID
            }
        } catch (Exception $e) {
            throw new Exception("Error retrieving client by ID: " . $e->getMessage());
        }
    }
    
    // ==============================
    // GET USER BY EMAIL
    // ==============================
    public static function getUserByEmail($conn, $email): ?User {
        try {
            # Use prepared statement to prevent SQL injection
            $sql = "SELECT * FROM Users WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            } else {
                $stmt->close();
                return null; // No user found with that email
            }
        } catch (Exception $e) {
            $stmt->close();
            throw new Exception("Error retrieving user by email: " . $e->getMessage());
        }
    }

    // ==============================
    // GET USER BY PHONE
    // ==============================
    public static function getUserByPhone($conn, $phone): ?User {
        try {
            # Use prepared statement to prevent SQL injection
            $sql = "SELECT * FROM Users WHERE phone = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $phone);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            } else {
                $stmt->close();
                return null; // No user found with that phone number
            }
        } catch (Exception $e) {
            $stmt->close();
            throw new Exception("Error retrieving user by phone: " . $e->getMessage());
        }
    }

    // ==============================
    // GET CLIENTS CURRENTLY IN A BOOKING SESSION
    // ==============================
    public static function getClientsInCurrentSession($conn): array {
        $clients = [];
        try {
            $sql = "SELECT DISTINCT u.userID, u.email, u.name, u.phone, u.type, u.passwordHash
                    FROM Users u
                    JOIN Bookings b ON u.userID = b.clientID
                    WHERE u.type = 'client' AND b.bookingDate = CURDATE() AND CURTIME() >= b.startTime AND CURTIME() < b.endTime AND b.status = 'active'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $clients[] = new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            }
            $stmt->close();
            return $clients;
        } catch (Exception $e) {
            throw new Exception("Error retrieving current clients in booking session: " . $e->getMessage());
        }
    }

    // ==============================
    // GET CLIENTS HAVING FUTURE ACTIVE BOOKINGS
    // ==============================
    public static function getClientsWithFutureActiveBookings($conn): array {
        $clients = [];
        try {
            $sql = "SELECT DISTINCT u.userID, u.email, u.name, u.phone, u.type, u.passwordHash
                    FROM Users u
                    JOIN Bookings b ON u.userID = b.clientID
                    WHERE u.type = 'client' AND (b.bookingDate > CURDATE() OR (b.bookingDate = CURDATE() AND b.startTime > CURTIME())) AND b.status = 'active'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $clients[] = new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            }
            $stmt->close();
            return $clients;
        } catch (Exception $e) {
            throw new Exception("Error retrieving clients with future active bookings: " . $e->getMessage());
        }
    }

    // ==============================
    // GET CLIENTS BY SEARCH TERM
    // ==============================
    public static function searchClients($conn, $searchTerm): array {
        $clients = [];
        try {
            $sql = "SELECT userID, email, name, phone, type, passwordHash 
                    FROM Users 
                    WHERE type = 'client' AND 
                        (userID LIKE ? OR
                        name LIKE ? OR phone LIKE ? OR email LIKE ?)";
            $stmt = $conn->prepare($sql);
            $likeSearchTerm = '%' . $conn->real_escape_string($searchTerm) . '%';
            $stmt->bind_param("ssss", $likeSearchTerm, $likeSearchTerm, $likeSearchTerm, $likeSearchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $clients[] = new User($row['userID'], $row['email'], $row['name'], $row['phone'], $row['type'], $row['passwordHash']);
            }
            $stmt->close();
            return $clients;
        } catch (Exception $e) {
            throw new Exception("Error searching clients: " . $e->getMessage());
        }
    }

    // ==============================
    // CREATE NEW USER
    // ==============================
    public static function createUser($conn, $email, $name, $phone, $type, $passwordHash): User {
        try {
            # Use prepared statement to prevent SQL injection
            $sql = "INSERT INTO Users (email, name, phone, type, passwordHash) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $email, $name, $phone, $type, $passwordHash);
            $stmt->execute();
            $userID = $stmt->insert_id; // Get auto-generated userID
            $stmt->close();
            return new User($userID, $email, $name, $phone, $type, $passwordHash);
        } catch (Exception $e) {
            throw new Exception("Error creating new user: " . $e->getMessage());
        }
    }
}
?>