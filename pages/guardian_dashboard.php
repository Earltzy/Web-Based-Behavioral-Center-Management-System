<?php
// Guardian Dashboard Homepage
$guardianName = "Santos Family"; // replace with $_SESSION['username'] if needed

// --- Sample data ---
$childrenCount = 2;
$bookingsCount = 3;
$notificationsCount = 4;
$announcements = [
    ["message" => "Holiday schedules updated 🎉", "time" => "2 days ago"],
    ["message" => "New branch opening soon in Batangas 🚀", "time" => "1 week ago"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guardian Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            /* Background animation */
            background: url("images/background.jpg") repeat;
            background-size: cover;
            animation: moveBackground 40s linear infinite;
        }

        @keyframes moveBackground {
            from { background-position: 0 0; }
            to { background-position: 1000px 1000px; }
        }

        .container {
            width: 90%;
            margin: 30px auto;
            background: rgba(255,255,255,0.9);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #21C4D7;
        }

        /* Top Stats Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease;
            position: relative;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            font-size: 1.2rem;
            margin: 0;
            color: #333;
        }

        .card p {
            font-size: 2rem;
            margin: 10px 0;
            color: #21C4D7;
            font-weight: bold;
        }

        .dropdown {
            display: none;
            position: absolute;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.15);
            margin-top: 10px;
            min-width: 200px;
            text-align: left;
            z-index: 10;
            padding: 10px;
        }

        .dropdown ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dropdown ul li {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .dropdown ul li:last-child {
            border-bottom: none;
        }

        /* Bottom Section */
        .bottom-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 40px;
        }

        .calendar, .announcements {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        .calendar h2, .announcements h2 {
            color: #21C4D7;
            margin-bottom: 15px;
        }

        .announcement-item {
            background: #f9f9f9;
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #21C4D7;
        }

        .announcement-item small {
            display: block;
            margin-top: 5px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $guardianName; ?>!</h1>

        <!-- Stats Cards -->
        <div class="grid">
            <div class="card" onclick="toggleDropdown('children')">
                <h2>Children</h2>
                <p><?php echo $childrenCount; ?></p>
                <div class="dropdown" id="dropdown-children">
                    <ul>
                        <li>Angel Santos - Progress: 75%</li>
                        <li>Leo Santos - Progress: 40%</li>
                    </ul>
                </div>
            </div>

            <div class="card" onclick="toggleDropdown('bookings')">
                <h2>Bookings</h2>
                <p><?php echo $bookingsCount; ?></p>
                <div class="dropdown" id="dropdown-bookings">
                    <ul>
                        <li>2025-09-25 @ Cavite (Confirmed)</li>
                        <li>2025-09-30 @ Manila (Pending)</li>
                    </ul>
                </div>
            </div>

            <div class="card" onclick="toggleDropdown('notifications')">
                <h2>Notifications</h2>
                <p><?php echo $notificationsCount; ?></p>
                <div class="dropdown" id="dropdown-notifications">
                    <ul>
                        <li>Reminder: Booking tomorrow</li>
                        <li>Progress report available</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Calendar + Announcements -->
        <div class="bottom-section">
            <div class="calendar">
                <h2>Calendar</h2>
                <iframe src="https://calendar.google.com/calendar/embed?src=en.philippines%23holiday%40group.v.calendar.google.com&ctz=Asia%2FManila"
                    style="border: 0" width="100%" height="400" frameborder="0" scrolling="no">
                </iframe>
            </div>

            <div class="announcements">
                <h2>Announcements</h2>
                <?php foreach ($announcements as $a): ?>
                    <div class="announcement-item">
                        <p><?= htmlspecialchars($a['message']) ?></p>
                        <small><?= $a['time'] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown(type) {
            document.querySelectorAll('.dropdown').forEach(d => d.style.display = 'none');
            let selected = document.getElementById('dropdown-' + type);
            if (selected) {
                selected.style.display = 'block';
            }
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.card')) {
                document.querySelectorAll('.dropdown').forEach(d => d.style.display = 'none');
            }
        });
    </script>
</body>
</html>
        

