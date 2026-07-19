<?php 
include 'db.php'; 

$message = "";
$messageType = "";

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql_delete = "DELETE FROM bookings WHERE booking_id = '$delete_id'";
    if (mysqli_query($conn, $sql_delete)) {
        $message = "Booking deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Error deleting booking: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// Handle Update Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_booking'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $customer_name = mysqli_real_escape_string($conn, $_POST['customerName']);
    $movie_name = mysqli_real_escape_string($conn, $_POST['movieName']);
    $theatre_name = mysqli_real_escape_string($conn, $_POST['theatreName']);
    $seat_number = mysqli_real_escape_string($conn, $_POST['seatNumber']);
    $booking_date = mysqli_real_escape_string($conn, $_POST['bookingDate']);
    $show_time = mysqli_real_escape_string($conn, $_POST['showTime']);

    if (empty($seat_number)) {
        $message = "Please select a seat from the visual map.";
        $messageType = "error";
    } else {
        // Check for duplicates before updating (ignoring current booking ID)
        $check_sql = "SELECT * FROM bookings WHERE movie_name='$movie_name' AND theatre_name='$theatre_name' AND seat_number='$seat_number' AND booking_date='$booking_date' AND show_time='$show_time' AND booking_id != '$booking_id'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $message = "This seat is already booked for the selected show. Please choose another seat.";
            $messageType = "error";
        } else {
            $sql_update = "UPDATE bookings SET 
                           customer_name = '$customer_name', 
                           movie_name = '$movie_name', 
                           theatre_name = '$theatre_name', 
                           seat_number = '$seat_number', 
                           booking_date = '$booking_date',
                           show_time = '$show_time'
                           WHERE booking_id = '$booking_id'";

            if (mysqli_query($conn, $sql_update)) {
                $message = "Booking updated successfully!";
                $messageType = "success";
            } else {
                $message = "Error updating booking: " . mysqli_error($conn);
                $messageType = "error";
            }
        }
    }
}

