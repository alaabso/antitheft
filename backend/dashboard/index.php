<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antitheft Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <header class="glass-header">
            <div class="header-content">
                <h1>Antitheft Command Center</h1>
                <div class="pulse-indicator">
                    <span class="pulse"></span> System Active
                </div>
            </div>
        </header>
        
        <main class="dashboard-content">
            <div id="loading" class="loading-state">
               <div class="spinner"></div>
               <p>Connecting to secure feed...</p>
            </div>
            <div class="grid-container" id="devices-grid">
                <!-- Devices injected via JS -->
            </div>
        </main>
    </div>

    <!-- Modal for viewing full map/photo (optional if time permits, otherwise inline is cool) -->
    <script src="js/app.js"></script>
</body>
</html>
