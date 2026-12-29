<?php require __DIR__ . '/includes/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Book private Disneyland Paris airport transfers and cross-border chauffeur travel across Europe. Fixed fares, professional drivers, flight monitoring and free child seats.">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="theme-color" content="#071b2f">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Private Disneyland Paris &amp; European Transfers | DISNEYLUXE PARIS TRANSFERS">
  <meta property="og:description" content="Private airport, Disneyland Paris and cross-border European transfers with clear fares and professional drivers.">
  <meta property="og:image" content="assets/images/hero-europe.png">
  <meta name="twitter:card" content="summary_large_image">
  <title>Private Disneyland Paris &amp; European Transfers | DISNEYLUXE PARIS TRANSFERS</title>
  <link rel="icon" type="image/png" href="assets/images/disneyluxe-paris-transfers.png">
  <link rel="apple-touch-icon" href="assets/images/disneyluxe-paris-transfers.png">
  <script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'TaxiService',
    'name' => SITE_NAME,
    'description' => 'Private Disneyland Paris airport transfers and cross-border chauffeur travel across Europe.',
    'telephone' => WHATSAPP_DISPLAY,
    'areaServed' => ['France','Belgium','Italy','Ireland','Spain','Switzerland','Germany','Netherlands','Luxembourg','United Kingdom','Austria','Portugal'],
    'serviceType' => ['Airport transfer','Disneyland Paris transfer','Private chauffeur service','Cross-border European transfer'],
    'priceRange' => '€€'
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/site.css?v=2">
  <link rel="stylesheet" href="assets/css/enhancements.css?v=1">
  <link rel="stylesheet" href="assets/css/disney-theme.css?v=1">
  <link rel="stylesheet" href="assets/css/logo.css?v=1">
  <link rel="stylesheet" href="assets/css/responsive.css?v=3">
  <link rel="stylesheet" href="assets/css/live-motion.css?v=3">
  <link rel="stylesheet" href="assets/css/details.css?v=4">
  <link rel="stylesheet" href="assets/css/reservation.css?v=1">
  <link rel="stylesheet" href="assets/css/premium-refinements.css?v=4">
  <link rel="stylesheet" href="assets/css/clay-theme.css?v=2">
  <link rel="stylesheet" href="assets/css/reservation-layout.css?v=7">
  <script defer src="assets/js/site.js?v=16"></script>
</head>
<body>
<header class="site-header" id="top">
  <a class="brand" href="#top" aria-label="DISNEYLUXE PARIS TRANSFERS home">
    <img src="assets/images/disneyluxe-paris-transfers.png" alt="" width="82" height="82">
    <span><b>DISNEYLUXE PARIS TRANSFERS</b><small>Private Park &amp; European Transfers</small><small class="brand-service-line">Door-to-door • 24/7 • Across Europe</small></span>
  </a>
  <button class="nav-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
  <nav><a href="#services">Services</a><a href="#prices">Prices</a><a href="#details">Details</a><a href="#destinations">Destinations</a><a href="#fleet">Fleet</a><a href="#faq">FAQ</a><a class="nav-cta" href="#book">Book now</a></nav>
</header>

