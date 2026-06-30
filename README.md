# MyRecordingStudio - Recording Studio Booking System

An object-oriented PHP/MySQL web application for managing recording studio bookings and locations. Built with OOP principles, this system enables administrators to manage recording studios and clients to book sessions efficiently.

## 1. Project Overview

MyRecordingStudio is a complete booking management system designed for recording studios. The application provides role-based access control, real-time availability checking, and comprehensive booking management for both administrators and clients.

**Key Capabilities:**

- User authentication and authorization (Admin/Client roles)
- Recording location management with studio availability tracking
- Booking creation, modification, and cancellation
- Real-time availability checking with overlap detection
- User search and booking history tracking
- Secure session-based access control

## 2. Technology Stack

| Component          | Technology                 |
| ------------------ | -------------------------- |
| **Backend**        | PHP (Object-Oriented)      |
| **Database**       | MySQL with MySQLi          |
| **Frontend**       | HTML, CSS                  |
| **Authentication** | PHP Sessions + Bcrypt      |
| **Development**    | XAMPP (Apache, MySQL, PHP) |

## 3. Quick Start

### 3.1. Prerequisites

- XAMPP (Apache, MySQL, PHP)
- Web browser (Chrome, Firefox, Edge)

### 3.2. Installation Steps

1. **Extract Files**

   Place folder in `C:\xampp\htdocs\[ProjectName]\`

2. **Initialize Database**

   **Option 1: Import Database Export**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click **Import** tab
   - Choose `recordingdb.sql` file
   - Click **Import** button
   - Database will be created with all tables and mock data

   **Option 2: Run Setup Scripts**
   - Navigate to: `http://localhost/[ProjectName]/setup/`
   - Run in order:
     1. `step1_createDatabase.php` → Creates RecordingDB database
     2. `step2_createTable.php` → Creates 3 tables (Users, Locations, Bookings)
     3. `step3_insertMockData.php` → Inserts test data

3. **Access Application**
   ```
   http://localhost/[ProjectName]/pages/Login.php
   ```

### 3.2. Test Accounts

| Role   | Email           | Password       |
| ------ | --------------- | -------------- |
| Admin  | amy@mail.com    | securepassword |
| Client | taylor@mail.com | blankpage      |

## 4. Core Features

### 4.1. Authentication & Authorization

- User registration with email/phone validation
- Secure login with Bcrypt password hashing
- Role-based access control (Admin/Client)
- Session-based persistent login
- Logout with session cleanup

### 4.2. Administrator Functions

- Manage recording locations (Create, Read, Update, Delete)
- Manage user accounts
- View all bookings system-wide
- Track client booking history
- Monitor studio availability

### 4.3. Client Functions

- View available recording locations
- Search locations by name/criteria
- Create new bookings with date/time selection
- View personal booking history
- Modify/cancel existing bookings
- Real-time availability checking

## 5. Security Features

- **Prepared Statements**: All SQL queries use parameterized queries to prevent SQL injection
- **Password Security**: Bcrypt hashing with PASSWORD_DEFAULT algorithm
- **Session Management**: Secure PHP session handling with automatic validation
- **Access Control**: Role-based checks on every protected page
- **Input Validation**: Multi-layer validation (HTML5 → PHP → Database)
- **Database Constraints**: UNIQUE constraints on email/phone, ENUM validation for types/statuses

## 6. Database Schema

**USERS Table**

- userID (Primary Key)
- name
- email (UNIQUE)
- phone (UNIQUE)
- type (ENUM: 'admin', 'client')
- passwordHash

**LOCATIONS Table**

- locationID (Primary Key)
- locationName
- description
- numberOfStudios
- costPerHour

**BOOKINGS Table**

- bookingID (Primary Key)
- clientID
- locationID (Foreign Keys)
- bookingDate
- startTime
- duration
- endTime
- totalCost
- status (ENUM: 'active', 'completed', 'cancelled')

**Relationships:** one to many (Users → Bookings, Locations → Bookings)

## 7. Business Logic

| Rule                   | Details                                             |
| ---------------------- | --------------------------------------------------- |
| **Operating Hours**    | 10:00 AM - 10:00 PM                                 |
| **Booking Duration**   | 1-12 hours per session                              |
| **Modification Limit** | Cannot modify if booking time has passed            |
| **Availability**       | active_bookings < numberOfStudios = Available       |
| **Fully Booked**       | active_bookings ≥ numberOfStudios                   |
| **Cost Calculation**   | totalCost = costPerHour × duration                  |
| **Status Flow**        | active → completed (automatic) / cancelled (manual) |

## 8. Usage Guide

### 8.1. For Administrators

1. Login with admin credentials
2. Use admin dashboard to manage locations, users, and bookings
3. View system-wide statistics and booking history

### 8.2. For Clients

1. Register or login with client credentials
2. Browse available recording locations
3. Check real-time availability
4. Create bookings for desired dates/times
5. Manage existing bookings (view, modify, cancel)

## 9. Limitations

- Single-studio bookings per location per time slot
- Manual status updates
- No email notifications
- No payment processing integration
- Operating hours are fixed (not configurable)

This is an academic project created for MTS9307 coursework.
