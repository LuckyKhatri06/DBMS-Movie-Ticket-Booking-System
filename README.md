# CineAdmin - Movie Ticket Booking System

A modern, professional, and fully responsive Admin Panel for a Movie Ticket Booking System. Built with a lightweight PHP and MySQL stack, this project focuses on exceptional UI/UX, dynamic database interactions, and clean code architecture without relying on heavy frameworks.

## 🚀 Features

- **Dynamic Dashboard:** Real-time digital clock, animated statistics cards (Total Bookings, Movies, Theatres, Available Seats), and a visual Seat Occupancy progress bar.
- **Intelligent Insights:** Automatically calculates and displays the Most Booked Movie, Most Popular Theatre, and Most Booked Seat using advanced SQL `GROUP BY` algorithms.
- **Visual Seat Picker:** An interactive seat selection map (Green = Available, Red = Booked, Blue = Selected) built with JavaScript and an AJAX PHP API to prevent double-booking.
- **Full CRUD Operations:** Seamlessly Add, View, Edit, and Delete movie bookings.
- **AJAX & Toast Notifications:** Form submissions are handled asynchronously via `fetch()` API, providing instant feedback through custom-built toast notifications and success modals without page reloads.
- **Profile Customization:** A sleek profile settings modal allows administrators to change their display name and upload a profile picture (with live `FileReader` preview) that persists via the database.
- **Premium Aesthetics:** A cohesive dark-mode theme featuring glassmorphism elements, CSS transitions, hover micro-animations, and modern typography.

## 📸 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Add Booking
![Add Booking](screenshots/add-booking.png)

### View Bookings
![View Bookings](screenshots/view-bookings.png)

### Seat Selection
![Seat Selection](screenshots/seat-selection.png)

### Profile Settings
![Profile Settings](screenshots/profile-settings.png)

## 🛠️ Technology Stack

- **Frontend:** HTML5, CSS3 (Vanilla, Custom Properties), JavaScript (Vanilla ES6), FontAwesome Icons.
- **Backend:** PHP 8+ (Vanilla).
- **Database:** MySQL.
- **Environment:** XAMPP / LAMP stack compatible.

## 📂 Project Structure

```text
movie_admin/
├── assets/                  # Images, dynamically uploaded avatars, and AI-generated movie posters
├── db.php                   # Core database connection script (included globally)
├── dashboard.php            # Main landing page with live statistics and insights
├── add-booking.php          # Interface for creating new bookings with the visual seat picker
├── view-bookings.php        # Searchable data table for viewing, editing, and deleting bookings
├── profile-modal.php        # Reusable HTML component for the profile settings modal
├── api-get-seats.php        # JSON API endpoint returning booked seats for the visual picker
├── api-update-profile.php   # JSON API endpoint handling avatar file uploads and profile updates
├── styles.css               # Global stylesheet with custom CSS variables and responsive design
├── script.js                # Global JavaScript handling AJAX, animations, and modals
└── README.md                # Project documentation
```

## ⚙️ Installation & Setup

1. **Prerequisites:** 
   - Install [XAMPP](https://www.apachefriends.org/index.html) (or any local server environment like WAMP/MAMP).
   
2. **Clone / Move Project:**
   - Place the `movie_admin` folder inside your server's root directory (`C:\xampp\htdocs\` for XAMPP).

3. **Database Setup:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Create a new database named `movie_booking_system`.
   - The application is designed to automatically create the required `bookings` and `admin_profile` tables upon initialization or when executing SQL queries. *(If a `.sql` dump file was provided, import it here).*

4. **Run the Application:**
   - Start the **Apache** and **MySQL** modules in your XAMPP Control Panel.
   - Open your web browser and navigate to:
     ```text
     http://localhost/movie_admin/dashboard.php
     ```

## 🎨 UI/UX Highlights

- **Cache-Busting:** Implemented `?v=timestamp` on external CSS and JS files to ensure the browser always loads the latest code during local development.
- **Database Normalization:** Theatre capacities are dynamically calculated based on actual active sessions to prevent negative available seat bugs.
- **Responsive Design:** The sidebar collapses automatically on smaller screens, and CSS Grid ensures the movie posters and dashboard cards look great on mobile, tablet, and desktop.

---
*Designed and built for a professional portfolio presentation.*