// Handle Search
$searchQuery = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $searchQuery = " WHERE booking_id LIKE '%$search%' 
                     OR customer_name LIKE '%$search%' 
                     OR movie_name LIKE '%$search%' 
                     OR theatre_name LIKE '%$search%'
                     OR show_time LIKE '%$search%'
                     OR seat_number LIKE '%$search%'
                     OR booking_date LIKE '%$search%' ";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings - Movie Ticket Booking</title>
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
                <a href="add-booking.php" class="nav-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Booking</span>
                </a>
            </li>
            <li>
                <a href="view-bookings.php" class="nav-link active">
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
            <h1 class="page-title">All Bookings</h1>

            <form action="view-bookings.php" method="GET" class="search-bar">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" id="search-table-input" class="form-control" placeholder="Search by ID, Name, Movie, Time..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </form>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Movie Name</th>
                            <th>Theatre</th>
                            <th>Show Time</th>
                            <th>Seat</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ordering numerically by extracting the number from BK-XXX format
                        $sql = "SELECT * FROM bookings $searchQuery ORDER BY CAST(SUBSTRING(booking_id, 4) AS UNSIGNED) DESC";
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td class='row-id'>" . htmlspecialchars($row['booking_id']) . "</td>";
                                echo "<td class='row-customer'>" . htmlspecialchars($row['customer_name']) . "</td>";
                                echo "<td class='row-movie'>" . htmlspecialchars($row['movie_name']) . "</td>";
                                echo "<td class='row-theatre'>" . htmlspecialchars($row['theatre_name']) . "</td>";
                                echo "<td class='row-time'>" . htmlspecialchars($row['show_time']) . "</td>";
                                echo "<td class='row-seat'>" . htmlspecialchars($row['seat_number']) . "</td>";
                                echo "<td class='row-date'>" . htmlspecialchars($row['booking_date']) . "</td>";
                                echo "<td>
                                    <div class='action-btns'>
                                        <button class='btn-icon btn-edit edit-btn' title='Edit' data-id='" . $row['booking_id'] . "'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <a href='#' class='btn-icon btn-delete delete-link' title='Delete' data-id='" . $row['booking_id'] . "'>
                                            <i class='fas fa-trash'></i>
                                        </a>
                                    </div>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align:center;'>No bookings found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="delete-modal">
        <div class="modal">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2>Delete Booking?</h2>
            <p>Are you sure you want to delete this booking? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="cancel-delete">Cancel</button>
                <a href="#" class="btn btn-danger" id="confirm-delete" style="text-decoration:none;">Delete</a>
            </div>
        </div>
    </div>

    <!-- Edit Booking Modal -->
    <div class="modal-overlay" id="edit-modal">
        <div class="modal form-container" style="max-width: 800px; text-align: left; overflow-y: auto; max-height: 90vh;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: var(--accent-purple);">Edit Booking</h2>
                <button type="button" id="close-edit-modal" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;"><i class="fas fa-times"></i></button>
            </div>
            
            <form id="edit-booking-form" method="POST" action="view-bookings.php" novalidate>
                <input type="hidden" name="update_booking" value="1">
                <input type="hidden" name="booking_id" id="edit-id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Left Column: Details -->
                    <div>
                        <div class="form-group">
                            <label class="form-label" for="edit-customerName">Customer Name</label>
                            <input type="text" id="edit-customerName" name="customerName" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit-movieName">Movie Name</label>
                            <select id="edit-movieName" name="movieName" class="form-control edit-trigger-seat-fetch" required>
                                <option value="Dune: Part Two">Dune: Part Two</option>
                                <option value="Oppenheimer">Oppenheimer</option>
                                <option value="Spider-Man: Across the Spider-Verse">Spider-Man: Across the Spider-Verse</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit-theatreName">Theatre Name</label>
                            <select id="edit-theatreName" name="theatreName" class="form-control edit-trigger-seat-fetch" required>
                                <option value="IMAX Screen 1">IMAX Screen 1</option>
                                <option value="Standard Screen 2">Standard Screen 2</option>
                                <option value="VIP Lounge">VIP Lounge</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit-bookingDate">Booking Date</label>
                            <input type="date" id="edit-bookingDate" name="bookingDate" class="form-control edit-trigger-seat-fetch" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit-showTime">Show Time</label>
                            <select id="edit-showTime" name="showTime" class="form-control edit-trigger-seat-fetch" required>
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
                            <input type="hidden" id="edit-seatNumber" name="seatNumber" required>
                            
                            <div class="seat-map-container" id="edit-seatMapContainer">
                                <div class="screen-visual">SCREEN</div>
                                
                                <!-- Seats generated by JS -->
                                <div id="edit-seatGrid"></div>
                                
                                <div class="seat-legend" style="margin-top:15px; padding-top:15px;">
                                    <div class="legend-item" style="font-size:0.8rem;"><div class="legend-color legend-available"></div> Avail</div>
                                    <div class="legend-item" style="font-size:0.8rem;"><div class="legend-color legend-booked"></div> Booked</div>
                                    <div class="legend-item" style="font-size:0.8rem;"><div class="legend-color legend-selected"></div> Selected</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 20px;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    <?php include 'profile-modal.php'; ?>

    <!-- Custom JS -->
    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        
        // Delete Modal Logic
        const deleteLinks = document.querySelectorAll('.delete-link');
        const deleteModal = document.getElementById('delete-modal');
        const confirmDeleteBtn = document.getElementById('confirm-delete');
        const cancelDeleteBtn = document.getElementById('cancel-delete');
        
        deleteLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault(); 
                const id = this.getAttribute('data-id');
                confirmDeleteBtn.href = "view-bookings.php?delete_id=" + id;
                deleteModal.classList.add('active');
            });
        });

        if (cancelDeleteBtn) {
            cancelDeleteBtn.addEventListener('click', () => {
                deleteModal.classList.remove('active');
            });
        }

        // Edit Modal & Seat Picker Logic
        const editBtns = document.querySelectorAll('.edit-btn');
        const editModal = document.getElementById('edit-modal');
        const closeEditBtn = document.getElementById('close-edit-modal');
        const editTriggers = document.querySelectorAll('.edit-trigger-seat-fetch');
        const editSeatGrid = document.getElementById('edit-seatGrid');
        const editSeatInput = document.getElementById('edit-seatNumber');
        const editIdInput = document.getElementById('edit-id');
        let currentEditingSeat = '';

        // Build the static seat grid for Edit Modal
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
                    gridHTML += `</div><div class="seat-gap" style="width: 20px;"></div><div class="seat-group">`;
                }
            }
            gridHTML += `</div></div>`;
        });
        editSeatGrid.innerHTML = gridHTML;

        function fetchEditSeats() {
            const movie = document.getElementById('edit-movieName').value;
            const theatre = document.getElementById('edit-theatreName').value;
            const date = document.getElementById('edit-bookingDate').value;
            const time = document.getElementById('edit-showTime').value;
            const excludeId = editIdInput.value;

            if (movie && theatre && date && time) {
                // Reset map
                document.querySelectorAll('#edit-seatGrid .seat-btn').forEach(btn => {
                    btn.classList.remove('selected', 'booked');
                    btn.disabled = false;
                });

                fetch(`api-get-seats.php?movieName=${encodeURIComponent(movie)}&theatreName=${encodeURIComponent(theatre)}&bookingDate=${encodeURIComponent(date)}&showTime=${encodeURIComponent(time)}&exclude_id=${encodeURIComponent(excludeId)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const bookedSeats = data.data;
                            document.querySelectorAll('#edit-seatGrid .seat-btn').forEach(btn => {
                                if (bookedSeats.includes(btn.dataset.seat)) {
                                    btn.classList.add('booked');
                                    btn.disabled = true;
                                }
                            });
                            // Re-apply selected class if it was just loaded
                            const targetBtn = document.querySelector(`#edit-seatGrid .seat-btn[data-seat="${editSeatInput.value}"]`);
                            if(targetBtn && !targetBtn.disabled) {
                                targetBtn.classList.add('selected');
                            }
                        }
                    });
            }
        }

        editTriggers.forEach(el => el.addEventListener('change', () => {
            editSeatInput.value = ''; // clear selection if dependencies change
            fetchEditSeats();
        }));

        editSeatGrid.addEventListener('click', (e) => {
            if (e.target.classList.contains('seat-btn') && !e.target.disabled) {
                document.querySelectorAll('#edit-seatGrid .seat-btn').forEach(btn => btn.classList.remove('selected'));
                e.target.classList.add('selected');
                editSeatInput.value = e.target.dataset.seat;
            }
        });

        editBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const row = this.closest('tr');
                
                const customer = row.querySelector('.row-customer').textContent;
                const movie = row.querySelector('.row-movie').textContent;
                const theatre = row.querySelector('.row-theatre').textContent;
                const time = row.querySelector('.row-time').textContent;
                const seat = row.querySelector('.row-seat').textContent;
                const date = row.querySelector('.row-date').textContent;
                
                editIdInput.value = id;
                document.getElementById('edit-customerName').value = customer;
                document.getElementById('edit-movieName').value = movie;
                document.getElementById('edit-theatreName').value = theatre;
                document.getElementById('edit-bookingDate').value = date;
                document.getElementById('edit-showTime').value = time;
                editSeatInput.value = seat;
                
                fetchEditSeats();
                
                editModal.classList.add('active');
            });
        });

        if (closeEditBtn) {
            closeEditBtn.addEventListener('click', () => {
                editModal.classList.remove('active');
            });
        }
        
        <?php if ($message != ""): ?>
            if (typeof showToast === 'function') {
                showToast("<?php echo $message; ?>", "<?php echo $messageType; ?>");
            }
        <?php endif; ?>
    });
    </script>
</body>
</html>
