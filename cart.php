<?php
/*
 * Full Name: [MUHAMMAD ANIEQ ASYRANI BIN NAZRI]
 * Student Reg. Number: [18DIT25F1065]
 * Class: [DIT4E]
 * Track & Group: [SW4G3]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = filter_input(INPUT_POST, 'index', FILTER_VALIDATE_INT);
    if (is_int($index)) {
        unset($_SESSION['cart'][$index]);
    }
    header('Location: cart.php');
    exit;
}
$calculator = new App\Booking\FeeCalculator($courts);
$totalFee = 0.0;
$pageTitle = 'Cart';
require_once __DIR__ . '/includes/header.php';
?>
<?php if (empty($_SESSION['cart'])): ?>
<p>Your cart is empty. <a href="booking_form.php">Book a court</a>.</p>
<?php else: ?>
<div class="table-responsive">
<table class="table">
    <tr><th>Court</th><th>Date</th><th>Start</th><th>Hours</th><th>Fee (RM)</th><th></th></tr>
    <?php foreach ($_SESSION['cart'] as $index => $booking): ?>
    <?php
    try {
        $fee = $calculator->calculateBookingFee($booking['courtId'], $booking['startTime'], $booking['hours']);
    } catch (InvalidArgumentException $error) {
        logError($error);
        echo '<tr><td colspan="6">This booking could not be calculated.</td></tr>';
        continue;
    }
    $totalFee += $fee;
    ?>
    <tr>
        <td><?= escapeHtml($courts[$booking['courtId']]['name']) ?></td>
        <td><?= escapeHtml($booking['date']) ?></td>
        <td><?= escapeHtml($booking['startTime']) ?></td>
        <td><?= (int) $booking['hours'] ?></td>
        <td><?= number_format($fee, 2) ?></td>
        <td><form method="post"><button class="btn btn-sm btn-danger" name="index" value="<?= (int) $index ?>">Remove</button></form></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<p class="h5">Total: RM<?= number_format($totalFee, 2) ?></p>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
