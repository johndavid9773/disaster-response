<?php
require_once 'config.php';
require_once 'includes/auth.php';

requireAdmin();

// Fetch all reports, joined with user info
// Prioritize: Critical -> High -> Medium -> Low, then by date (newest first)
// Note: ENUM handles string sorting alphabetically, so we use a CASE statement for custom manual sorting
$query = "
    SELECT r.*, u.full_name, u.email 
    FROM reports r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY 
        CASE r.severity 
            WHEN 'Critical' THEN 1 
            WHEN 'High' THEN 2 
            WHEN 'Medium' THEN 3 
            WHEN 'Low' THEN 4 
        END ASC,
        r.created_at DESC
";
$stmt = $pdo->query($query);
$reports = $stmt->fetchAll();

// Filter data for map (only Pending or Responding)
$active_reports_json = json_encode(array_filter($reports, function($r) {
    return in_array($r['status'], ['Pending', 'Responding']);
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Disaster Response</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <style>
        .admin-nav { background: var(--admin-primary); }
        .admin-nav .logo, .admin-nav .nav-link { color: white; }
        .admin-nav .btn.outline { border-color: white; color: white; }
        .admin-nav .btn.outline:hover { background: rgba(255,255,255,0.1); }
        
        #admin-map { height: 400px; width: 100%; border-radius: var(--radius-md); margin-bottom: 2rem; z-index: 10; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background: #f8fafc; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; }
        tr:hover { background: #fcfcfc; }
        
        .row-Critical { border-left: 4px solid #822727; }
        .row-High { border-left: 4px solid var(--danger); }
        .row-Medium { border-left: 4px solid var(--warning); }
        .row-Low { border-left: 4px solid var(--success); }
        
        .media-link { display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: underline; color: var(--admin-primary); }
        
        select.status-dropdown { padding: 0.25rem; font-size: 0.85rem; border-radius: 4px; border: 1px solid var(--border-color); }
        .btn.small { padding: 0.25rem 0.5rem; font-size: 0.8rem; }
    </style>
</head>
<body class="bg-gray-50">
    <header class="navbar admin-nav">
        <div class="logo">DRS,Admin</div>
        <nav>
            <span class="nav-link">Control Center</span>
            <a href="admin_logout.php" class="btn outline">Logout</a>
        </nav>
    </header>

    <div class="dashboard-container" style="max-width: 1400px;">
        <div class="card">
            <h3>All Disaster Reports</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID / Date</th>
                            <th>Reporter</th>
                            <th>Incident Type</th>
                            <th>Severity</th>
                            <th>Location / Desc</th>
                            <th>Media</th>
                            <th>Status Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($reports) === 0): ?>
                            <tr><td colspan="7" style="text-align:center; padding: 2rem;">No reports found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($reports as $r): ?>
                                <tr class="row-<?php echo htmlspecialchars($r['severity']); ?>">
                                    <td>
                                        <strong>#<?php echo $r['id']; ?></strong><br>
                                        <small style="color:var(--text-muted);"><?php echo date('M d, H:i', strtotime($r['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($r['full_name']); ?><br>
                                        <small style="color:var(--text-muted);"><?php echo htmlspecialchars($r['email']); ?></small>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($r['type']); ?></strong></td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $r['severity'] === 'Critical' ? 'danger' : 
                                                ($r['severity'] === 'High' ? 'danger' : 
                                                ($r['severity'] === 'Medium' ? 'warning' : 'success'));
                                        ?>" <?php if($r['severity']==='Critical') echo 'style="background:#822727; color:white;"'; ?>>
                                            <?php echo htmlspecialchars($r['severity']); ?>
                                        </span>
                                    </td>
                                    <td style="max-width: 300px;">
                                        <details>
                                            <summary style="cursor:pointer; color:var(--admin-primary); font-size:0.9rem;">View Details</summary>
                                            <div style="padding-top:0.5rem; font-size:0.9rem;">
                                                <strong>Address:</strong> <?php echo htmlspecialchars($r['address'] ?: 'N/A'); ?><br>
                                                <strong>Coords:</strong> <?php echo $r['location_lat'] . ', ' . $r['location_lng']; ?><br>
                                                <strong>Desc:</strong> <?php echo htmlspecialchars($r['description']); ?><br>
                                                <?php if($r['message']): ?>
                                                    <strong>Msg:</strong> <em><?php echo htmlspecialchars($r['message']); ?></em>
                                                <?php endif; ?>
                                            </div>
                                        </details>
                                    </td>
                                    <td>
                                        <?php if ($r['media_path']): ?>
                                            <a href="<?php echo htmlspecialchars($r['media_path']); ?>" target="_blank" class="media-link">
                                                📷 View Media
                                            </a>
                                        <?php else: ?>
                                            <span style="color:var(--text-muted); font-size:0.9rem;">None</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="api_update_status.php" style="display:inline-flex; gap:0.5rem; align-items:center;">
                                            <input type="hidden" name="report_id" value="<?php echo $r['id']; ?>">
                                            <select name="status" class="status-dropdown">
                                                <option value="Pending" <?php if($r['status']==='Pending') echo 'selected'; ?>>Pending</option>
                                                <option value="Responding" <?php if($r['status']==='Responding') echo 'selected'; ?>>Responding</option>
                                                <option value="Resolved" <?php if($r['status']==='Resolved') echo 'selected'; ?>>Resolved</option>
                                            </select>
                                            <button type="submit" class="btn small admin-btn">Update</button>
                                        </form>
                                        <form method="POST" action="api_delete_report.php" style="display:inline-block; margin-top:0.5rem;" onsubmit="return confirm('Are you sure you want to delete this report? This action cannot be undone.');">
                                            <input type="hidden" name="report_id" value="<?php echo $r['id']; ?>">
                                            <button type="submit" class="btn small outline" style="color:var(--danger); border-color:var(--danger);">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; margin-bottom: 1.5rem;">
            <h2>Live Incident Map</h2>
            <div style="display:flex; gap:1rem; align-items:center;">
                <span class="badge danger">Critical/High Priority Highlighted</span>
            </div>
        </div>

        <div id="admin-map" class="card" style="padding: 0;"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('admin-map').setView([0, 0], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            var activeReports = <?php echo $active_reports_json; ?>;
            var bounds = [];

            // Custom markers based on severity
            var iconColors = {
                'Critical': 'red',
                'High': 'orange',
                'Medium': 'gold',
                'Low': 'green'
            };

            for (var id in activeReports) {
                if(activeReports.hasOwnProperty(id)) {
                    var r = activeReports[id];
                    var lat = parseFloat(r.location_lat);
                    var lng = parseFloat(r.location_lng);
                    
                    if(!isNaN(lat) && !isNaN(lng)) {
                        bounds.push([lat, lng]);
                        
                        // Simple custom marker coloring placeholder
                        var markerHtml = `<div style="background-color:${iconColors[r.severity]};width:16px;height:16px;border-radius:50%;border:2px solid white;box-shadow:0 0 4px rgba(0,0,0,0.5);"></div>`;
                        var customIcon = L.divIcon({ html: markerHtml, className: '', iconSize: [16, 16] });
                        
                        var popupContent = `
                            <strong>${r.type} (${r.severity})</strong><br>
                            Status: ${r.status}<br>
                            Address: ${r.address || 'N/A'}<br>
                            <a href="#report-${r.id}" onclick="document.querySelector('input[name=\\'report_id\\'][value=\\'${r.id}\\']').scrollIntoView({behavior: 'smooth'})">Go to Details</a>
                        `;

                        L.marker([lat, lng], {icon: customIcon})
                            .bindPopup(popupContent)
                            .addTo(map);
                    }
                }
            }

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        });
    </script>
</body>
</html>
