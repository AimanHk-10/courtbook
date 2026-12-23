<?php
/*
 * Full Name: MUHAMMAD AIMAN HAKIM BIN HOSMAN
 * Student Reg. Number: 18DIT25F1010
 * Class: DIT4E
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';
$calculator = new App\Booking\FeeCalculator($courts);
$errors = [];
$booking = [
    'courtId' => $_COOKIE['preferred_court'] ?? '',
    'bookingDate' => '',
    'startTime' => '08:00',
    'hours' => '1'
];
$fee = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking['courtId'] = trim((string)($_POST['courtId'] ?? ''));
    $booking['bookingDate'] = trim((string)($_POST['bookingDate'] ?? ''));
    $booking['startTime'] = trim((string)($_POST['startTime'] ?? ''));
    $booking['hours'] = trim((string)($_POST['hours'] ?? ''));

    $datePattern = '/^\d{4}-\d{2}-\d{2}$/';
    $timePattern = '/^(08|09|10|11|12|13|14|15|16|17|18|19|20|21):00$/';

    $validDateFormat = filter_var($booking['bookingDate'], FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => $datePattern]
    ]);
    $validTimeFormat = filter_var($booking['startTime'], FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => $timePattern]
    ]);
    $validHours = filter_var($booking['hours'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4]
    ]);

    if ($validDateFormat === false) {
        $errors[] = 'Please enter a valid booking date.';
    } else {
        $dateObject = DateTime::createFromFormat('!Y-m-d', $booking['bookingDate']);
        $dateErrors = DateTime::getLastErrors();
        if (!$dateObject || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
            $errors[] = 'The booking date is not a valid calendar date.';
        } elseif ($booking['bookingDate'] < date('Y-m-d')) {
            $errors[] = 'The booking date cannot be in the past.';
        }
    }

    if ($validTimeFormat === false) {
        $errors[] = 'Choose a starting time from 08:00 to 21:00 (full-hour slots only).';
    }
    if ($validHours === false) {
        $errors[] = 'Booking duration must be between 1 and 4 hours.';
    }

    if (!$errors) {
        try {
            $fee = $calculator->calculateBookingFee(
                $booking['courtId'],
                $booking['startTime'],
                (int)$validHours
            );

            setcookie('preferred_court', $booking['courtId'], [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            $_SESSION['cart'][] = [
                'courtId' => $booking['courtId'],
                'courtName' => $courts[$booking['courtId']]['name'],
                'bookingDate' => $booking['bookingDate'],
                'startTime' => $booking['startTime'],
                'hours' => (int)$validHours,
                'fee' => $fee
            ];
            header('Location: cart.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
            error_log(date('[Y-m-d H:i:s] ') . $exception->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/app.log');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4" style="max-width: 700px;">
    <h1 class="h3 mb-3">Make a Court Booking</h1>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($fee !== null): ?>
        <div class="alert alert-success">Estimated fee: RM<?= number_format($fee, 2) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label" for="courtId">Court</label>
            <select class="form-select" id="courtId" name="courtId" required>
                <option value="">Select a court</option>
                <?php foreach ($courts as $id => $court): ?>
                    <option value="<?= htmlspecialchars($id) ?>" <?= $booking['courtId'] === $id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($court['name']) ?> (<?= htmlspecialchars($court['type']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="bookingDate">Booking Date</label>
            <input class="form-control" type="date" id="bookingDate" name="bookingDate"
                   min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($booking['bookingDate']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="startTime">Start Time</label>
            <select class="form-select" id="startTime" name="startTime" required>
                <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                    <?php $time = sprintf('%02d:00', $hour); ?>
                    <option value="<?= $time ?>" <?= $booking['startTime'] === $time ? 'selected' : '' ?>><?= $time ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="hours">Duration (hours)</label>
            <select class="form-select" id="hours" name="hours" required>
                <?php for ($hour = 1; $hour <= 4; $hour++): ?>
                    <option value="<?= $hour ?>" <?= $booking['hours'] === (string)$hour ? 'selected' : '' ?>><?= $hour ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <p class="text-muted">Bookings start from 08:00 and must finish by 22:00. Peak rate applies from 17:00 to 22:00.</p>
        <button class="btn btn-primary" type="submit">Add to Cart</button>
        <a class="btn btn-outline-secondary" href="index.php">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
