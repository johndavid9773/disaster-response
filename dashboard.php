<?php
require_once 'config.php';
require_once 'includes/auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// Fetch user's reports
$stmt = $pdo->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Disaster Response System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <style>
        #map { height: 300px; width: 100%; border-radius: var(--radius-md); margin-bottom: 1rem; z-index: 10; }
        .dashboard-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; }
        .report-card { border-left: 4px solid var(--border-color); padding: 1rem; margin-bottom: 1rem; background: #fff; border-radius: 0 var(--radius-md) var(--radius-md) 0; box-shadow: var(--shadow-sm); }
        .report-card.severity-Low { border-color: var(--success); }
        .report-card.severity-Medium { border-color: var(--warning); }
        .report-card.severity-High { border-color: var(--danger); }
        .report-card.severity-Critical { border-color: #822727; }
        
        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">D.R.S</div>
        <nav>
            <span class="nav-link">Welcome, <?php echo htmlspecialchars($full_name); ?></span>
            <a href="logout.php" class="btn outline">Logout</a>
        </nav>
    </header>

    <div class="dashboard-container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert success">Report submitted successfully! Authorities have been notified.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="dashboard-header">
            <h2>User Dashboard</h2>
        </div>

        <div class="dashboard-grid">
            <!-- Submit Report Form -->
            <div class="card">
                <h3>Report a Disaster</h3>
                <form action="submit_report.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="type">Disaster Type</label>
                        <select id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="Flood">Flood</option>
                            <option value="Fire">Fire</option>
                            <option value="Earthquake">Earthquake</option>
                            <option value="Accident">Accident</option>
                            <option value="Medical Emergency">Medical Emergency</option>
                            <option value="Storm">Storm</option>
                            <option value="Landslide">Landslide</option>
                            <option value="Tornado">Tornado</option>
                            <option value="Tsunami">Tsunami</option>
                            <option value="Volcanic Eruption">Volcanic Eruption</option>
                            <option value="Drought">Drought</option>
                            <option value="Wildfire">Wildfire</option>
                            <option value="Cyclone">Cyclone</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="severity">Severity Level</label>
                        <select id="severity" name="severity" required>
                            <option value="Low">Low - Monitored situation</option>
                            <option value="Medium">Medium - Requires assistance</option>
                            <option value="High">High - Danger to property/life</option>
                            <option value="Critical">Critical - Immediate life-threatening</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Location (Pinpoint on map)</label>
                        <div id="map"></div>
                        <input type="hidden" id="location_lat" name="location_lat" required>
                        <input type="hidden" id="location_lng" name="location_lng" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Approximate Address</label>
                        <input type="text" id="address" name="address" placeholder="e.g. 123 Main St">
                    </div>

                    <div class="form-group">
                        <label for="description">Incident Description</label>
                        <textarea id="description" name="description" rows="4" required placeholder="Describe what is happening..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="message">Message for Responders (Optional)</label>
                        <textarea id="message" name="message" rows="2" placeholder="Any specific needs? (e.g. trapped people, medical supplies)"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="media">Upload Image/Video (Optional)</label>
                        <input type="file" id="media" name="media" accept="image/*,video/*">
                    </div>

                    <button type="submit" class="btn primary" style="width: 100%;">Submit Emergency Report</button>
                </form>
            </div>

            <!-- My Reports List -->
            <div class="card">
                <h3>My Previous Reports</h3>
                <?php if (count($reports) === 0): ?>
                    <p style="color: var(--text-muted);">You have not submitted any reports yet.</p>
                <?php else: ?>
                    <div class="reports-list">
                        <?php foreach ($reports as $report): ?>
                            <div class="report-card severity-<?php echo htmlspecialchars($report['severity']); ?>">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                    <h4 style="margin: 0;"><?php echo htmlspecialchars($report['type']); ?></h4>
                                    <span class="badge <?php 
                                        echo $report['status'] === 'Resolved' ? 'success' : 
                                            ($report['status'] === 'Responding' ? 'warning' : 'info'); 
                                    ?>">
                                        <?php echo htmlspecialchars($report['status']); ?>
                                    </span>
                                </div>
                                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                                    <strong>Severity:</strong> <?php echo htmlspecialchars($report['severity']); ?>
                                </p>
                                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                                    <strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($report['created_at'])); ?>
                                <p style="font-size: 0.95rem; margin-bottom: 0.5rem;">
                                    <?php echo htmlspecialchars(substr($report['description'], 0, 100)) . (strlen($report['description']) > 100 ? '...' : ''); ?>
                                </p>
                                <?php if ($report['address']): ?>
                                    <p style="font-size: 0.85rem; color: var(--text-muted);">
                                        📍 <?php echo htmlspecialchars($report['address']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map (default coordinates, e.g., center of roughly US or generic location)
            // Ideally, you'd use HTML5 Geolocation to center the map on the user
            var map = L.map('map').setView([0, 0], 2);
            var marker = null;

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // Try to get user's current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    map.setView([lat, lng], 13);
                    setMarker(lat, lng);
                });
            }

            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng);
            });

            function setMarker(lat, lng) {
                if (marker) {
                    map.removeLayer(marker);
                }
                marker = L.marker([lat, lng]).addTo(map);
                document.getElementById('location_lat').value = lat;
                document.getElementById('location_lng').value = lng;
            }
        });
    </script>
</body>
</html>
