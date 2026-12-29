<?php
require __DIR__ . '/../includes/config.php';
admin_required();
$items = read_bookings();
$booking = null;
foreach ($items as $item) {if (($item['id'] ?? '') === ($_GET['id'] ?? '')) {$booking = $item; break;}}
if (!$booking) {http_response_code(404); exit('Booking not found.');}
$confirmationWa = booking_customer_whatsapp_url($booking, 'confirmation');
$reminderWa = booking_customer_whatsapp_url($booking, 'reminder');
$pickup = booking_pickup_at($booking);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($booking['id']) ?> | Admin</title><link rel="icon" type="image/png" href="../assets/images/disneyluxe-paris-transfers.png"><link rel="stylesheet" href="../assets/css/admin.css?v=3"></head><body>
<aside><a class="admin-brand" href="dashboard.php"><img src="../assets/images/disneyluxe-paris-transfers.png" width="72" alt=""><span><b>DISNEYLUXE PARIS TRANSFERS</b><small>Operations desk</small></span></a><nav><a class="active" href="dashboard.php">← All bookings</a><a href="tomorrow-report.php">☷ Tomorrow report</a></nav><a class="logout" href="logout.php">Sign out</a></aside>
<main class="admin-main"><header><div><p>Booking detail</p><h1><?= e($booking['id']) ?></h1></div><span class="badge <?= strtolower(e($booking['status'])) ?>"><?= e($booking['status']) ?></span></header>
<?php if (isset($_GET['confirmed'])): ?><div class="message-ready"><div><strong>✓ Booking confirmed</strong><span>The customer message is ready. Review it in WhatsApp and press Send.</span></div><a class="admin-button green" href="<?= e($confirmationWa) ?>" target="_blank" rel="noopener">Open confirmation in WhatsApp</a></div><?php endif; ?>
<div class="action-strip"><a class="admin-button green" href="<?= e($confirmationWa) ?>" target="_blank" rel="noopener">Send confirmation</a><a class="admin-button amber" href="<?= e($reminderWa) ?>" target="_blank" rel="noopener">Send trip reminder</a><a class="admin-button dark" href="trip-sheet.php?id=<?= urlencode($booking['id']) ?>" target="_blank">Print / Save PDF</a></div>
<div class="detail-grid"><section class="panel detail"><h2>Journey</h2><dl>
<dt>Route</dt><dd><?= e($booking['pickup_location']) ?>, <?= e($booking['pickup_country']) ?><b> → </b><?= e($booking['dropoff_location']) ?>, <?= e($booking['dropoff_country']) ?></dd>
<dt>Places / hotels</dt><dd><?= e($booking['pickup_place'] ?? '') ?> / <?= e($booking['pickup_hotel'] ?? '') ?> / <?= e($booking['pickup_address'] ?? '') ?><b> → </b><?= e($booking['dropoff_place'] ?? '') ?> / <?= e($booking['dropoff_hotel'] ?? '') ?> / <?= e($booking['dropoff_address'] ?? '') ?></dd>
<dt>Pickup</dt><dd><?= e($pickup ? $pickup->format('D, d M Y \a\t H:i') : ($booking['pickup_date'] . ' at ' . $booking['pickup_time'])) ?> <b class="time-warning"><?= e(booking_time_to_go($booking)) ?></b></dd>
<dt>Journey type</dt><dd><?= e($booking['journey_type']) ?><?= !empty($booking['return_date']) ? ' — return ' . e($booking['return_date']) . ' ' . e($booking['return_time']) : '' ?></dd>
<?php if (($booking['journey_type'] ?? '') === 'Round trip'): ?><dt>Return route / hotels</dt><dd><?= e($booking['return_pickup_location'] ?? '') ?> <?= e($booking['return_pickup_hotel'] ?? '') ?> <?= e($booking['return_pickup_address'] ?? '') ?> → <?= e($booking['return_dropoff_location'] ?? '') ?> <?= e($booking['return_dropoff_hotel'] ?? '') ?> <?= e($booking['return_dropoff_address'] ?? '') ?></dd><?php endif; ?>
<dt>Reservation type</dt><dd><?= e($booking['reservation_mode'] ?? 'Not supplied') ?></dd>
<dt>Service</dt><dd><?= e(booking_service_label($booking)) ?></dd>
<dt>Vehicle</dt><dd><?= e($booking['vehicle']) ?></dd>
<dt>Vehicles / split</dt><dd><?= e($booking['vehicles_required'] ?? '1') ?> / <?= e($booking['passenger_distribution'] ?? $booking['passengers']) ?></dd>
<dt>Passengers / bags</dt><dd><?= e($booking['passengers']) ?> / <?= e($booking['luggage']) ?> total (hand <?= e($booking['hand_luggage'] ?? '0') ?>, small <?= e($booking['small_luggage'] ?? '0') ?>, large <?= e($booking['large_luggage'] ?? '0') ?>)</dd>
<dt>Adults / children / babies</dt><dd><?= e($booking['adults'] ?? '0') ?> / <?= e($booking['children'] ?? '0') ?> / <?= e($booking['babies'] ?? '0') ?></dd>
<dt>Wheelchairs</dt><dd><?= e($booking['wheelchairs'] ?? '0') ?></dd>
<dt>Estimate</dt><dd><?= (float)$booking['estimated_fare'] > 0 ? '€' . e($booking['estimated_fare']) : 'Custom quote' ?></dd>
<dt>Arrival flight / train</dt><dd><?= e($booking['arrival_number'] ?: 'Not supplied') ?></dd>
<dt>Departure flight / train</dt><dd><?= e($booking['departure_number'] ?: 'Not supplied') ?></dd>
<dt>Child seats</dt><dd><?= e($booking['child_seats'] ?: 'None') ?></dd>
<dt>Payment</dt><dd><?= e($booking['payment_method'] ?: 'Not supplied') ?></dd>
<dt>Notes</dt><dd><?= nl2br(e($booking['notes'] ?: 'None')) ?></dd>
</dl></section><section><div class="panel detail"><h2>Passenger</h2><dl><dt>Name</dt><dd><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></dd><dt>Phone</dt><dd><a href="tel:<?= e($booking['phone']) ?>"><?= e($booking['phone']) ?></a></dd><dt>Email</dt><dd><a href="mailto:<?= e($booking['email']) ?>"><?= e($booking['email']) ?></a></dd><dt>Submitted</dt><dd><?= e(date('d M Y, H:i', strtotime($booking['created_at']))) ?></dd></dl></div>
<?php if (($booking['status'] ?? 'New') !== 'Confirmed'): ?><form class="panel confirm-form" action="update.php" method="post"><h2>Confirm this booking</h2><p>Save as confirmed, then prepare the complete customer WhatsApp message.</p><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($booking['id']) ?>"><input type="hidden" name="status" value="Confirmed"><input type="hidden" name="action" value="confirm_message"><button class="admin-button green">Confirm &amp; prepare message</button></form><?php endif; ?>
<form class="panel status-form" action="update.php" method="post"><h2>Update status</h2><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($booking['id']) ?>"><select name="status"><?php foreach (['New','Confirmed','Completed','Cancelled'] as $s): ?><option <?= $booking['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="admin-button">Save status</button></form></section></div>
</main></body></html>
