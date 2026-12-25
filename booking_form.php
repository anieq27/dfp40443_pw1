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

$errors = [];
$courtId = (string) ($_COOKIE['preferred_court'] ?? '');
$date = $startTime = $hours = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courtId = (string) filter_input(INPUT_POST, 'courtId');
    $date = trim((string) filter_input(INPUT_POST, 'date'));
    $startTime = (string) filter_input(INPUT_POST, 'startTime');
    $hours = trim((string) filter_input(INPUT_POST, 'hours'));

    $parsedDate = DateTime::createFromFormat('!Y-m-d', str_replace("\0", '', $date));
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
        $errors[] = 'Choose a valid date, today or later.';
    }
    $isValidStart = filter_var($startTime, FILTER_VALIDATE_REGEXP,
        ['options' => ['regexp' => '/^(0[89]|1\d|2[01]):00$/D']]) !== false;
    if (!$isValidStart) {
        $errors[] = 'Choose a start time from 08:00 to 21:00.';
    }
    $hourCount = filter_var($hours, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
    if ($hourCount === false) {
        $errors[] = 'Enter 1 to 4 full hours.';
    } elseif ($isValidStart && (int) $startTime + $hourCount > 22) {
        $errors[] = 'The booking must end by 22:00.';
    }
    if (!$errors) {
        try {
            (new App\Booking\FeeCalculator($courts))->calculateBookingFee($courtId, $startTime, $hourCount);
            $_SESSION['cart'][] = ['courtId' => $courtId, 'date' => $date,
                'startTime' => $startTime, 'hours' => $hourCount];
            setcookie('preferred_court', $courtId,
                ['expires' => time() + 30 * 86400, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
            header('Location: cart.php');
            exit;
        } catch (InvalidArgumentException $error) {
            logError($error);
            $errors[] = 'Sorry, that booking is not valid. Please check your choices.';
        }
    }
}
$pageTitle = 'Book a court';
require_once __DIR__ . '/includes/header.php';
?>
<?php foreach ($errors as $message): ?>
<div class="alert alert-danger"><?= escapeHtml($message) ?></div>
<?php endforeach; ?>
<form method="post" novalidate>
    <label class="form-label" for="courtId">Court</label>
    <select class="form-select mb-3" id="courtId" name="courtId">
        <?php foreach ($courts as $id => $court): ?>
        <option value="<?= escapeHtml($id) ?>" <?= $id === $courtId ? 'selected' : '' ?>><?= escapeHtml($court['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <label class="form-label" for="date">Date</label>
    <input class="form-control mb-3" type="date" id="date" name="date" value="<?= escapeHtml($date) ?>">
    <label class="form-label" for="startTime">Start time (HH:00)</label>
    <input class="form-control mb-3" id="startTime" name="startTime" placeholder="16:00" value="<?= escapeHtml($startTime) ?>">
    <label class="form-label" for="hours">Hours (1 to 4)</label>
    <input class="form-control mb-3" type="number" id="hours" name="hours" value="<?= escapeHtml($hours) ?>">
    <button class="btn btn-primary">Add booking</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