<main>
  <section class="hero" id="hero">
    <div class="hero-shade"></div>
    <div class="hero-orbit orbit-one" aria-hidden="true"></div><div class="hero-orbit orbit-two" aria-hidden="true"></div>
    <div class="hero-content reveal">
      <p class="eyebrow">Premium private transfers across Europe</p>
      <h1>Private Disneyland Paris<br><em>&amp; European transfers.</em></h1>
      <p>Book private airport, city and cross-border chauffeur transfers with courteous drivers, thoughtful extras and a clear quote before you travel.</p>
      <div class="hero-actions"><a class="button" href="#book">Get an instant quote</a><a class="button ghost" href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></div>
      <div class="trust-row"><span>✓ Flight monitoring</span><span>✓ Free child seats</span><span>✓ Pay the driver</span></div>
    </div>
    <a class="scroll-cue" href="#book">Explore <span>↓</span></a>
  </section>

  <section class="booking-wrap" id="book">
    <div class="section-heading reveal reservation-intro"><p class="eyebrow">YOUR JOURNEY STARTS HERE</p><h2>Reservations</h2><p>Tell us where you’re going and we’ll take care of the rest.</p></div>
    <form class="booking-card reservation-card reveal" action="book.php" method="post" id="bookingForm">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="estimated_fare" id="estimatedFare" value="0">
      <input type="hidden" name="transfer_service" value="custom">
      <input type="hidden" name="pickup_country" value="France">
      <input type="hidden" name="dropoff_country" value="France">
      <input type="hidden" name="passengers" value="1" id="totalPassengers">
      <div class="form-step active" data-step="1">
        <div class="step-title"><span>1</span><div><b>Passenger details</b><small>Where we send confirmation</small></div></div>
        <div class="form-grid">
          <label>First name *<input name="first_name" required autocomplete="given-name"></label>
          <label>Last name *<input name="last_name" required autocomplete="family-name"></label>
          <label>WhatsApp / phone *<input type="tel" name="phone" required placeholder="Include country code" autocomplete="tel"></label>
          <label>Email *<input type="email" name="email" required autocomplete="email"></label>
        </div>
      </div>
      <div class="form-step active" data-step="2">
        <div class="step-title"><span>2</span><div><b>Your route</b><small>Pickup, destination and schedule</small></div></div>
      <div class="trip-switch" role="radiogroup" aria-label="Journey type">
        <label><input type="radio" name="journey_type" value="One way" checked><span>One way</span></label>
        <label><input type="radio" name="journey_type" value="Round trip"><span>Round trip</span></label>
      </div>
      <div class="reservation-modes" role="radiogroup" aria-label="Reservation type"><label><input type="radio" name="reservation_mode" value="Arrival transfer" checked><span>Arrival</span></label><label><input type="radio" name="reservation_mode" value="Departure transfer"><span>Departure</span></label></div>
        <div class="form-grid">
          <div class="route-panel pickup-panel"><div class="route-panel-heading"><span>01</span><div><b>Pick-up</b><small>Where your driver meets you</small></div></div>
          <label>Pickup location *<select name="pickup_location" id="pickupLocation" required><option value="">Choose pickup location</option><option>Charles de Gaulle Airport (CDG)</option><option>Orly Airport (ORY)</option><option>Beauvais Airport (BVA)</option><option>Paris city centre</option><option>Train station</option><option>Disney hotel</option><option>Airport hotel</option><option>Other hotel</option><option>Other location</option></select></label>
          <label class="conditional-address" id="pickupHotelField" hidden>Pickup hotel name *<select name="pickup_hotel" id="pickupHotel"><option value="">Choose hotel</option><optgroup label="Disneyland / Val d'Europe"><option>DISNEYLAND HOTEL</option><option>NEWPORT BAY HOTEL</option><option>SEQUOIA LODGE HOTEL</option><option>NEW YORK HOTEL</option><option>CHEYENNE HOTEL</option><option>SANTA FE HOTEL</option><option>B&amp;B; DISNEY HOTEL</option><option>B&amp;B; BUSSY HOTEL</option><option>EXPLORER HOTEL</option><option>DREAM CASTLE HOTEL</option><option>GRAND MAGIC HOTEL</option><option>ADAGIO (18 Cr. Elbe)</option><option>ELYSEE HOTEL</option><option>RELAIS SPA HOTEL</option><option>RESIDHOME VAL D'EUROPE</option><option>NATURAL VILLAGE</option><option>MLV CHESSY STATION</option><option>MOXY VAL D'EUROPE</option><option>RADISSON BLU (MLV)</option><option>STAYCITY DISNEY</option><option>MARRIOTTS VILLAGE DISNEY</option><option>ADAGIO (42 Cr. Danube)</option><option>SEJOUR &amp; AFFAIRES SERRIS</option></optgroup><optgroup label="Airport Hotel"><option>HOLIDAY INN CDG</option><option>IBIS STYLES CDG</option><option>IBIS CDG</option><option>PREMIER CLASSE CDG</option><option>IBIS BUDGET CDG</option><option>MERCURE CDG</option></optgroup><optgroup label="Others Custom"><option>OTHERS</option></optgroup></select></label>
          <label class="conditional-address" id="pickupAddressField" hidden>Pickup hotel / address *<input name="pickup_address" id="pickupAddress" placeholder="Hotel entrance or full pickup address"></label></div>
          <div class="route-panel dropoff-panel"><div class="route-panel-heading"><span>02</span><div><b>Drop-off</b><small>Where your journey ends</small></div></div>
          <label>Drop-off location *<select name="dropoff_location" id="dropoffLocation" required><option value="">Choose drop-off location</option><option>Charles de Gaulle Airport (CDG)</option><option>Orly Airport (ORY)</option><option>Beauvais Airport (BVA)</option><option>Paris city centre</option><option>Train station</option><option>Disney hotel</option><option>Airport hotel</option><option>Other hotel</option><option>Other location</option></select></label>
          <label class="conditional-address" id="dropoffHotelField" hidden>Drop-off hotel name *<select name="dropoff_hotel" id="dropoffHotel"><option value="">Choose hotel</option><optgroup label="Disneyland / Val d'Europe"><option>DISNEYLAND HOTEL</option><option>NEWPORT BAY HOTEL</option><option>SEQUOIA LODGE HOTEL</option><option>NEW YORK HOTEL</option><option>CHEYENNE HOTEL</option><option>SANTA FE HOTEL</option><option>B&amp;B; DISNEY HOTEL</option><option>B&amp;B; BUSSY HOTEL</option><option>EXPLORER HOTEL</option><option>DREAM CASTLE HOTEL</option><option>GRAND MAGIC HOTEL</option><option>ADAGIO (18 Cr. Elbe)</option><option>ELYSEE HOTEL</option><option>RELAIS SPA HOTEL</option><option>RESIDHOME VAL D'EUROPE</option><option>NATURAL VILLAGE</option><option>MLV CHESSY STATION</option><option>MOXY VAL D'EUROPE</option><option>RADISSON BLU (MLV)</option><option>STAYCITY DISNEY</option><option>MARRIOTTS VILLAGE DISNEY</option><option>ADAGIO (42 Cr. Danube)</option><option>SEJOUR &amp; AFFAIRES SERRIS</option></optgroup><optgroup label="Airport Hotel"><option>HOLIDAY INN CDG</option><option>IBIS STYLES CDG</option><option>IBIS CDG</option><option>PREMIER CLASSE CDG</option><option>IBIS BUDGET CDG</option><option>MERCURE CDG</option></optgroup><optgroup label="Others Custom"><option>OTHERS</option></optgroup></select></label>
          <label class="conditional-address" id="dropoffAddressField" hidden>Drop-off hotel / address *<input name="dropoff_address" id="dropoffAddress" placeholder="Hotel entrance or full drop-off address"></label></div>
          <label>Pickup date *<input type="date" name="pickup_date" required id="pickupDate"></label>
          <label>Pickup time *<input type="time" name="pickup_time" required></label>
          <label>Flight / train number *<input name="arrival_number" required placeholder="e.g. AF1234 or TGV 6201"></label>
          <label>Coming from<input name="coming_from" placeholder="Country, city or previous hotel"></label>
          <div class="hotel-dropdown-note">Hotel choices are available when you select Disney hotel, airport hotel or another hotel above.</div>
        </div>
        <div class="return-fields" hidden>
          <label>Return pickup location *<select name="return_pickup_location" id="returnPickupLocation"><option value="">Choose return pickup location</option><option>Charles de Gaulle Airport (CDG)</option><option>Orly Airport (ORY)</option><option>Beauvais Airport (BVA)</option><option>Paris city centre</option><option>Train station</option><option>Disney hotel</option><option>Airport hotel</option><option>Other hotel</option><option>Other location</option></select></label>
          <label class="conditional-address" id="returnPickupHotelField" hidden>Return pickup hotel name *<select name="return_pickup_hotel" id="returnPickupHotel"></select></label>
          <label class="conditional-address" id="returnPickupAddressField" hidden>Return pickup hotel name or address *<input name="return_pickup_address" id="returnPickupAddress" placeholder="Type hotel name or full address"></label>
          <label>Return drop-off location *<select name="return_dropoff_location" id="returnDropoffLocation"><option value="">Choose return drop-off location</option><option>Charles de Gaulle Airport (CDG)</option><option>Orly Airport (ORY)</option><option>Beauvais Airport (BVA)</option><option>Paris city centre</option><option>Train station</option><option>Disney hotel</option><option>Airport hotel</option><option>Other hotel</option><option>Other location</option></select></label>
          <label class="conditional-address" id="returnDropoffHotelField" hidden>Return drop-off hotel name *<select name="return_dropoff_hotel" id="returnDropoffHotel"></select></label>
          <label class="conditional-address" id="returnDropoffAddressField" hidden>Return drop-off hotel name or address *<input name="return_dropoff_address" id="returnDropoffAddress" placeholder="Type hotel name or full address"></label>
          <label>Return date *<input type="date" name="return_date" id="returnDate"></label>
          <label>Return pickup time<input type="time" name="return_time" id="returnTime"><small class="field-help">Night charge applies from 22:00 to 06:00.</small></label>
          <label>Return flight / train<input name="return_number" placeholder="Optional departure flight or train number"></label>
          <label>Return pickup details<input name="return_details" placeholder="Return hotel, address or pickup place"></label>
        </div>
        <div class="route-fare-preview" id="routeFarePreview" aria-live="polite" hidden><div><small>Your calculated fare</small><strong id="routeFareAmount">Select a priced service</strong><span id="routeFareDetail">Complete the route fields to see your price.</span></div><span class="fare-check">✓</span></div>
      </div>
      <div class="form-step active" data-step="3">
        <div class="step-title"><span>3</span><div><b>Passengers &amp; luggage</b><small>Tell us who and what is travelling</small></div></div>
        <div class="form-grid passenger-compact-grid">
          <div class="compact-field"><div class="compact-field-heading"><label for="adults">Adults *</label><details class="field-hint"><summary aria-label="Adults information">?</summary><div>Age 12 and over</div></details></div><select name="adults" id="adults" required><?php for ($i=1;$i<=24;$i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <div class="compact-field"><div class="compact-field-heading"><label for="children">Children</label></div><select name="children" id="children"><?php for ($i=0;$i<=11;$i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <div class="compact-field"><div class="compact-field-heading"><label for="babies">Babies</label><details class="field-hint"><summary aria-label="Babies information">?</summary><div>Under 3 years &mdash; baby seat</div></details></div><select name="babies" id="babies"><?php for ($i=0;$i<=6;$i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <div class="compact-field"><div class="compact-field-heading"><label for="wheelchairs">Folds wheelchair</label><details class="field-hint"><summary aria-label="Folds wheelchair information">?</summary><div>Select 0 if none.</div></details></div><select name="wheelchairs" id="wheelchairs"><?php for ($i=0;$i<=4;$i++): ?><option value="<?= $i ?>"><?= $i === 0 ? 'None' : $i . ' wheelchair' . ($i > 1 ? 's' : '') ?></option><?php endfor; ?></select></div>
          <div class="compact-field"><div class="compact-field-heading"><label for="handLuggage">Hand luggage</label></div><select id="handLuggage" name="hand_luggage"><?php for ($i=0;$i<=10;$i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <div class="compact-field"><div class="compact-field-heading"><label for="largeLuggage">Large suitcases</label><details class="field-hint"><summary aria-label="Luggage information">?</summary><div>Your luggage total is calculated automatically.</div></details></div><select id="largeLuggage" name="large_luggage"><?php for ($i=0;$i<=10;$i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <div class="passenger-summary" id="passengerSummary" aria-live="polite">Total passengers: 1</div>
          <div class="luggage-summary" id="luggageSummary" aria-live="polite">Luggage total: 0</div>
        </div>
      </div>
      <div class="form-step active" data-step="4">
        <div class="step-title"><span>4</span><div><b>Vehicle &amp; extras</b><small>Make the ride yours</small></div></div>
        <div class="form-grid extras-grid">
          <fieldset class="vehicle-field"><legend>Choose vehicle</legend><div class="vehicle-options"><label><input type="radio" name="vehicle" value="Comfort Van" data-base="95" checked><span><i>🚐</i><span><b>Comfort Van</b><small>1–7 guests • 7 bags<br>Included: Stars • TV • Bottled water</small></span></span></label></div></fieldset>
          <fieldset class="payment-options"><legend>Payment method</legend><div class="payment-option-list"><label><input type="radio" name="payment_method" value="Cash to driver" checked><span class="payment-choice"><span class="payment-icon" aria-hidden="true">€</span><span><b>Cash</b><small>Pay the driver</small></span></span></label><label><input type="radio" name="payment_method" value="Card to driver"><span class="payment-choice"><span class="payment-icon" aria-hidden="true">▰</span><span><b>Card</b><small>+€5 per journey</small></span></span></label></div><small class="field-help">Card surcharge is added automatically.</small></fieldset>
          <div class="group-vehicle-notice" id="groupVehicleNotice" hidden><strong>Multiple vans included</strong><span id="groupVehicleText"></span></div>
          <label class="span-2">Additional notes<textarea name="notes" rows="3" placeholder="Child ages, bulky luggage, accessibility or meeting details"></textarea></label>
        </div>
        <div class="fare-box"><span id="fareLabel">Estimated fare<small>All displayed prices include taxes. Night pickups from 22:00 to 06:00 add €15.</small></span><strong id="fareDisplay">Quote</strong></div>
        <label class="consent"><input type="checkbox" required> I confirm the journey details and accept the free cancellation policy up to 24 hours before pickup.</label>
        <div class="step-actions"><button class="button" type="submit">Send booking request <span>↗</span></button></div>
      </div>

    </form>
  </section>

  <section class="service-catalog">
    <div class="section-heading reveal"><p class="eyebrow coral">Complete service</p><h2>More than an airport ride</h2><p>Private transport for holidays, business, attractions and journeys beyond the city.</p></div>
    <div class="service-grid">
      <article class="reveal"><i>✈</i><h3>Airport transfers</h3><p>CDG, Orly and Beauvais pickups with arrival monitoring, name-board meeting and airport-hotel service.</p><a href="#book" data-service="custom">Book airport ride →</a></article>
      <article class="reveal"><i>☆</i><h3>Disneyland transfers</h3><p>Direct transfers between airports, central addresses, the parks and nearby hotels.</p><a href="#prices">See fixed prices →</a></article>
      <article class="reveal"><i>⌖</i><h3>City tours</h3><p>Four-hour, eight-hour and evening chauffeur packages covering celebrated landmarks.</p><a href="#tour-packages">View tour packages →</a></article>
      <article class="reveal"><i>↗</i><h3>Long distance</h3><p>Comfortable private journeys across France and onward to neighbouring European countries.</p><a href="#book" data-service="long-distance">Request a quote →</a></article>
      <article class="reveal"><i>◷</i><h3>Hourly chauffeur</h3><p>Keep a vehicle and professional driver available for meetings, shopping, events or a day out.</p><a href="#book" data-service="hourly">Book by the hour →</a></article>
      <article class="reveal"><i>◉</i><h3>Group transfers</h3><p>Coordinated cars and vans for families and larger parties. For more than 24 guests, contact us directly.</p><a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%2C%20I%20need%20a%20group%20transfer%20quote." target="_blank" rel="noopener">Contact group desk →</a></article>
    </div>
  </section>

  <section class="prices" id="prices">
    <div class="section-heading reveal"><p class="eyebrow coral">Clear fixed fares</p><h2>Airport to Disneyland area</h2><p>Every fare below includes the requested €5 increase and all taxes. Prices are per vehicle, one way.</p></div>
    <div class="price-grid reveal">
      <?php $priceRows=[['CDG Airport','cdg-disney',[80,85,90,95,95,100]],['Orly Airport','orly-disney',[100,105,110,115,115,120]],['Beauvais Airport','bva-disney',[160,165,170,175,175,180]]];$passengerLabels=['1–3 guests','4 guests','5 guests','6 guests','7 guests','8 guests'];foreach($priceRows as $route): ?>
      <article class="price-card"><div><p class="eyebrow"><?= e($route[0]) ?></p><h3>Disneyland transfer</h3></div><ul><?php foreach($route[2] as $i=>$price): ?><li><span><?= e($passengerLabels[$i]) ?></span><strong>€<?= $price ?></strong></li><?php endforeach; ?></ul><a class="button price-book" href="#book" data-service="<?= e($route[1]) ?>">Choose this route</a></article>
      <?php endforeach; ?>
    </div>
    <p class="price-note reveal"><b>Good to know:</b> traffic, standard luggage, flight-delay monitoring and child seats are included. One van carries up to 8 people; if 10 people book, we provide 2 vans and split the group 5 + 5. Card payment adds €5 per journey. Pickups from 22:00 to 06:00 have a night charge from €15, confirmed before travel.</p>
  </section>

  <section class="tour-packages" id="tour-packages"><div class="section-heading reveal"><p class="eyebrow">Private experiences</p><h2>Chauffeured city packages</h2><p>Flexible sightseeing with pickup and drop-off at your address.</p></div><div class="tour-grid"><article class="reveal"><span>4 hours</span><h3>City highlights</h3><strong>€230</strong><p>Essential landmarks with time for photographs and short stops.</p><a href="#book" data-service="city-4">Book this package →</a></article><article class="reveal"><span>8 hours</span><h3>Grand city day</h3><strong>€455</strong><p>A relaxed full-day route with more time at your chosen attractions.</p><a href="#book" data-service="city-8">Book this package →</a></article><article class="reveal"><span>4 hours</span><h3>City by night</h3><strong>€255</strong><p>An evening drive through illuminated boulevards and landmark districts.</p><a href="#book" data-service="night-4">Book this package →</a></article></div></section>

  <section class="service-details" id="details">
    <div class="section-heading reveal"><p class="eyebrow coral">Comfort, clearly covered</p><h2>Small details. Better journeys.</h2><p>More than 33 years of professional experience, with practical support for families, groups and accessible travel.</p></div>
    <div class="detail-grid">
      <article class="reveal"><div class="detail-icon star-icon" aria-hidden="true">&#9733;</div><h3>5-star service</h3><p>Careful planning, polite drivers and a confirmed price before your journey.</p></article>
      <article class="reveal"><div class="detail-icon tv-icon" aria-hidden="true">&#9654;</div><h3>Entertainment onboard</h3><p>Selected vans include TV and entertainment for a more comfortable family ride.</p></article>
      <article class="reveal"><div class="detail-icon">33+</div><h3>Years of experience</h3><p>Professional transport experience built over more than 33 years of work.</p></article>
      <article class="reveal"><div class="detail-icon">&#9855;</div><h3>Wheelchair support</h3><p>Tell us the wheelchair count and whether each chair folds when you request a quote.</p></article>
    </div>
    <p class="detail-note reveal"><b>Booking timing:</b> please send journeys at least 3 hours before pickup where possible. Requests made sooner must be confirmed by our team. Pickups from 22:00 to 06:00 have a night charge from &euro;15, confirmed before travel. Please list hand luggage, large suitcases, child seats and wheelchairs in the booking form.</p>
  </section>

  <section class="benefits" id="services">
    <div class="section-heading reveal"><p class="eyebrow coral">Travel, refined</p><h2>Care in every kilometre</h2></div>
    <div class="benefit-grid">
      <article class="reveal"><span>01</span><div class="icon">⌁</div><h3>Door to door</h3><p>Direct private journeys between airports, hotels, stations, attractions and private addresses.</p></article>
      <article class="reveal"><span>02</span><div class="icon">◴</div><h3>Always on time</h3><p>We monitor arrivals and adjust airport pickup when your flight is delayed.</p></article>
      <article class="reveal"><span>03</span><div class="icon">◇</div><h3>Family ready</h3><p>Baby and booster seats are available free of charge, subject to vehicle capacity.</p></article>
      <article class="reveal"><span>04</span><div class="icon">€</div><h3>Clear pricing</h3><p>Receive your confirmed fare before travel with no surprise traffic or flight-delay fees.</p></article>
    </div>
  </section>

  <section class="family-transfer"><div class="family-image reveal"><img src="assets/images/family-chauffeur-v2.png" alt="Family arriving with luggage beside a private chauffeur and premium transfer van near a fairytale park" loading="lazy"></div><div class="family-copy reveal"><p class="eyebrow coral">Made for magical arrivals</p><h2>From the terminal to the park gates.</h2><p>We handle the luggage, timing and family details so your holiday begins the moment you meet your driver.</p><ul><li>Free baby, toddler and booster seats</li><li>Flight monitoring and arrivals name board</li><li>Direct service to Disneyland and nearby hotels</li><li>Vehicles for couples, families and groups</li></ul><a class="button" href="#book" data-service="cdg-disney">Price my Disneyland transfer</a></div></section>

  <section class="destinations" id="destinations">
    <div class="destination-intro reveal"><p class="eyebrow">Beyond borders</p><h2>Europe is closer than it looks.</h2><p>From elegant city breaks to airport connections and cross-border escapes, our private vehicles take you there in comfort.</p><a href="#book">Plan a custom route →</a></div>
    <div class="country-cloud reveal"><span>Italy<small>Milan • Turin • Lakes</small></span><span>Spain<small>Barcelona • Madrid</small></span><span>Belgium<small>Brussels • Bruges</small></span><span>Ireland<small>Dublin &amp; beyond</small></span><span>Switzerland<small>Geneva • Zürich</small></span><span>Germany<small>Cologne • Frankfurt</small></span><span>Netherlands<small>Amsterdam • Rotterdam</small></span></div>
  </section>

  <section class="fleet" id="fleet">
    <div class="section-heading reveal"><p class="eyebrow coral">Our fleet</p><h2>The right space for every story</h2></div>
    <div class="fleet-grid">
      <article class="reveal featured"><div class="popular">Most requested</div><div class="car-art van">▰</div><p class="eyebrow coral">Versatile</p><h3>Comfort Van</h3><p>Room for families and groups without compromising the journey.</p><ul><li>Up to 7 passengers</li><li>Up to 7 luggage</li><li>Free child seats</li></ul><a href="#book">Book van →</a></article>
    </div>
  </section>

  <section class="how"><div class="how-copy reveal"><p class="eyebrow coral">Simple by design</p><h2>Booked in minutes.<br>Remembered for miles.</h2></div><ol class="reveal"><li><b>Tell us your route</b><span>Choose locations, date and party size.</span></li><li><b>Receive confirmation</b><span>Our team reviews and confirms your fare.</span></li><li><b>Meet your driver</b><span>A name board and warm welcome await.</span></li></ol></section>

  <section class="faq" id="faq"><div class="section-heading reveal"><p class="eyebrow coral">Good to know</p><h2>Frequently asked</h2></div><div class="faq-list reveal">
    <details><summary>What if my flight is delayed?<span>+</span></summary><p>Your driver monitors the flight number supplied with your booking and adjusts the airport meeting time accordingly.</p></details>
    <details><summary>Where will I meet my driver?<span>+</span></summary><p>For arrivals, your driver waits near the arrivals exit with a name sign. For hotel or address pickups, they meet you at the main entrance.</p></details>
    <details><summary>Can I cancel my booking?<span>+</span></summary><p>Booking requests can be cancelled free of charge up to 24 hours before the scheduled pickup.</p></details>
    <details><summary>How can I pay?<span>+</span></summary><p>Choose cash to the driver, card to the driver, or request a secure online payment link. Card payments add €5 per journey.</p></details>
    <details><summary>Are luggage and traffic included?<span>+</span></summary><p>Standard luggage, normal traffic delays, flight monitoring and child seats are included. Please mention bulky luggage or a foldable wheelchair in the booking notes.</p></details>
    <details><summary>Can I make a late booking?<span>+</span></summary><p>Online requests should normally be made at least six hours before pickup. For a later journey, contact us directly on WhatsApp for availability.</p></details>
    <details><summary>Can I book a route not listed?<span>+</span></summary><p>Yes. Choose “Other Europe”, enter the complete addresses and our team will prepare a tailored quote.</p></details>
  </div></section>
</main>

<footer><div class="footer-brand"><img src="assets/images/disneyluxe-paris-transfers.png" alt="" width="96"><div><b>DISNEYLUXE PARIS TRANSFERS</b><span>Premium private park transfers across Europe.</span></div></div><div><b>Explore</b><a href="#services">Services</a><a href="#prices">Prices</a><a href="#destinations">Destinations</a><a href="#fleet">Fleet</a></div><div><b>Contact</b><a href="tel:+33634040444"><?= WHATSAPP_DISPLAY ?></a><a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener">WhatsApp us</a><small>Private service available 24/7</small></div><p class="copyright">© <?= date('Y') ?> DISNEYLUXE PARIS TRANSFERS. Independent private transfer service; not affiliated with or endorsed by The Walt Disney Company.</p></footer>
<a class="whatsapp-float" href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%20DISNEYLUXE%20PARIS%20TRANSFERS%2C%20I%20would%20like%20a%20transfer%20quote." target="_blank" rel="noopener" aria-label="Chat with DISNEYLUXE PARIS TRANSFERS on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.39-1.47a8.91 8.91 0 0 1-1.65-2.05c-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.87 1.21 3.07.15.2 2.09 3.19 5.06 4.47.71.3 1.26.49 1.69.63.71.23 1.35.19 1.86.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35M12.04 21.5h-.01a9.54 9.54 0 0 1-4.86-1.33l-.35-.21-3.61.95.96-3.52-.23-.36a9.54 9.54 0 1 1 8.1 4.47m8.12-17.65A11.4 11.4 0 0 0 12.05.5C5.75.5.63 5.62.63 11.92c0 2.01.52 3.98 1.52 5.71L.54 23.5l6.01-1.58a11.42 11.42 0 0 0 5.49 1.4h.01c6.3 0 11.42-5.12 11.42-11.42 0-3.05-1.19-5.91-3.31-8.05"/></svg><span>WhatsApp</span></a>
</body></html>
