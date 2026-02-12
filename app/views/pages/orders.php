<?php
// ================= CONFIG =================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================= AUTH CHECK =================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Placed Orders</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<!-- ================= PLACED ORDERS ================= -->
<section class="placed-orders">

    <h1 class="title">Placed Orders</h1>

    <div class="box-container">
        <?php
        $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
        $select_orders->execute([$user_id]);

        if ($select_orders->rowCount() > 0) {
            while ($order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
        ?>
        <div class="box">
            <p>Placed on: <span><?= htmlspecialchars($order['placed_on']); ?></span></p>
            <p>Name: <span><?= htmlspecialchars($order['name']); ?></span></p>
            <p>Number: <span><?= htmlspecialchars($order['number']); ?></span></p>
            <p>Email: <span><?= htmlspecialchars($order['email']); ?></span></p>
            <p>Address: <span><?= htmlspecialchars($order['address']); ?></span></p>
            <p>Payment Method: <span><?= htmlspecialchars($order['method']); ?></span></p>
            <p>Your Orders: <span><?= htmlspecialchars($order['total_products']); ?></span></p>
            <p>Total Price: <span>Rs.<?= number_format($order['total_price'], 2); ?></span></p>
            <p>Payment Status: 
                <span style="color:<?= ($order['payment_status'] == 'pending') ? 'red' : 'green'; ?>">
                    <?= htmlspecialchars($order['payment_status']); ?>
                </span>
            </p>
        </div>
        <?php
            }
        } else {
            echo '<p class="empty">No orders placed yet!</p>';
        }
        ?>
    </div>

</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<!-- Custom JS -->
<script src="/grocery_store/public/js/script.js"></script>

</body>
</html>

