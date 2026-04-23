<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
include '../components/header.php';
include '../components/navbar_center.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Center Verification</title>
  <style>
    .form-container {
      background: #ffffff;
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      width: 100%;
      max-height: 80vh;
      overflow-y: auto;
      margin: 40px auto;
    }

    .form-container h2 {
      margin-bottom: 25px;
      font-size: 24px;
      text-align: center;
      color: #111827;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
      color: #374151;
    }

    input[type="url"],
    input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 15px;
      background-color: #f9fafb;
      transition: border-color 0.3s ease;
    }

    input[type="url"]:focus,
    input[type="file"]:focus {
      border-color: #2563eb;
      outline: none;
    }

    /* Specific style for Submit Verification button */
    .submit-btn {
      width: 40%;
      background-color: #2563eb;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
      margin: 0 auto;
      display: block;
    }

    .submit-btn:hover {
      background-color: #1e40af;
    }

    @media (max-width: 600px) {
      .form-container {
        padding: 20px;
      }

      h2 {
        font-size: 20px;
      }

      .submit-btn {
        font-size: 14px;
      }
    }
  </style>
</head>

<body>

  <form action="../controller/upload_documents_controller.php" method="POST" enctype="multipart/form-data" class="form-container" id="verificationForm">
    <h2>Business Verification</h2>
    <input type="hidden" name="center_id" value="<?php echo htmlspecialchars($centerId); ?>">

    <div class="form-group">
      <label for="facebook_page">Facebook Page (optional)</label>
      <input type="url" name="facebook_page" id="facebook_page" placeholder="https://facebook.com/yourpage">
      <small>Provide your official Facebook page URL (if available).</small>
    </div>

    <div class="form-group">
      <label for="business_registration">Business Registration (DTI/SEC)</label>
      <input type="file" name="business_registration" id="business_registration" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <div class="form-group">
      <label for="permits">Permits</label>
      <input type="file" name="permits" id="permits" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <div class="form-group">
      <label for="lto_doh">License to Operate (LTO) - DOH</label>
      <input type="file" name="lto_doh" id="lto_doh" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <div class="form-group">
      <label for="dole_compliance">DOLE Compliance Certificate</label>
      <input type="file" name="dole_compliance" id="dole_compliance" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <div class="form-group">
      <label for="nbi_clearance">NBI / Police Clearance</label>
      <input type="file" name="nbi_clearance" id="nbi_clearance" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <button type="submit" class="submit-btn">Submit Verification</button>
  </form>

  
  <script>
    $(document).ready(function() {
      $('#verificationForm').submit(function(e) {
        e.preventDefault(); // Stop form from submitting normally

        Swal.fire({
          title: 'Submitting...',
          text: 'Your documents are being sent to the admin.',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        const formData = new FormData(this);

        $.ajax({
          url: '../controller/upload_documents_controller.php',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function(response) {
            Swal.close();

            let data;
            try {
              data = typeof response === 'string' ? JSON.parse(response) : response;
            } catch (err) {
              return Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Unexpected server response. Please try again later.',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#d33'
              });
            }

            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: 'Verification Submitted!',
                text: data.message || 'Your documents have been successfully sent to the admin for review.',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#2563eb'
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = '../pages/index.php';
                }
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Submission Failed!',
                text: data.message || 'There was an issue submitting your verification.',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#d33'
              });
            }
          },
          error: function(xhr, status, error) {
            Swal.close();
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Something went wrong while submitting your form.',
              confirmButtonText: 'Okay',
              confirmButtonColor: '#d33'
            });
          }
        });
      });
    });
  </script>

  <?php
    include '../components/footer.php';
    include 'message.php';
  ?>
</body>
</html>
