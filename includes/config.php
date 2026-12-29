<?php
declare(strict_types=1);

const SITE_NAME = 'DISNEYLUXE PARIS TRANSFERS';
const WHATSAPP_NUMBER = '33634040444';
const WHATSAPP_DISPLAY = '+33 6 34 04 04 44';
if (is_file(__DIR__ . '/password.local.php')) {
    require __DIR__ . '/password.local.php';
} else {
    define('ADMIN_PASSWORD', (string)getenv('ADMIN_PASSWORD'));
}
const DATA_FILE = __DIR__ . '/../data/bookings.json';

date_default_timezone_set('Europe/Paris');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', (string)$_POST['csrf'])) {
        http_response_code(419);
        exit('Your session expired. Please go back and try again.');
    }
}

function read_bookings(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
    $data = json_decode((string)file_get_contents(DATA_FILE), true);
    return is_array($data) ? $data : [];
}

function save_booking(array $booking): void
{
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $handle = fopen(DATA_FILE, 'c+');
    if (!$handle || !flock($handle, LOCK_EX)) {
        throw new RuntimeException('Unable to save booking.');
    }
    $raw = stream_get_contents($handle);
    $items = $raw ? json_decode($raw, true) : [];
    if (!is_array($items)) {
        $items = [];
    }
    array_unshift($items, $booking);
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
}

function admin_required(): void
{
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: index.php');
        exit;
    }
}

function booking_pickup_at(array $booking): ?DateTimeImmutable
{
    $value = trim(($booking['pickup_date'] ?? '') . ' ' . ($booking['pickup_time'] ?? ''));
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $value, new DateTimeZone('Europe/Paris'));
    return $date instanceof DateTimeImmutable ? $date : null;
}

function booking_service_label(array $booking): string
{
    $labels = [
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
    $service = (string)($booking['transfer_service'] ?? 'custom');
    return $labels[$service] ?? ucwords(str_replace('-', ' ', $service));
}

function booking_time_to_go(array $booking, ?DateTimeImmutable $now = null): string
{
    $pickup = booking_pickup_at($booking);
    if (!$pickup) {
        return 'Time unavailable';
    }
    $now = $now ?? new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
    $seconds = $pickup->getTimestamp() - $now->getTimestamp();
    if ($seconds < 0) {
        return 'Overdue by ' . max(1, (int)ceil(abs($seconds) / 3600)) . 'h';
    }
    if ($seconds < 3600) {
        return 'In ' . max(1, (int)ceil($seconds / 60)) . ' min';
    }
    if ($seconds < 86400) {
        return 'In ' . (int)floor($seconds / 3600) . 'h ' . (int)floor(($seconds % 3600) / 60) . 'm';
    }
    return $pickup->format('D, d M \a\t H:i');
}

function booking_customer_message(array $booking, string $type): string
{
    $name = trim(($booking['first_name'] ?? '') . ' ' . ($booking['last_name'] ?? ''));
    $pickup = booking_pickup_at($booking);
    $fare = (float)($booking['estimated_fare'] ?? 0);
    $heading = $type === 'reminder'
        ? '*TRANSFER REMINDER*'
        : '*BOOKING CONFIRMED*';
    $intro = $type === 'reminder'
        ? 'This is a friendly reminder about your upcoming DISNEYLUXE PARIS TRANSFERS transfer.'
        : 'Your DISNEYLUXE PARIS TRANSFERS transfer is confirmed.';
    $lines = [
        'Hello ' . ($name !== '' ? $name : 'Guest') . ',',
        '',
        $heading,
        $intro,
        '',
        'Reference: ' . ($booking['id'] ?? ''),
        'Date: ' . ($pickup ? $pickup->format('D, d M Y') : ($booking['pickup_date'] ?? 'Not provided')),
        'Pickup time: ' . ($pickup ? $pickup->format('H:i') : ($booking['pickup_time'] ?? 'Not provided')),
        'Pickup: ' . ($booking['pickup_location'] ?? '') . ', ' . ($booking['pickup_country'] ?? ''),
        'Pickup place: ' . (($booking['pickup_place'] ?? '') ?: 'Not provided'),
        'Pickup hotel/address: ' . (($booking['pickup_hotel'] ?? '') ?: 'Not provided') . ' / ' . (($booking['pickup_address'] ?? '') ?: 'Not provided'),
        'Destination: ' . ($booking['dropoff_location'] ?? '') . ', ' . ($booking['dropoff_country'] ?? ''),
        'Drop-off place: ' . (($booking['dropoff_place'] ?? '') ?: 'Not provided'),
        'Drop-off hotel/address: ' . (($booking['dropoff_hotel'] ?? '') ?: 'Not provided') . ' / ' . (($booking['dropoff_address'] ?? '') ?: 'Not provided'),
        'Journey: ' . ($booking['journey_type'] ?? 'One way'),
        'Reservation type: ' . (($booking['reservation_mode'] ?? '') ?: 'Not provided'),
    ];
    if (($booking['journey_type'] ?? '') === 'Round trip') {
        $lines[] = 'Return date: ' . ($booking['return_date'] ?? '');
        $lines[] = 'Return route: ' . (($booking['return_pickup_location'] ?? '') ?: 'Not provided') . ' → ' . (($booking['return_dropoff_location'] ?? '') ?: 'Not provided');
        $lines[] = 'Return flight/train: ' . (($booking['return_number'] ?? '') ?: 'Not provided');
        $lines[] = 'Return pickup details: ' . (($booking['return_details'] ?? '') ?: 'Not provided');
    }
    $lines = array_merge($lines, [
        'Service: ' . booking_service_label($booking),
        'Passengers / luggage: ' . ($booking['passengers'] ?? '0') . ' / ' . ($booking['luggage'] ?? '0') . ' total',
        'Luggage breakdown: hand ' . ($booking['hand_luggage'] ?? '0') . ', small ' . ($booking['small_luggage'] ?? '0') . ', large ' . ($booking['large_luggage'] ?? '0'),
        'Adults / children / babies: ' . ($booking['adults'] ?? '0') . ' / ' . ($booking['children'] ?? '0') . ' / ' . ($booking['babies'] ?? '0'),
        'Wheelchairs: ' . (($booking['wheelchairs'] ?? '') ?: '0'),
        'Vehicle: ' . ($booking['vehicle'] ?? 'To be confirmed'),
        'Arrival flight/train: ' . (($booking['arrival_number'] ?? '') ?: 'Not provided'),
        'Coming from: ' . (($booking['coming_from'] ?? '') ?: 'Not provided'),
        'Departure flight/train: ' . (($booking['departure_number'] ?? '') ?: 'Not provided'),
        'Child seats: ' . (($booking['child_seats'] ?? '') ?: 'None requested'),
        'Payment: ' . (($booking['payment_method'] ?? '') ?: 'To be confirmed'),
        'Confirmed fare: ' . ($fare > 0 ? '€' . number_format($fare, 0) : 'Custom quote - contact our team'),
        '',
        $type === 'reminder' ? 'Please be ready at the pickup point 10 minutes early.' : 'Please reply CONFIRMED if all details are correct.',
        'DISNEYLUXE PARIS TRANSFERS: ' . WHATSAPP_DISPLAY,
    ]);
    return implode("\n", $lines);
}

function booking_customer_whatsapp_url(array $booking, string $type): string
{
    $phone = preg_replace('/\D+/', '', (string)($booking['phone'] ?? ''));
    return 'https://wa.me/' . $phone . '?text=' . rawurlencode(booking_customer_message($booking, $type));
}
