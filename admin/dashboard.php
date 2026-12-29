<?php
require __DIR__ . '/../includes/config.php';
admin_required();
$all = read_bookings();
$status = $_GET['status'] ?? 'All';
$bookings = $status === 'All' ? $all : array_values(array_filter($all, static function (array $b) use ($status): bool {return ($b['status'] ?? 'New') === $status;}));
$counts = ['All' => count($all), 'New' => 0, 'Confirmed' => 0, 'Completed' => 0, 'Cancelled' => 0];
foreach ($all as $booking) {$s = $booking['status'] ?? 'New'; if (isset($counts[$s])) {$counts[$s]++;}}
$timezone = new DateTimeZone('Europe/Paris');
$now = new DateTimeImmutable('now', $timezone);
$tomorrowStart = $now->modify('tomorrow')->setTime(0, 0);
$tomorrowEnd = $tomorrowStart->modify('+1 day');
$attentionTrips = [];
$tomorrowTrips = [];
foreach ($all as $booking) {
    if (in_array($booking['status'] ?? 'New', ['Cancelled', 'Completed'], true)) {continue;}
    $pickup = booking_pickup_at($booking);
    if (!$pickup) {continue;}
    $seconds = $pickup->getTimestamp() - $now->getTimestamp();
    if ($seconds >= -21600 && $seconds <= 86400) {$booking['_pickup_at'] = $pickup; $booking['_seconds'] = $seconds; $attentionTrips[] = $booking;}
    if ($pickup >= $tomorrowStart && $pickup < $tomorrowEnd) {$booking['_pickup_at'] = $pickup; $tomorrowTrips[] = $booking;}
}
usort($attentionTrips, static function (array $a, array $b): int {return $a['_pickup_at'] <=> $b['_pickup_at'];});
usort($tomorrowTrips, static function (array $a, array $b): int {return $a['_pickup_at'] <=> $b['_pickup_at'];});
$closeCount = count(array_filter($attentionTrips, static function (array $b): bool {return $b['_seconds'] >= 0 && $b['_seconds'] <= 21600;}));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="refresh" content="60"><title>Bookings | Admin</title><link rel="icon" type="image/png" href="../assets/images/disneyluxe-paris-transfers.png"><link rel="stylesheet" href="../assets/css/admin.css?v=3"></head><body>
<aside><a class="admin-brand" href="dashboard.php"><img src="../assets/images/disneyluxe-paris-transfers.png" width="72" alt=""><span><b>DISNEYLUXE PARIS TRANSFERS</b><small>Operations desk</small></span></a><nav><a class="active" href="dashboard.php">▦ Bookings</a><a href="tomorrow-report.php">☷ Tomorrow report</a><a href="../index.php" target="_blank">↗ View website</a></nav><a class="logout" href="logout.php">Sign out</a></aside>
<main class="admin-main"><header><div><p>Operations overview</p><h1>Transfer bookings</h1></div><span><?= e($now->format('D, d M Y · H:i')) ?> Paris</span></header>
<?php if ($closeCount > 0): ?><div class="urgent-banner"><strong>⚠ <?= $closeCount ?> trip<?= $closeCount === 1 ? '' : 's' ?> departing within 6 hours</strong><span>Review the details and send the customer reminder now.</span></div><?php endif; ?>
<section class="stats"><?php foreach ($counts as $label => $count): ?><a href="?status=<?= urlencode($label) ?>" class="<?= $status === $label ? 'selected' : '' ?>"><small><?= e($label) ?></small><strong><?= $count ?></strong></a><?php endforeach; ?></section>

