<?php
require __DIR__ . '/../includes/config.php';
admin_required();
$timezone = new DateTimeZone('Europe/Paris');
$now = new DateTimeImmutable('now', $timezone);
$tomorrow = $now->modify('tomorrow')->setTime(0, 0);
$requestedDate = trim((string)($_GET['date'] ?? ''));
$customDate = DateTimeImmutable::createFromFormat('!Y-m-d', $requestedDate, $timezone);
$reportDate = ($customDate instanceof DateTimeImmutable && $customDate->format('Y-m-d') === $requestedDate) ? $customDate : $tomorrow;
$isTomorrow = $reportDate->format('Y-m-d') === $tomorrow->format('Y-m-d');
$reportHeading = $isTomorrow ? "Tomorrow's trips" : 'Trips report';
$end = $reportDate->modify('+1 day');
$trips = [];
foreach (read_bookings() as $booking) {
    if (in_array($booking['status'] ?? 'New', ['Cancelled', 'Completed'], true)) {continue;}
    $pickup = booking_pickup_at($booking);
    if ($pickup && $pickup >= $reportDate && $pickup < $end) {$booking['_pickup_at'] = $pickup; $trips[] = $booking;}
}
usort($trips, static function (array $a, array $b): int {return $a['_pickup_at'] <=> $b['_pickup_at'];});
$passengers = array_sum(array_map(static function (array $b): int {return (int)($b['passengers'] ?? 0);}, $trips));
$vehicles = array_sum(array_map(static function (array $b): int {return (int)($b['vehicles_required'] ?? 1);}, $trips));
$unconfirmed = count(array_filter($trips, static function (array $b): bool {return ($b['status'] ?? 'New') !== 'Confirmed';}));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($reportHeading) ?> | <?= e($reportDate->format('d M Y')) ?></title><link rel="icon" type="image/png" href="../assets/images/disneyluxe-paris-transfers.png"><link rel="stylesheet" href="../assets/css/admin-print.css?v=3"><style>.standalone-filter{display:flex;align-items:center;gap:8px;width:min(1120px,calc(100% - 30px));margin:18px auto 0;padding:12px 16px;background:#071b2f;color:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(7,27,47,.14)}.standalone-filter label{font-size:11px;font-weight:700}.standalone-filter input{border:0;border-radius:5px;padding:9px 10px;color:#17354c}.standalone-filter button,.standalone-filter a{border:0;border-radius:5px;padding:9px 12px;background:#d9b775;color:#071b2f;font-weight:700;font-size:11px;cursor:pointer;text-decoration:none}.standalone-filter a{background:rgba(255,255,255,.14);color:#fff}@media print{.standalone-filter{display:none}}@media(max-width:700px){.standalone-filter{width:calc(100% - 20px);flex-wrap:wrap}.standalone-filter input{flex:1;min-width:140px}}</style></head><body>
<form class="report-filter standalone-filter" method="get"><label for="reportDate">Report date</label><input type="date" id="reportDate" name="date" value="<?= e($reportDate->format('Y-m-d')) ?>" required><button type="submit">View date</button><a href="tomorrow-report.php">Tomorrow</a></form>
<div class="print-actions"><a href="dashboard.php">← Dashboard</a><button onclick="window.print()">Print / Save as PDF</button></div>
<main class="print-page report-page"><header><img src="../assets/images/disneyluxe-paris-transfers.png" alt="DISNEYLUXE PARIS TRANSFERS"><div><p>EVENING OPERATIONS REPORT</p><h1><?= e($reportHeading) ?></h1><span><?= $isTomorrow ? 'Prepared for drivers and operations' : 'Selected date details for drivers and operations' ?></span></div><strong><?= e($reportDate->format('D, d M Y')) ?><small><?= count($trips) ?> trips</small></strong></header>
<section class="report-summary"><span><small>Trips</small><b><?= count($trips) ?></b></span><span><small>Passengers</small><b><?= $passengers ?></b></span><span><small>Vehicles</small><b><?= $vehicles ?></b></span><span><small>Unconfirmed</small><b><?= $unconfirmed ?></b></span></section>
<?php if (!$trips): ?><div class="no-trips">No active trips scheduled for tomorrow.</div><?php else: ?><section class="report-list"><?php foreach ($trips as $index => $trip): ?><article><div class="report-time"><small>TRIP <?= $index + 1 ?></small><strong><?= e($trip['_pickup_at']->format('H:i')) ?></strong><span><?= e($trip['status'] ?? 'New') ?></span></div><div class="report-route"><b><?= e($trip['pickup_location']) ?> → <?= e($trip['dropoff_location']) ?></b><span><?= e($trip['pickup_country']) ?> → <?= e($trip['dropoff_country']) ?></span><small><?= e(booking_service_label($trip)) ?></small></div><div class="report-guest"><b><?= e($trip['first_name'] . ' ' . $trip['last_name']) ?></b><span><?= e($trip['phone']) ?></span><small><?= e($trip['passengers']) ?> passengers · <?= e($trip['luggage']) ?> bags</small></div><div class="report-ride"><b><?= e($trip['vehicle']) ?></b><span><?= e(($trip['arrival_number'] ?? '') ?: 'No flight/train number') ?></span><small><?= e($trip['child_seats'] ?: 'No child seats') ?></small></div><div class="report-links"><a href="view.php?id=<?= urlencode($trip['id']) ?>">Open</a><a href="trip-sheet.php?id=<?= urlencode($trip['id']) ?>">Trip sheet</a><a href="<?= e(booking_customer_whatsapp_url($trip, 'reminder')) ?>" target="_blank">Remind</a></div></article><?php endforeach; ?></section><?php endif; ?>
<footer>DISNEYLUXE PARIS TRANSFERS · <?= e(WHATSAPP_DISPLAY) ?> · Generated <?= e($now->format('d M Y, H:i')) ?> Europe/Paris</footer></main></body></html>
