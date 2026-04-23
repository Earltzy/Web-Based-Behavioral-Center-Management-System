<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../pages/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include '../components/header.php'; ?>
  <title>Transaction History</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body { display: flex; flex-direction: column; min-height: 100vh; }
    main { flex: 1; display: flex; flex-direction: column; }
    footer { margin-top: auto; }
    .table-container { background: #fff; padding: 1rem; border-radius: 0.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 0.5rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
    thead th { background: #e0f2f8; position: sticky; top: 0; }
    tbody tr:hover { background: #f1f9ff; }
    .pagination { display: flex; justify-content: center; gap: 5px; margin-top: 1rem; flex-wrap: wrap; }
    .pagination a { padding: 5px 10px; background: #21C4D7; color: #fff; border-radius: 4px; text-decoration: none; }
    .pagination a.active { background: #1a9daa; font-weight: bold; }
    .btn-download { background-color: #21C4D7; color: #fff; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; }
    .btn-download:hover { background-color: #1a9daa; }
    .search-container { margin-bottom: 1rem; }
    .loading { text-align: center; padding: 1rem; color: #666; }
  </style>
</head>
<body>
<?php include '../components/navbar_guardian.php'; ?>
<main class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Transaction History</h1>

  <!-- Search Section -->
  <div class="search-container">
    <input type="text" id="searchInput" placeholder="Search transactions by center, guardian, child, service type..." 
           class="px-4 py-2 border rounded w-full">
  </div>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Center</th>
          <th>Guardian Name</th>
          <th>Child Name</th>
          <th>Service Type</th>
          <th>Service Fee</th>
          <th>Professional Fee</th>
          <th>Total</th>
          <th>Payment Date</th>
          <th>Status</th>
          <th>Receipt</th>
        </tr>
      </thead>
      <tbody id="transactionBody">
        <tr><td colspan="10" class="text-center loading">Loading transactions...</td></tr>
      </tbody>
    </table>
    
    <!-- Pagination -->
    <div class="pagination" id="pagination"></div>
  </div>
</main>
<?php include '../components/footer.php'; ?>

<script>
let currentPage = 1;
let searchTimeout = null;

document.addEventListener("DOMContentLoaded", () => {
  loadTransactions();
  
  // Real-time search with debouncing
  document.getElementById("searchInput").addEventListener("input", (e) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      currentPage = 1;
      loadTransactions();
    }, 300);
  });
});

function loadTransactions(page = 1) {
  const search = document.getElementById("searchInput").value;
  
  // Show loading state
  document.getElementById("transactionBody").innerHTML = 
    '<tr><td colspan="10" class="text-center loading">Loading transactions...</td></tr>';
  
  fetch(`../controller/guardian_transaction_controller.php?page=${page}&search=${encodeURIComponent(search)}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("transactionBody");
      tbody.innerHTML = "";

      if (data.transactions.length === 0) {
        tbody.innerHTML = `<tr><td colspan='10' class='text-center py-4'>No transactions found</td></tr>`;
      } else {
        data.transactions.forEach(row => {
          // Remove any existing peso sign from backend data to avoid duplication
          const serviceFee = row.service_fee.replace('₱', '').replace('PHP', '');
          const professionalFee = row.professional_fee.replace('₱', '').replace('PHP', '');
          const totalAmount = row.total_amount.replace('₱', '').replace('PHP', '');
          
          tbody.innerHTML += `
            <tr>
              <td>${row.center_name}</td>
              <td>${row.guardian_name}</td>
              <td>${row.child_name}</td>
              <td>${row.service_type}</td>
              <td>₱${serviceFee}</td>
              <td>₱${professionalFee}</td>
              <td>₱${totalAmount}</td>
              <td>${row.payment_date}</td>
              <td class="${row.status === 'Paid' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'}">${row.status}</td>
              <td>${
                row.status === 'Paid'
                  ? `<button onclick="printReceipt(
                      '${row.transaction_id}', 
                      '${row.center_name}', 
                      '${row.guardian_name}', 
                      '${row.child_name}', 
                      '${row.service_type}', 
                      '${serviceFee}', 
                      '${professionalFee}', 
                      '${totalAmount}', 
                      '${row.payment_date}', 
                      '${row.status}'
                    )" class='bg-green-500 text-white px-2 py-1 rounded'>Print</button>
                     <button onclick="downloadPDF(
                      '${row.transaction_id}', 
                      '${row.center_name}', 
                      '${row.guardian_name}', 
                      '${row.child_name}', 
                      '${row.service_type}', 
                      '${serviceFee}', 
                      '${professionalFee}', 
                      '${totalAmount}', 
                      '${row.payment_date}', 
                      '${row.status}'
                    )" class='btn-download'>Download</button>`
                  : `<span class='text-gray-500 italic'>Not available</span>`
              }</td>
            </tr>`;
        });
      }

      // Update pagination
      updatePagination(data);
    })
    .catch(err => {
      console.error("Error fetching transactions:", err);
      document.getElementById("transactionBody").innerHTML = 
        `<tr><td colspan='10' class='text-center text-red-500 py-4'>Error loading data</td></tr>`;
    });
}

function updatePagination(data) {
  const pagination = document.getElementById("pagination");
  pagination.innerHTML = "";
  
  // Use the data from backend or default values
  const totalPages = data.totalPages || 1;
  const currentPage = data.currentPage || 1;
  
  if (totalPages <= 1) return;
  
  // Previous button
  if (currentPage > 1) {
    pagination.innerHTML += `<a href="#" onclick="loadTransactions(${currentPage - 1}); return false;">Previous</a>`;
  }
  
  // Page numbers
  const startPage = Math.max(1, currentPage - 2);
  const endPage = Math.min(totalPages, currentPage + 2);
  
  for (let i = startPage; i <= endPage; i++) {
    pagination.innerHTML += `<a href="#" class="${i === currentPage ? 'active' : ''}" onclick="loadTransactions(${i}); return false;">${i}</a>`;
  }
  
  // Next button
  if (currentPage < totalPages) {
    pagination.innerHTML += `<a href="#" onclick="loadTransactions(${currentPage + 1}); return false;">Next</a>`;
  }
}

function printReceipt(id, center, guardian, child, service, serviceFee, professionalFee, total, date, status) {
  const receiptWindow = window.open("", "PrintReceipt", "width=600,height=450");
  receiptWindow.document.write(`
    <html>
      <head><title>Receipt - ${id}</title>
      <style>
        body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
        .receipt-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .receipt-details { margin: 20px 0; }
        .receipt-details p { margin: 8px 0; }
        .amount-section { background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; }
      </style>
      </head>
      <body>
        <div class="receipt-header">
          <h2>Payment Receipt</h2>
          <p><strong>Transaction ID:</strong> ${id}</p>
        </div>
        
        <div class="receipt-details">
          <p><strong>Center Name:</strong> ${center}</p>
          <p><strong>Guardian Name:</strong> ${guardian}</p>
          <p><strong>Child Name:</strong> ${child}</p>
          <p><strong>Service Type:</strong> ${service}</p>
        </div>
        
        <div class="amount-section">
          <p><strong>Service Fee:</strong> ₱${serviceFee}</p>
          <p><strong>Professional Fee:</strong> ₱${professionalFee}</p>
          <p><strong>Total Amount:</strong> ₱${total}</p>
        </div>
        
        <div class="receipt-details">
          <p><strong>Payment Date:</strong> ${date}</p>
          <p><strong>Status:</strong> ${status}</p>
        </div>
        
        <div class="footer">
          <hr>
          <p>Thank you for your payment!</p>
        </div>
      </body>
    </html>
  `);
  receiptWindow.document.close();
  receiptWindow.print();
}

async function downloadPDF(id, center, guardian, child, service, serviceFee, professionalFee, total, date, status) {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();
  
  // Set font and title
  doc.setFontSize(16);
  doc.text("Payment Receipt", 105, 20, null, null, "center");
  
  // Transaction details
  doc.setFontSize(12);
  let yPosition = 40;
  
  doc.text(`Transaction ID: ${id}`, 20, yPosition);
  yPosition += 10;
  doc.text(`Center Name: ${center}`, 20, yPosition);
  yPosition += 10;
  doc.text(`Guardian Name: ${guardian}`, 20, yPosition);
  yPosition += 10;
  doc.text(`Child Name: ${child}`, 20, yPosition);
  yPosition += 10;
  doc.text(`Service Type: ${service}`, 20, yPosition);
  yPosition += 15;
  
  // Amount section with background
  doc.setFillColor(245, 245, 245);
  doc.rect(15, yPosition, 180, 25, 'F');
  
  // Use "PHP" instead of peso sign for better PDF compatibility
  doc.text(`Service Fee: PHP ${serviceFee}`, 20, yPosition + 8);
  doc.text(`Professional Fee: PHP ${professionalFee}`, 20, yPosition + 16);
  doc.text(`Total Amount: PHP ${total}`, 120, yPosition + 16);
  
  yPosition += 35;
  
  // Payment details
  doc.text(`Payment Date: ${date}`, 20, yPosition);
  yPosition += 10;
  doc.text(`Status: ${status}`, 20, yPosition);
  
  // Footer
  doc.line(20, yPosition + 15, 190, yPosition + 15);
  doc.text("Thank you for your payment!", 105, yPosition + 25, null, null, "center");
  
  doc.save(`receipt_${id}.pdf`);
}
</script>
</body>
 </html>