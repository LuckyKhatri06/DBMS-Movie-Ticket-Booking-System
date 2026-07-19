<?php
include 'db.php';

// Handle AJAX POST Request for new booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax_booking'])) {
    header('Content-Type: application/json');
    
    $customer_name = mysqli_real_escape_string($conn, $_POST['customerName']);
    $movie_name = mysqli_real_escape_string($conn, $_POST['movieName']);
    $theatre_name = mysqli_real_escape_string($conn, $_POST['theatreName']);
    $seat_number = mysqli_real_escape_string($conn, $_POST['seatNumber']);
    $booking_date = mysqli_real_escape_string($conn, $_POST['bookingDate']);
    $show_time = mysqli_real_escape_string($conn, $_POST['showTime']);

    if (empty($seat_number)) {
        echo json_encode(["status" => "error", "message" => "Please select a seat from the visual map."]);
        exit;
    }

    // Check for duplicate
    $check_sql = "SELECT * FROM bookings WHERE movie_name='$movie_name' AND theatre_name='$theatre_name' AND seat_number='$seat_number' AND booking_date='$booking_date' AND show_time='$show_time'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode(["status" => "error", "message" => "This seat is already booked for the selected show. Please choose another seat."]);
        exit;
    } 

    // Generate Auto Booking ID
    // Find the latest booking ID and extract the numeric part
    $id_sql = "SELECT booking_id FROM bookings ORDER BY CAST(SUBSTRING(booking_id, 4) AS UNSIGNED) DESC LIMIT 1";
    $id_result = mysqli_query($conn, $id_sql);
    
    $new_id_number = 1;
    if (mysqli_num_rows($id_result) > 0) {
        $row = mysqli_fetch_assoc($id_result);
        $last_id = $row['booking_id']; // e.g., BK-009
        $numeric_part = (int)substr($last_id, 3);
        $new_id_number = $numeric_part + 1;
    }
    
    $booking_id = 'BK-' . str_pad($new_id_number, 3, '0', STR_PAD_LEFT);

    // Insert
    $sql = "INSERT INTO bookings (booking_id, customer_name, movie_name, theatre_name, seat_number, booking_date, show_time) 
            VALUES ('$booking_id', '$customer_name', '$movie_name', '$theatre_name', '$seat_number', '$booking_date', '$show_time')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "status" => "success", 
            "data" => [
                "booking_id" => $booking_id,
                "customer" => $customer_name,
                "movie" => $movie_name,
                "theatre" => $theatre_name,
                "seat" => $seat_number,
                "date" => $booking_date,
                "time" => $show_time
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database Error: " . mysqli_error($conn)]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking - Movie Ticket Booking</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>

    <!-- Loading Overlay -->
    <div id="loading-overlay">
        <div class="spinner"></div>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-film"></i>
                <span>CineAdmin</span>
            </div>
        </div>
        <ul class="nav-links">
            <li>
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="add-booking.php" class="nav-link active">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Booking</span>
                </a>
            </li>
            <li>
                <a href="view-bookings.php" class="nav-link">
                    <i class="fas fa-list"></i>
                    <span>View Bookings</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content page-transition">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <button class="toggle-btn" id="toggle-btn">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-profile">
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($admin_name); ?></span>
                    <span class="user-role">Administrator</span>
                </div>
                <div class="user-avatar">
                    <?php if(!empty($admin_avatar)): ?>
                        <img src="assets/<?php echo htmlspecialchars($admin_avatar); ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                    <?php else: ?>
                        <i class="fas fa-user-shield"></i>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="content-wrapper">
            <h1 class="page-title">Add New Booking</h1>

            <div class="form-container" style="max-width: 900px;">
                <form id="ajax-booking-form" novalidate>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <!-- Left Column: Details -->
                        <div>
                            <div class="form-group">
                                <label class="form-label" for="customerName">Customer Name</label>
                                <input type="text" id="customerName" name="customerName" class="form-control" placeholder="Enter customer name" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="movieName">Movie Name</label>
                                <select id="movieName" name="movieName" class="form-control trigger-seat-fetch" required>
                                    <option value="">Select a movie</option>
                                    <option value="Dune: Part Two">Dune: Part Two</option>
                                    <option value="Oppenheimer">Oppenheimer</option>
                                    <option value="Spider-Man: Across the Spider-Verse">Spider-Man: Across the Spider-Verse</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="theatreName">Theatre Name</label>
                                <select id="theatreName" name="theatreName" class="form-control trigger-seat-fetch" required>
                                    <option value="">Select a theatre</option>
                                    <option value="IMAX Screen 1">IMAX Screen 1</option>
                                    <option value="Standard Screen 2">Standard Screen 2</option>
                                    <option value="VIP Lounge">VIP Lounge</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="bookingDate">Booking Date</label>
                                <input type="date" id="bookingDate" name="bookingDate" class="form-control trigger-seat-fetch" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="showTime">Show Time</label>
                                <select id="showTime" name="showTime" class="form-control trigger-seat-fetch" required>
                                    <option value="">Select show time</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="1:00 PM">1:00 PM</option>
                                    <option value="4:00 PM">4:00 PM</option>
                                    <option value="7:00 PM">7:00 PM</option>
                                </select>
                            </div>
                        </div>

                        <!-- Right Column: Seat Picker -->
                        <div>
                            <div class="form-group" style="height: 100%;">
                                <label class="form-label">Select Seat</label>
                                <input type="hidden" id="seatNumber" name="seatNumber" required>
                                
                                <div class="seat-map-container" id="seatMapContainer" style="opacity: 0.5; pointer-events: none;">
                                    <div class="screen-visual">SCREEN</div>
                                    
                                    <!-- Seats will be generated here by JS -->
                                    <div id="seatGrid"></div>
                                    
                                    <div class="seat-legend">
                                        <div class="legend-item"><div class="legend-color legend-available"></div> Available</div>
                                        <div class="legend-item"><div class="legend-color legend-booked"></div> Booked</div>
                                        <div class="legend-item"><div class="legend-color legend-selected"></div> Selected</div>
                                    </div>
                                </div>
                                <div id="seat-instruction" style="text-align: center; color: var(--text-muted); font-size: 0.85rem; margin-top: -10px;">
                                    Please select Movie, Theatre, Date, and Time to unlock seats.
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-lock"></i> Submit Booking
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Success Modal -->
    <div class="modal-overlay" id="success-modal">
        <div class="modal success-modal">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2 style="color: #22c55e; margin-bottom: 10px;">Booking Successful!</h2>
            <p style="color: var(--text-muted); margin-bottom: 20px;">Your ticket has been officially reserved.</p>
            
            <div class="success-details">
                <div class="detail-row">
                    <span class="detail-label">Booking ID</span>
                    <span class="detail-value" id="succ-id"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Customer</span>
                    <span class="detail-value" id="succ-name"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Movie</span>
                    <span class="detail-value" id="succ-movie"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Theatre</span>
                    <span class="detail-value" id="succ-theatre"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date & Time</span>
                    <span class="detail-value"><span id="succ-date"></span> at <span id="succ-time"></span></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Seat</span>
                    <span class="detail-value" style="color: var(--accent-purple);" id="succ-seat"></span>
                </div>
            </div>

            <button class="btn btn-primary" id="close-success-btn" style="width: 100%; justify-content: center;">
                Continue
            </button>
        </div>
    </div>

    <?php include 'profile-modal.php'; ?>

    <!-- Custom JS -->
    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('ajax-booking-form');
            const triggers = document.querySelectorAll('.trigger-seat-fetch');
            const seatMapContainer = document.getElementById('seatMapContainer');
            const seatGrid = document.getElementById('seatGrid');
            const seatInput = document.getElementById('seatNumber');
            const seatInstruction = document.getElementById('seat-instruction');
            
            // Build the static seat grid
            const rows = ['A', 'B', 'C', 'D'];
            const cols = 8;
            let gridHTML = '';
            
            rows.forEach(row => {
                gridHTML += `<div class="seat-row">
                                <div class="seat-row-label">${row}</div>
                                <div class="seat-group">`;
                for(let i=1; i<=cols; i++) {
                    gridHTML += `<button type="button" class="seat-btn" data-seat="${row}${i}">${row}${i}</button>`;
                    if(i === 4) {
                        gridHTML += `</div><div class="seat-gap"></div><div class="seat-group">`;
                    }
                }
                gridHTML += `</div></div>`;
            });
            seatGrid.innerHTML = gridHTML;

            // Fetch seats when dependencies change
            function fetchSeats() {
                const movie = document.getElementById('movieName').value;
                const theatre = document.getElementById('theatreName').value;
                const date = document.getElementById('bookingDate').value;
                const time = document.getElementById('showTime').value;

                if (movie && theatre && date && time) {
                    // Unlock map
                    seatMapContainer.style.opacity = '1';
                    seatMapContainer.style.pointerEvents = 'auto';
                    seatInstruction.textContent = "Click an available green seat to select it.";
                    
                    // Reset selected
                    seatInput.value = '';
                    document.querySelectorAll('.seat-btn').forEach(btn => {
                        btn.classList.remove('selected', 'booked');
                        btn.disabled = false;
                    });

                    // Fetch booked seats
                    fetch(`api-get-seats.php?movieName=${encodeURIComponent(movie)}&theatreName=${encodeURIComponent(theatre)}&bookingDate=${encodeURIComponent(date)}&showTime=${encodeURIComponent(time)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                const bookedSeats = data.data;
                                document.querySelectorAll('.seat-btn').forEach(btn => {
                                    if (bookedSeats.includes(btn.dataset.seat)) {
                                        btn.classList.add('booked');
                                        btn.disabled = true;
                                    }
                                });
                            }
                        });
                } else {
                    seatMapContainer.style.opacity = '0.5';
                    seatMapContainer.style.pointerEvents = 'none';
                    seatInstruction.textContent = "Please select Movie, Theatre, Date, and Time to unlock seats.";
                }
            }

            triggers.forEach(el => el.addEventListener('change', fetchSeats));

            // Seat Click Handler
            seatGrid.addEventListener('click', (e) => {
                if (e.target.classList.contains('seat-btn') && !e.target.disabled) {
                    document.querySelectorAll('.seat-btn').forEach(btn => btn.classList.remove('selected'));
                    e.target.classList.add('selected');
                    seatInput.value = e.target.dataset.seat;
                }
            });

            // Form Submit via AJAX
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                
                if(!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                
                if(!seatInput.value) {
                    if(typeof showToast === 'function') showToast("Please select a seat from the visual map.", "error");
                    return;
                }

                const formData = new FormData(form);
                formData.append('ajax_booking', '1');

                fetch('add-booking.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Populate and show success modal
                        document.getElementById('succ-id').textContent = data.data.booking_id;
                        document.getElementById('succ-name').textContent = data.data.customer;
                        document.getElementById('succ-movie').textContent = data.data.movie;
                        document.getElementById('succ-theatre').textContent = data.data.theatre;
                        document.getElementById('succ-date').textContent = data.data.date;
                        document.getElementById('succ-time').textContent = data.data.time;
                        document.getElementById('succ-seat').textContent = data.data.seat;
                        
                        document.getElementById('success-modal').classList.add('active');
                        form.reset();
                        fetchSeats(); // reset map
                    } else {
                        if(typeof showToast === 'function') showToast(data.message, "error");
                    }
                })
                .catch(err => {
                    if(typeof showToast === 'function') showToast("A network error occurred.", "error");
                });
            });

            // Close success modal
            document.getElementById('close-success-btn').addEventListener('click', () => {
                document.getElementById('success-modal').classList.remove('active');
            });
        });
    </script>
</body>
</html>
