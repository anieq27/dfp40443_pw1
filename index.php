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
$pageTitle = 'Courts';
require_once __DIR__ . '/includes/header.php';
?>
<div class="table-responsive">
<table class="table table-striped">
    <tr><th>ID</th><th>Court</th><th>Type</th><th>Normal (RM/hour)</th><th>Peak (RM/hour)</th></tr>
    <?php foreach ($courts as $court): ?>
    <tr>
        <td><?= escapeHtml($court['id']) ?></td>
        <td><?= escapeHtml($court['name']) ?></td>
        <td><?= escapeHtml($court['type']) ?></td>
        <td><?= number_format($court['normalRate'], 2) ?></td>
        <td><?= number_format($court['peakRate'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<p>Peak hours are 17:00 to 22:00. Bookings of 3 hours or more get 10% off.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
