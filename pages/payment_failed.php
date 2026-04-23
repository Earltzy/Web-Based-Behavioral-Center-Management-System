<?php
// This page is shown when the user cancels or fails a PayMongo payment
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Failed</title>
    <link rel="stylesheet" href="your-styles.css"> <!-- Optional -->
</head>
<body>
    <div class="confirmation-container" style="text-align:center; margin-top:50px;">
        <h2 style="color:#D32F2F;">❌ Payment Failed</h2>
        <p>Unfortunately, your payment was not completed.</p>

        <?php if (isset($_GET['reason'])): ?>
            <p><strong>Reason:</strong> <?= htmlspecialchars($_GET['reason']); ?></p>
        <?php else: ?>
            <p>You may have cancelled the transaction or it was declined by your payment provider.</p>
        <?php endif; ?>

        <!-- Retry Button -->
        <a href="http://localhost/BRIGHTFUTURE/pages/center.php" class="btn-retry"
           style="display:inline-block; padding:10px 20px; background:#F44336; color:white;
                  text-decoration:none; border-radius:5px; margin-top:20px;">
            🔄 Try Again
        </a>

        <!-- Home Button -->
        <a href="http://localhost/BRIGHTFUTURE/pages/index.php" class="btn-home"
           style="display:inline-block; padding:10px 20px; background:#757575; color:white;
                  text-decoration:none; border-radius:5px; margin-top:20px;">
            🏠 Back to Home
        </a>
    </div>
</body>
</html>
