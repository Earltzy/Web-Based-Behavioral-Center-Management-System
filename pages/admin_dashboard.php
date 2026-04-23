<?php
session_start();

if (!isset($_SESSION['username'])) { //stoping to direct navigating this page if the session is not set already.
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Admin Dashboard</title>
  <?php include '../components/header.php';  ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: Inter;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    .main {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
    }

    .main h1 {
      font-size: 24px;
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }

    .main p {
      font-size: 12px;
      color: #555;
    }

    /* Chart container fixed height */
    .chart-container {
      height: 400px;
      width: 100%;
      position: relative;
    }

    #calendar {
      width: 100%;
      height: 100%;
    }
  </style>
</head>
  <body>
  <?php $activePage = 'admin_dashboard'; ?>
  <?php include '../components/sidebar.php';  ?>

  <!-- Main wrapper -->
  <div class="w-full h-screen flex justify-center items-center p-6">
    <div class="w-full max-w-5xl p-10 bg-white shadow-lg rounded-lg h-[calc(100vh-3rem)] overflow-y-auto">
      <div class="main">
        <!-- Dashboard Header -->
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
          <div class="flex items-center space-x-4">
            <span class="text-gray-600">Welcome, <?php echo $_SESSION['username']; ?></span>
            <img src="../images/static-resources/admin-photo-icon.png" alt="profile" class="w-10 h-10 rounded-full border">
          </div>
        </div>

        <!-- Top Stats -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-6" id="top-stats">
          <div class="bg-white shadow rounded-xl p-4">
            <h3 class="text-gray-600">Total Centers</h3>
            <p class="text-2xl font-bold" id="stat-centers">...</p>
          </div>
          <div class="bg-white shadow rounded-xl p-4">
            <h3 class="text-gray-600">Total Patients</h3>
            <p class="text-2xl font-bold" id="stat-patients">...</p>
          </div>
          <div class="bg-white shadow rounded-xl p-4">
            <h3 class="text-gray-600">Behavioral Analysts</h3>
            <p class="text-2xl font-bold" id="stat-analysts">...</p>
          </div>
          <div class="bg-white shadow rounded-xl p-4">
            <h3 class="text-gray-600">Active Subs</h3>
            <p class="text-2xl font-bold" id="stat-subs">...</p>
          </div>
          <div class="bg-white shadow rounded-xl p-4">
            <h3 class="text-gray-600">Monthly Revenue</h3>
            <p class="text-2xl font-bold" id="stat-revenue">...</p>
          </div>
        </div>

        <!-- Revenue Chart + Calendar -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <!-- Revenue Chart -->
          <div class="bg-white shadow rounded-xl p-4 flex flex-col">
            <h3 class="text-lg font-bold mb-2">Monthly Revenue</h3>
            <div class="chart-container">
              <canvas id="revenueChart"></canvas>
            </div>
          </div>

          <!-- Calendar -->
          <div class="bg-white shadow rounded-xl p-4 h-[480px] flex flex-col">
            <h3 class="text-lg font-bold mb-2">Calendar</h3>
            <div id="calendar" class="flex-1"></div>
          </div>
        </div>

        <!-- Subscriptions -->
        <div class="bg-white shadow rounded-xl p-4 mb-6">
          <h3 class="text-lg font-bold mb-4">Recent Subscriptions</h3>
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-100">
                <th class="p-2">Center</th>
                <th class="p-2">Monthly</th>
                <th class="p-2">Amount</th>
                <th class="p-2">Date</th>
                <th class="p-2">Status</th>
              </tr>
            </thead>
            <tbody id="subs-tbody">
              <tr><td colspan="5" class="p-2 text-center text-gray-400">Loading...</td></tr>
            </tbody>
          </table>
        </div>

        
      </div> 
    </div>
  </div>

  <!-- Dynamic Dashboard Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      fetch('../controller/admin_dashboard_controller.php')
        .then(response => response.json())
        .then(data => {
          // Top Stats
          document.getElementById('stat-centers').textContent = data.stats.total_centers;
          document.getElementById('stat-patients').textContent = data.stats.total_patients;
          document.getElementById('stat-analysts').textContent = data.stats.behavioral_analysts;
          document.getElementById('stat-subs').textContent = data.stats.active_subs;
          document.getElementById('stat-revenue').textContent = '₱' + data.stats.monthly_revenue;

          // Revenue Chart
          const ctx = document.getElementById('revenueChart').getContext('2d');
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
              datasets: [{
                label: 'Revenue (₱)',
                data: data.revenue,
                backgroundColor: '#4F46E5'
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: { display: false },
                datalabels: {
                  anchor: 'end',
                  align: 'start',
                  formatter: (val, ctx) => ctx.chart.data.labels[ctx.dataIndex],
                  color: '#111',
                  font: { weight: 'bold' }
                }
              },
              layout: { padding: { top: 20 } },
              scales: {
                x: { display: false },
                y: {
                  beginAtZero: true,
                  ticks: {
                    callback: function(value) { return '₱' + value; }
                  }
                }
              }
            },
            plugins: [ChartDataLabels]
          });

          // Recent Subscriptions
          const subsTbody = document.getElementById('subs-tbody');
          subsTbody.innerHTML = '';
          if (data.recent_subs.length === 0) {
            subsTbody.innerHTML = '<tr><td colspan="5" class="p-2 text-center text-gray-400">No subscriptions found.</td></tr>';
          } else {
            data.recent_subs.forEach(sub => {
              subsTbody.innerHTML += `
                <tr class="border-b">
                  <td class="p-2">${sub.center || '-'}</td>
                  <td class="p-2">${sub.plan}</td>
                  <td class="p-2">₱${sub.amount}</td>
                  <td class="p-2">${sub.date}</td>
                  <td class="p-2 ${sub.status === 'Paid' ? 'text-green-600' : 'text-yellow-600'}">${sub.status}</td>
                </tr>
              `;
            });
          }

          // Calendar Events
          var calendarEl = document.getElementById('calendar');
          var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: "100%",
            events: data.events
          });
          calendar.render();

       
        });
    });
  </script>
</body>
</html>