<section class="ops-section"><div class="ops-heading"><div><p>Live alerts · refreshes every minute</p><h2>Trips needing attention</h2><span>Overdue by up to 6 hours or departing in the next 24 hours.</span></div><b class="count-pill"><?= count($attentionTrips) ?></b></div>
<?php if (!$attentionTrips): ?><div class="panel empty compact">No trips need immediate attention.</div><?php else: ?><div class="alert-list">
<?php foreach ($attentionTrips as $trip): $isClose = $trip['_seconds'] >= 0 && $trip['_seconds'] <= 21600; $isOverdue = $trip['_seconds'] < 0; ?>
<article class="trip-alert <?= $isClose ? 'critical' : ($isOverdue ? 'overdue' : '') ?>"><div class="trip-time"><strong><?= e($trip['_pickup_at']->format('H:i')) ?></strong><span><?= e(booking_time_to_go($trip, $now)) ?></span></div><div class="trip-main"><b><?= e(($trip['first_name'] ?? '') . ' ' . ($trip['last_name'] ?? '')) ?></b><span><?= e($trip['pickup_location'] ?? '') ?> → <?= e($trip['dropoff_location'] ?? '') ?></span><small><?= e($trip['passengers'] ?? '0') ?> passengers · <?= e($trip['vehicle'] ?? '') ?> · <?= e(($trip['arrival_number'] ?? '') ?: 'No flight/train number') ?></small></div><div class="trip-actions"><a class="mini-button" href="view.php?id=<?= urlencode($trip['id']) ?>">Open</a><a class="mini-button green" href="<?= e(booking_customer_whatsapp_url($trip, 'reminder')) ?>" target="_blank" rel="noopener">Send reminder</a><a class="mini-button pale" href="trip-sheet.php?id=<?= urlencode($trip['id']) ?>" target="_blank">Print / PDF</a></div></article>
<?php endforeach; ?></div><?php endif; ?></section>

<section class="ops-section"><div class="ops-heading"><div><p>Evening checklist</p><h2>Tomorrow's trips</h2><span><?= e($tomorrowStart->format('l, d F Y')) ?></span></div><a class="admin-button report-button" href="tomorrow-report.php">Open report / PDF</a></div>
<?php if (!$tomorrowTrips): ?><div class="panel empty compact">No active trips scheduled for tomorrow.</div><?php else: ?><div class="tomorrow-grid"><?php foreach ($tomorrowTrips as $trip): ?><a class="tomorrow-card" href="view.php?id=<?= urlencode($trip['id']) ?>"><strong><?= e($trip['_pickup_at']->format('H:i')) ?></strong><b><?= e(($trip['first_name'] ?? '') . ' ' . ($trip['last_name'] ?? '')) ?></b><span><?= e($trip['pickup_location'] ?? '') ?> → <?= e($trip['dropoff_location'] ?? '') ?></span><small><?= e($trip['status'] ?? 'New') ?> · <?= e($trip['passengers'] ?? '0') ?> passengers</small></a><?php endforeach; ?></div><?php endif; ?></section>

<section class="panel bookings-panel"><div class="panel-head"><div><h2><?= e($status) ?> bookings</h2><p><?= count($bookings) ?> request<?= count($bookings) === 1 ? '' : 's' ?></p></div></div><?php if (!$bookings): ?><div class="empty">No bookings in this view yet.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Reference / guest</th><th>Journey</th><th>Schedule</th><th>Ride</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($bookings as $b): ?><tr><td><strong><?= e($b['id']) ?></strong><span><?= e(($b['first_name'] ?? '') . ' ' . ($b['last_name'] ?? '')) ?></span><a href="tel:<?= e($b['phone'] ?? '') ?>"><?= e($b['phone'] ?? '') ?></a></td><td><b><?= e($b['pickup_location'] ?? '') ?></b><i>↓</i><b><?= e($b['dropoff_location'] ?? '') ?></b><span><?= e(($b['pickup_country'] ?? '') . ' → ' . ($b['dropoff_country'] ?? '')) ?></span></td><td><?= e($b['pickup_date'] ?? '') ?><span><?= e($b['pickup_time'] ?? '') ?> · <?= e($b['journey_type'] ?? '') ?></span></td><td><?= e($b['vehicle'] ?? '') ?><span><?= e($b['passengers'] ?? '') ?> guests · <?= e($b['luggage'] ?? '') ?> bags</span><strong>€<?= e($b['estimated_fare'] ?? '0') ?> est.</strong></td><td><span class="badge <?= strtolower(e($b['status'] ?? 'New')) ?>"><?= e($b['status'] ?? 'New') ?></span></td><td><a class="view" href="view.php?id=<?= urlencode($b['id']) ?>">View →</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
</main></body></html>
