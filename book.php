<?php
require __DIR__ . '/includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php#book'); exit; }
verify_csrf();

$required = ['journey_type','transfer_service','pickup_country','pickup_location','dropoff_country','dropoff_location','pickup_date','pickup_time','arrival_number','passengers','vehicle','first_name','last_name','phone','email'];
foreach ($required as $field) {
    if (trim((string)($_POST[$field] ?? '')) === '') { http_response_code(422); exit('Please complete all required booking fields.'); }
}
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) { http_response_code(422); exit('Please enter a valid email address.'); }
$pickupAt = strtotime($_POST['pickup_date'] . ' ' . $_POST['pickup_time']);
if (!$pickupAt || $pickupAt < time()) { http_response_code(422); exit('Pickup must be a future date and time.'); }

$clean = static function (string $key): string {
    return trim(strip_tags((string)($_POST[$key] ?? '')));
};
$allowedCountries = ['France','Belgium','Italy','Ireland','Spain','Switzerland','Germany','Netherlands','Luxembourg','United Kingdom','Austria','Portugal','Other Europe'];
$pickupCountry = $clean('pickup_country');
$dropoffCountry = $clean('dropoff_country');
if (!in_array($pickupCountry, $allowedCountries, true) || !in_array($dropoffCountry, $allowedCountries, true)) {
    http_response_code(422);
    exit('Please select valid pickup and destination countries.');
}
$service = $clean('transfer_service');
$adultCount = max(0, min(24, (int)$clean('adults')));
$childCount = max(0, min(11, (int)$clean('children')));
$babyCount = max(0, min(6, (int)$clean('babies')));
$childSeatSummary = trim(($childCount ? $childCount . ' booster seat(s)' : '') . ($babyCount ? ($childCount ? ' + ' : '') . $babyCount . ' baby seat(s)' : '')) ?: 'None requested';
$passengerCount = max(1, min(24, $adultCount + $childCount + $babyCount));
$handLuggage = max(0, min(10, (int)$clean('hand_luggage')));
$smallLuggage = 0;
$largeLuggage = max(0, min(10, (int)$clean('large_luggage')));
$luggageTotal = $handLuggage + $smallLuggage + $largeLuggage;
$vehicleCount = (int)ceil($passengerCount / 8);
$baseGroupSize = intdiv($passengerCount, $vehicleCount);
$extraPassengers = $passengerCount % $vehicleCount;
$passengerDistribution = [];
for ($i = 0; $i < $vehicleCount; $i++) {
    $passengerDistribution[] = $baseGroupSize + ($i < $extraPassengers ? 1 : 0);
}
$priceMap = [
    'custom' => 0,
    'cdg-disney' => [80,80,80,85,90,95,95,100],
    'orly-disney' => [100,100,100,105,110,115,115,120],
    'bva-disney' => [160,160,160,165,170,175,175,180],
    'city-4' => 230, 'city-8' => 455, 'night-4' => 255,
];
$estimatedFare = 0;
if (isset($priceMap[$service])) {
    if (is_array($priceMap[$service])) {
        foreach ($passengerDistribution as $groupSize) {
            $estimatedFare += $priceMap[$service][$groupSize - 1];
        }
    } elseif ($service === 'custom') {
        $vehicleBase = $vehicleCount > 1 ? 125 : 95;
        $estimatedFare = $vehicleBase * $vehicleCount;
    } else {
        $estimatedFare = $priceMap[$service] * $vehicleCount;
    }
    $ways = $clean('journey_type') === 'Round trip' ? 2 : 1;
    $estimatedFare *= $ways;
    if ($clean('payment_method') === 'Card to driver') {
        $estimatedFare += 5 * $ways;
    }
    $isNightTime = static function (string $time): bool {
        $hour = (int)substr($time, 0, 2);
        return $time !== '' && ($hour >= 22 || $hour < 6);
    };
    $nightJourneys = ($isNightTime($clean('pickup_time')) ? 1 : 0) + ($clean('journey_type') === 'Round trip' && $isNightTime($clean('return_time')) ? 1 : 0);
    $estimatedFare += $nightJourneys * 15;
}
$selectedVehicle = $vehicleCount > 1 ? $vehicleCount . ' Comfort Vans' : $clean('vehicle');
$booking = [
    'id' => 'DCG-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)),
    'created_at' => date('c'), 'status' => 'New',
    'journey_type' => $clean('journey_type'), 'reservation_mode' => $clean('reservation_mode'), 'transfer_service' => $clean('transfer_service'), 'pickup_country' => $pickupCountry,
    'pickup_location' => $clean('pickup_location'), 'pickup_place' => $clean('pickup_place'), 'pickup_hotel' => $clean('pickup_hotel'), 'pickup_address' => $clean('pickup_address'), 'dropoff_country' => $dropoffCountry,
    'dropoff_location' => $clean('dropoff_location'), 'dropoff_place' => $clean('dropoff_place'), 'dropoff_hotel' => $clean('dropoff_hotel'), 'dropoff_address' => $clean('dropoff_address'), 'pickup_date' => $clean('pickup_date'),
    'pickup_time' => $clean('pickup_time'), 'return_pickup_location' => $clean('return_pickup_location'), 'return_dropoff_location' => $clean('return_dropoff_location'), 'return_date' => $clean('return_date'), 'return_time' => $clean('return_time'), 'return_number' => $clean('return_number'), 'return_details' => $clean('return_details'),
    'return_pickup_hotel' => $clean('return_pickup_hotel'), 'return_pickup_address' => $clean('return_pickup_address'), 'return_dropoff_hotel' => $clean('return_dropoff_hotel'), 'return_dropoff_address' => $clean('return_dropoff_address'),
    'passengers' => (string)$passengerCount, 'adults' => $clean('adults'), 'children' => $clean('children'), 'babies' => $clean('babies'), 'luggage' => (string)$luggageTotal, 'hand_luggage' => (string)$handLuggage, 'small_luggage' => (string)$smallLuggage, 'large_luggage' => (string)$largeLuggage, 'luggage_type' => $clean('luggage_type'), 'wheelchairs' => $clean('wheelchairs'), 'vehicle' => $selectedVehicle,
    'vehicles_required' => $vehicleCount, 'passenger_distribution' => implode(' + ', $passengerDistribution),
    'arrival_number' => $clean('arrival_number'), 'coming_from' => $clean('coming_from'), 'departure_number' => $clean('departure_number'),
    'child_seats' => $childSeatSummary, 'payment_method' => $clean('payment_method'), 'notes' => $clean('notes'),
    'estimated_fare' => $estimatedFare,
    'first_name' => $clean('first_name'), 'last_name' => $clean('last_name'),
    'phone' => $clean('phone'), 'email' => $clean('email'),
];
save_booking($booking);
$serviceLabels = [
    'custom' => 'Custom private transfer',
    'cdg-disney' => 'CDG Airport to/from Disneyland area',
    'orly-disney' => 'Orly Airport to/from Disneyland area',
    'bva-disney' => 'Beauvais Airport to/from Disneyland area',
    'city-4' => 'City highlights tour - 4 hours',
    'city-8' => 'City highlights tour - 8 hours',
    'night-4' => 'City night tour - 4 hours',
    'hourly' => 'Hourly chauffeur hire',
    'long-distance' => 'Long-distance European transfer',
    'group' => 'Group transfer',
];
$displayValue = static function (string $value, string $fallback = 'Not provided'): string {
    return $value !== '' ? $value : $fallback;
};
$fareText = $booking['estimated_fare'] > 0 ? '€' . $booking['estimated_fare'] : 'Custom quote';
$lines = [
    '*NEW TRANSFER BOOKING*',
    'Reference: ' . $booking['id'],
    '',
    '*PASSENGER*',
    'Name: ' . $booking['first_name'] . ' ' . $booking['last_name'],
    'Phone: ' . $booking['phone'],
    'Email: ' . $booking['email'],
    '',
    '*JOURNEY*',
    'Type: ' . $booking['journey_type'],
    'Reservation type: ' . $displayValue($booking['reservation_mode']),
    'Service: ' . ($serviceLabels[$booking['transfer_service']] ?? $booking['transfer_service']),
    'From: ' . $booking['pickup_location'] . ', ' . $booking['pickup_country'],
    'Pickup place: ' . $displayValue($booking['pickup_place']),
    'Pickup hotel/address: ' . $displayValue($booking['pickup_hotel']) . ' / ' . $displayValue($booking['pickup_address']),
    'To: ' . $booking['dropoff_location'] . ', ' . $booking['dropoff_country'],
    'Drop-off place: ' . $displayValue($booking['dropoff_place']),
    'Drop-off hotel/address: ' . $displayValue($booking['dropoff_hotel']) . ' / ' . $displayValue($booking['dropoff_address']),
    'Pickup: ' . $booking['pickup_date'] . ' at ' . $booking['pickup_time'],
    'Return: ' . $returnSchedule,
    'Return route: ' . $displayValue($booking['return_pickup_location']) . ' → ' . $displayValue($booking['return_dropoff_location']),
    'Return flight/train: ' . $displayValue($booking['return_number']),
    'Return pickup details: ' . $displayValue($booking['return_details']),
    'Arrival flight/train: ' . $displayValue($booking['arrival_number']),
    'Coming from: ' . $displayValue($booking['coming_from']),
    'Departure flight/train: ' . $displayValue($booking['departure_number']),
    '',
    '*RIDE DETAILS*',
    'Passengers: ' . $booking['passengers'],
    'Adults / children / babies: ' . $booking['adults'] . ' / ' . $booking['children'] . ' / ' . $booking['babies'],
    'Vehicles required: ' . $booking['vehicles_required'] . ($booking['vehicles_required'] === 1 ? ' vehicle' : ' vans'),
    'Passenger split: ' . $booking['passenger_distribution'],
    'Luggage: ' . $booking['luggage'] . ' total - hand ' . $booking['hand_luggage'] . ', large ' . $booking['large_luggage'],
    'Wheelchairs: ' . $displayValue($booking['wheelchairs'], '0'),
    'Vehicle: ' . $booking['vehicle'],
    'Child seats: ' . $displayValue($booking['child_seats'], 'None requested'),
    'Payment: ' . $displayValue($booking['payment_method']),
    'Estimated fare: ' . $fareText,
    '',
    '*NOTES*',
    $displayValue($booking['notes'], 'No additional notes'),
];
$lines = array_values(array_filter($lines, static function (string $line): bool {
    foreach (['Pickup place:', 'Pickup hotel/address:', 'Drop-off place:', 'Drop-off hotel/address:', 'Return:', 'Return route:', 'Return flight/train:', 'Return pickup details:', 'Arrival flight/train:', 'Coming from:', 'Departure flight/train:', '*NOTES*', 'No additional notes'] as $prefix) {
        if (strpos($line, $prefix) === 0) {
            return false;
        }
    }
    return strpos($line, 'Not provided') === false && strpos($line, 'Not applicable') === false && strpos($line, 'None requested') === false;
}));
$journeyExtras = [];
$addIfPresent = static function (array &$target, string $label, string $value): void {
    if (trim($value) !== '') {
        $target[] = $label . $value;
    }
};
$addIfPresent($journeyExtras, 'Pickup place: ', $booking['pickup_place']);
$addIfPresent($journeyExtras, 'Pickup hotel: ', $booking['pickup_hotel']);
$addIfPresent($journeyExtras, 'Pickup address: ', $booking['pickup_address']);
$addIfPresent($journeyExtras, 'Drop-off place: ', $booking['dropoff_place']);
$addIfPresent($journeyExtras, 'Drop-off hotel: ', $booking['dropoff_hotel']);
$addIfPresent($journeyExtras, 'Drop-off address: ', $booking['dropoff_address']);
$addIfPresent($journeyExtras, 'Arrival flight/train: ', $booking['arrival_number']);
$addIfPresent($journeyExtras, 'Coming from: ', $booking['coming_from']);
$addIfPresent($journeyExtras, 'Departure flight/train: ', $booking['departure_number']);
if ($booking['journey_type'] === 'Round trip') {
    $addIfPresent($journeyExtras, 'Return date: ', $booking['return_date']);
    $addIfPresent($journeyExtras, 'Return time: ', $booking['return_time']);
    if ($booking['return_pickup_location'] !== '' || $booking['return_dropoff_location'] !== '') {
        $journeyExtras[] = 'Return route: ' . $booking['return_pickup_location'] . ' -> ' . $booking['return_dropoff_location'];
    }
    $addIfPresent($journeyExtras, 'Return flight/train: ', $booking['return_number']);
    $addIfPresent($journeyExtras, 'Return pickup hotel: ', $booking['return_pickup_hotel']);
    $addIfPresent($journeyExtras, 'Return pickup address: ', $booking['return_pickup_address']);
    $addIfPresent($journeyExtras, 'Return drop-off hotel: ', $booking['return_dropoff_hotel']);
    $addIfPresent($journeyExtras, 'Return drop-off address: ', $booking['return_dropoff_address']);
    $addIfPresent($journeyExtras, 'Return pickup details: ', $booking['return_details']);
}
$rideIndex = array_search('*RIDE DETAILS*', $lines, true);
if ($rideIndex !== false && $journeyExtras !== []) {
    array_splice($lines, $rideIndex, 0, $journeyExtras);
}
if ($booking['notes'] !== '') {
    $lines[] = '';
    $lines[] = '*NOTES*';
    $lines[] = $booking['notes'];
}
$whatsapp = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode(implode("\n", $lines));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Booking received | DISNEYLUXE PARIS TRANSFERS</title><link rel="icon" type="image/png" href="assets/images/disneyluxe-paris-transfers.png"><link rel="apple-touch-icon" href="assets/images/disneyluxe-paris-transfers.png"><link rel="stylesheet" href="assets/css/site.css?v=3"><link rel="stylesheet" href="assets/css/enhancements.css?v=1"><link rel="stylesheet" href="assets/css/responsive.css?v=2"></head><body class="success-page"><main class="success-card"><img src="assets/images/disneyluxe-paris-transfers.png" width="120" alt="DISNEYLUXE PARIS TRANSFERS"><p class="eyebrow coral">Request received</p><h1>Thank you, <?= e($booking['first_name']) ?>.</h1><p>Your reference is <strong><?= e($booking['id']) ?></strong>. Your booking is safely stored and ready for our team to confirm.</p><div class="success-route"><span><?= e($booking['pickup_location']) ?></span><b>→</b><span><?= e($booking['dropoff_location']) ?></span></div><div class="success-booking-summary"><span><small>Passengers</small><b><?= e($booking['passengers']) ?></b></span><span><small>Vehicles</small><b><?= e($booking['vehicles_required']) ?><?= $booking['vehicles_required'] > 1 ? ' vans' : '' ?></b></span><span><small>Guest split</small><b><?= e($booking['passenger_distribution']) ?></b></span><span><small>Estimated fare</small><b><?= e($fareText) ?></b></span></div><a class="button whatsapp-button" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">Send full details on WhatsApp</a><a class="text-button" href="index.php">Return home</a></main></body></html>
