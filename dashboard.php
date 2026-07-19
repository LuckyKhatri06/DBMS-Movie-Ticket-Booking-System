<?php 
include 'db.php'; 

// 1. Core Statistics
$total_bookings = 0;
$total_movies = 0;
$total_theatres = 0;
$today_bookings = 0; 

$sql_stats = "SELECT 
                (SELECT COUNT(booking_id) FROM bookings) AS total_bookings,
                (SELECT COUNT(DISTINCT movie_name) FROM bookings) AS total_movies,
                (SELECT COUNT(DISTINCT theatre_name) FROM theatres) AS total_theatres,
                (SELECT COUNT(booking_id) FROM bookings WHERE booking_date = CURDATE()) AS today_bookings";
$result_stats = mysqli_query($conn, $sql_stats);
if ($row = mysqli_fetch_assoc($result_stats)) {
    $total_bookings = $row['total_bookings'];
    $total_movies = $row['total_movies'];
    $total_theatres = $row['total_theatres'] > 0 ? $row['total_theatres'] : 3;
    $today_bookings = $row['today_bookings'];
}

// Distribution Data for Widget
$sql_dist = "SELECT theatre_name, COUNT(*) as count FROM bookings GROUP BY theatre_name ORDER BY count DESC";
$res_dist = mysqli_query($conn, $sql_dist);

// 2. Recent Bookings (Latest 5 using CAST)
$sql_recent = "SELECT * FROM bookings ORDER BY CAST(SUBSTRING(booking_id, 4) AS UNSIGNED) DESC LIMIT 5";
$recent_bookings = mysqli_query($conn, $sql_recent);

// 3. Dashboard Insights
$top_movie = "N/A";
$top_theatre = "N/A";
$top_seat = "N/A";

$sql_top_movie = "SELECT movie_name, COUNT(*) as count FROM bookings GROUP BY movie_name ORDER BY count DESC LIMIT 1";
$res_m = mysqli_query($conn, $sql_top_movie);
if ($row = mysqli_fetch_assoc($res_m)) $top_movie = $row['movie_name'] . " (" . $row['count'] . " bookings)";

$sql_top_theatre = "SELECT theatre_name, COUNT(*) as count FROM bookings GROUP BY theatre_name ORDER BY count DESC LIMIT 1";
$res_t = mysqli_query($conn, $sql_top_theatre);
if ($row = mysqli_fetch_assoc($res_t)) $top_theatre = $row['theatre_name'] . " (" . $row['count'] . " bookings)";

$sql_top_seat = "SELECT seat_number, COUNT(*) as count FROM bookings GROUP BY seat_number ORDER BY count DESC LIMIT 1";
$res_s = mysqli_query($conn, $sql_top_seat);
if ($row = mysqli_fetch_assoc($res_s)) $top_seat = $row['seat_number'] . " (" . $row['count'] . " times)";

