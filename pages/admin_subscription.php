<?php
session_start();
if (!isset($_SESSION['username']) || !in_array($_SESSION['profile_id'], [1,5])) {
    header('Location: ../login.php');
    exit();
}

$activePage = 'admin_subscription';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Subscription Management</title>
  <?php include '../components/header.php'; ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body, html {height: 100%; font-family: Inter, sans-serif; background-color: #F1F5F9;}
    .main {padding: 0;}
    table {width: 100%; border-collapse: collapse;}
    th, td {padding: 12px 15px; border-bottom: 1px solid #E5E7EB; text-align: center;}
    th {background-color: #F8FAFC; font-size: 12px; color: #4B5563; text-transform: uppercase;}
    td {font-size: 14px; color: #111827;}
    .btn-view {background-color: #3B82F6; color: white; padding: 6px 12px; font-size: 14px; border: none; border-radius: 6px; cursor: pointer; transition: background-color 0.2s;}
    .btn-view:hover {background-color: #2563EB;}
    .summary-card {padding: 12px; border-radius: 8px; text-align: center;}
  </style>
</head>
<body>
<?php include '../components/sidebar.php'; ?>

<div class="w-full h-screen flex justify-center items-center p-6">
  <div class="w-full max-w-5xl p-10 bg-white shadow-lg rounded-lg h-[calc(100vh-3rem)] overflow-y-auto">
    <div class="main">
      <h1 class="text-2xl font-semibold mb-2 text-center">Subscription Dashboard</h1>
      <p class="text-center text-gray-500 mb-6">Manage all subscriptions of registered centers.</p>

      <!-- Alerts Summary -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 text-center">
        <div class="bg-yellow-100 border-l-4 border-yellow-500 summary-card">
          <p class="font-semibold">Expiring Soon</p>
          <p id="expiringCount" class="text-2xl font-bold text-yellow-700">0</p>
        </div>
        <div class="bg-red-100 border-l-4 border-red-500 summary-card">
          <p class="font-semibold">Failed Payments</p>
          <p id="failedCount" class="text-2xl font-bold text-red-700">0</p>
        </div>
        <div class="bg-green-100 border-l-4 border-green-500 summary-card">
          <p class="font-semibold">Active Subscriptions</p>
          <p id="activeCount" class="text-2xl font-bold text-green-700">0</p>
        </div>
      </div>

      <!-- Search and Filter -->
      <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-3">
        <input type="text" id="searchInput" placeholder="Search by Center Name..." class="border px-3 py-2 rounded w-full md:w-1/3">
        <select id="filterPlan" class="border px-3 py-2 rounded w-full md:w-1/4">
          <option value="">Filter by Plan</option>
          <option value="Free">Free</option>
          <option value="Monthly">Monthly</option>
          <option value="Annual">Annual</option>
        </select>
      </div>

      <!-- Table -->
      <div class="relative overflow-x-auto mb-6 shadow rounded-lg">
        <table>
          <thead>
            <tr>
              <th>Center Name</th>
              <th>Plan</th>
              <th>Payment Status</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Auto Renewal</th>
            </tr>
          </thead>
          <tbody id="subscriptionTable">
            <tr><td colspan="7">Loading...</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Recent Subscription Activity -->
      <div class="bg-white rounded shadow p-4">
        <h2 class="text-lg font-bold mb-3 text-center">Recent Subscription Activity</h2>
        <ul id="recentActivityList" class="divide-y divide-gray-200">
          <li class="p-2 text-center text-gray-400">Loading...</li>
        </ul>
      </div>

    </div>
  </div>
</div>

<script>
function loadSubscriptions() {
  fetch('../controller/admin_subscriptions_controller.php')
    .then(res => res.json())
    .then(data => {
      // ✅ Summary counts
      document.getElementById('activeCount').textContent = data.stats.active_subs;
      document.getElementById('expiringCount').textContent = data.stats.expiring_soon;
      document.getElementById('failedCount').textContent = data.stats.failed_payments;

      // ✅ Subscriptions Table
      const tbody = document.getElementById('subscriptionTable');
      tbody.innerHTML = '';

      if (data.subscriptions.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center text-gray-400 py-4">No subscriptions found</td></tr>`;
      } else {
        data.subscriptions.forEach(sub => {
          tbody.innerHTML += `
            <tr>
              <td>${sub.center}</td>
              <td>${sub.plan}</td>
              <td>${sub.status}</td>
              <td>${sub.start}</td>
              <td>${sub.end}</td>
              <td>${sub.auto_renewal}</td>
            </tr>
          `;
        });
      }

      // ✅ Recent Activity
      const recentList = document.getElementById('recentActivityList');
      recentList.innerHTML = '';
      if (data.recent.length === 0) {
        recentList.innerHTML = `<li class="p-2 text-center text-gray-400">No recent activity</li>`;
      } else {
        data.recent.forEach(r => {
          recentList.innerHTML += `
            <li class="p-2 flex justify-between">
              <span>${r.center} - ${r.plan}</span>
              <span class="text-sm text-gray-500">${r.date} (${r.status})</span>
            </li>
          `;
        });
      }
    })
    .catch(err => console.error('Error loading subscriptions:', err));
}

// Filter
document.getElementById('searchInput').addEventListener('input', filterTable);
document.getElementById('filterPlan').addEventListener('change', filterTable);

function filterTable() {
  const searchValue = document.getElementById('searchInput').value.toLowerCase();
  const filterValue = document.getElementById('filterPlan').value;
  const rows = document.querySelectorAll('#subscriptionTable tr');

  rows.forEach(row => {
    const name = row.children[0].textContent.toLowerCase();
    const plan = row.children[1].textContent;
    row.style.display =
      name.includes(searchValue) && (filterValue === "" || plan === filterValue)
        ? ""
        : "none";
  });
}

document.addEventListener('DOMContentLoaded', loadSubscriptions);
</script>

</body>
</html>