// 4. System Info
$php_version = phpversion();
$db_status = $conn ? "🟢 Connected" : "🔴 Disconnected";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Movie Ticket Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <a href="dashboard.php" class="nav-link active">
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
                <a href="view-bookings.php" class="nav-link">
                    <i class="fas fa-list"></i>
                    <span>View Bookings</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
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

        <div class="content-wrapper fade-in">
            
            <!-- Welcome Section -->
            <div class="welcome-banner">
                <div class="welcome-text">
                    <h2>👋 Welcome to CineAdmin</h2>
                    <p>Manage your movie bookings efficiently.</p>
                </div>
                <div class="welcome-time">
                    <div class="current-date"><?php echo date('l, F j, Y'); ?></div>
                    <div class="live-clock" id="live-clock">--:--:--</div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon icon-purple"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-info">
                        <h3>Total Bookings</h3>
                        <div class="stat-number count-up" data-target="<?php echo $total_bookings; ?>">0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon icon-blue"><i class="fas fa-video"></i></div>
                    <div class="stat-info">
                        <h3>Total Movies</h3>
                        <div class="stat-number count-up" data-target="<?php echo $total_movies; ?>">0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon icon-orange"><i class="fas fa-building"></i></div>
                    <div class="stat-info">
                        <h3>Total Theatres</h3>
                        <div class="stat-number count-up" data-target="<?php echo $total_theatres; ?>">0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Today's Bookings</h3>
                        <div class="stat-number count-up" data-target="<?php echo $today_bookings; ?>">0</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-columns">
                <!-- Left Column -->
                <div>
                    <!-- Quick Actions -->
                    <h2 class="section-header">Quick Actions</h2>
                    <div class="quick-actions-grid">
                        <a href="add-booking.php" class="action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Booking</span>
                        </a>
                        <a href="view-bookings.php" class="action-btn">
                            <i class="fas fa-list-alt"></i>
                            <span>View Bookings</span>
                        </a>
                        <a href="dashboard.php" class="action-btn">
                            <i class="fas fa-sync-alt"></i>
                            <span>Refresh Dashboard</span>
                        </a>
                    </div>

                    <!-- Booking Distribution Widget -->
                    <div class="occupancy-card">
                        <div class="occupancy-header" style="margin-bottom: 20px;">
                            <span class="occupancy-title">Booking Distribution</span>
                            <span class="occupancy-stats">By Theatre</span>
                        </div>
                        <?php if (mysqli_num_rows($res_dist) > 0): ?>
                            <?php while($dist = mysqli_fetch_assoc($res_dist)): 
                                $pct = ($total_bookings > 0) ? ($dist['count'] / $total_bookings) * 100 : 0;
                            ?>
                            <div style="margin-bottom: 18px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem;">
                                    <span style="color: var(--text-main);"><?php echo htmlspecialchars($dist['theatre_name']); ?></span>
                                    <span style="color: var(--accent-purple); font-weight: 600;"><?php echo round($pct, 1); ?>% (<?php echo $dist['count']; ?>)</span>
                                </div>
                                <div class="progress-bar-bg" style="height: 8px; background: rgba(255,255,255,0.05); border-radius: 4px; overflow: hidden;">
                                    <div class="progress-fill" style="width: 0%; height: 100%; background: linear-gradient(90deg, #8b5cf6, #d946ef); border-radius: 4px; transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);" data-width="<?php echo round($pct, 1); ?>%"></div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div style="text-align: center; color: var(--text-muted); padding: 20px 0;">No bookings found yet.</div>
                        <?php endif; ?>
                    </div>

                    <!-- Recent Bookings -->
                    <h2 class="section-header">Recent Bookings</h2>
                    <div class="table-container">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Movie</th>
                                    <th>Theatre</th>
                                    <th>Show Time</th>
                                    <th>Seat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_bookings) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
                                    <tr>
                                        <td style="color:var(--accent-purple); font-weight:600;"><?php echo htmlspecialchars($row['booking_id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['movie_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['theatre_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['show_time']); ?></td>
                                        <td><?php echo htmlspecialchars($row['seat_number']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-mailbox"></i><br>
                                                📭 No recent bookings available.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Dashboard Insights -->
                    <h2 class="section-header">Dashboard Insights</h2>
                    <div class="info-card">
                        <div class="insight-row">
                            <div class="insight-icon"><i class="fas fa-star"></i></div>
                            <div class="insight-data">
                                <h4>Most Booked Movie</h4>
                                <p><?php echo htmlspecialchars($top_movie); ?></p>
                            </div>
                        </div>
                        <div class="insight-row">
                            <div class="insight-icon"><i class="fas fa-building"></i></div>
                            <div class="insight-data">
                                <h4>Most Used Theatre</h4>
                                <p><?php echo htmlspecialchars($top_theatre); ?></p>
                            </div>
                        </div>
                        <div class="insight-row">
                            <div class="insight-icon"><i class="fas fa-chair"></i></div>
                            <div class="insight-data">
                                <h4>Most Booked Seat</h4>
                                <p><?php echo htmlspecialchars($top_seat); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- System Information -->
                    <h2 class="section-header">System Information</h2>
                    <div class="info-card">
                        <div class="insight-row">
                            <div class="insight-data" style="width:100%;">
                                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                    <span style="color:var(--text-muted);">PHP Version</span>
                                    <span style="font-weight:600; color:#fff;"><?php echo $php_version; ?></span>
                                </div>
                                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                    <span style="color:var(--text-muted);">Database</span>
                                    <span style="font-weight:600;"><?php echo $db_status; ?></span>
                                </div>
                                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                    <span style="color:var(--text-muted);">Theme</span>
                                    <span style="font-weight:600; color:var(--accent-purple);">Dark Mode</span>
                                </div>
                                <div style="display:flex; justify-content:space-between;">
                                    <span style="color:var(--text-muted);">Server Date</span>
                                    <span style="font-weight:600; color:#fff;"><?php echo date('Y-m-d'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movies Available -->
            <h2 class="section-header">🎬 Movies Available</h2>
            <div class="movies-grid">
                <div class="movie-card">
                    <img src="assets/poster_dune.jpg" alt="Dune" class="movie-poster">
                    <div class="movie-details">
                        <h3 class="movie-title">Dune: Part Two</h3>
                        <div class="movie-meta">
                            <span>Sci-Fi / Adventure</span>
                            <span>2h 46m</span>
                        </div>
                    </div>
                </div>
                <div class="movie-card">
                    <img src="assets/poster_oppenheimer.jpg" alt="Oppenheimer" class="movie-poster">
                    <div class="movie-details">
                        <h3 class="movie-title">Oppenheimer</h3>
                        <div class="movie-meta">
                            <span>Historical Drama</span>
                            <span>3h 0m</span>
                        </div>
                    </div>
                </div>
                <div class="movie-card">
                    <img src="assets/poster_spiderman.jpg" alt="Spider-Man" class="movie-poster">
                    <div class="movie-details">
                        <h3 class="movie-title">Spider-Man: Across the Spider-Verse</h3>
                        <div class="movie-meta">
                            <span>Animation / Action</span>
                            <span>2h 20m</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <?php include 'profile-modal.php'; ?>

    <!-- Custom JS -->
    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Live Clock
            function updateClock() {
                const now = new Date();
                let hours = now.getHours();
                let minutes = now.getMinutes();
                let seconds = now.getSeconds();
                let ampm = hours >= 12 ? 'PM' : 'AM';
                
                hours = hours % 12;
                hours = hours ? hours : 12; // the hour '0' should be '12'
                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;
                
                document.getElementById('live-clock').textContent = `${hours}:${minutes}:${seconds} ${ampm}`;
            }
            setInterval(updateClock, 1000);
            updateClock();

            // Count-up Animation
            const counters = document.querySelectorAll('.count-up');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const duration = 1500; // ms
                const increment = target / (duration / 16); // 60fps
                let current = 0;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.innerText = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.innerText = target;
                    }
                };
                if(target > 0) updateCounter();
            });

            // Progress Bar Animation
            setTimeout(() => {
                const progressBars = document.querySelectorAll('.progress-fill');
                progressBars.forEach(progress => {
                    progress.style.width = progress.getAttribute('data-width');
                });
            }, 300);
        });
    </script>
</body>
</html>
