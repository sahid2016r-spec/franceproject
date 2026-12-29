document.addEventListener('DOMContentLoaded',()=>{
  const toggle=document.querySelector('.nav-toggle'),nav=document.querySelector('.site-header nav');
  requestAnimationFrame(()=>document.body.classList.add('page-ready'));
  const header=document.querySelector('.site-header');
  const syncHeader=()=>header?.classList.toggle('scrolled',window.scrollY>35);
  syncHeader();window.addEventListener('scroll',syncHeader,{passive:true});
  toggle?.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open))});
  nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>nav.classList.remove('open')));
  const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');observer.unobserve(e.target)}}),{threshold:.1});
  document.querySelectorAll('.reveal').forEach((el,index)=>{el.style.setProperty('--reveal-delay',(index%4)*70+'ms');observer.observe(el)});
  document.querySelectorAll('.benefit-grid article,.service-grid article,.price-card,.tour-grid article,.fleet-grid article,.country-cloud span').forEach((el,index)=>el.style.setProperty('--item-delay',(index%8)*55+'ms'));
  const motionSelectors=['.booking-wrap .section-heading','.booking-card','.service-catalog .section-heading','.service-grid article','.prices .section-heading','.price-card','.tour-packages .section-heading','.tour-grid article','.benefit-grid article','.family-image','.family-copy','.destination-intro','.country-cloud span','.fleet .section-heading','.fleet-grid article','.how-copy','.how li','.faq .section-heading','.faq details','footer>div','.copyright'];
  const motionTargets=[...document.querySelectorAll(motionSelectors.join(','))];
  motionTargets.forEach((el,index)=>{
    el.classList.add('motion-item');
    if(el.matches('.family-image,.destination-intro,.how-copy'))el.classList.add('motion-left');
    else if(el.matches('.family-copy,.country-cloud span:nth-child(even)'))el.classList.add('motion-right');
    else if(el.matches('.booking-card,.price-card,.tour-grid article,.fleet-grid article'))el.classList.add('motion-scale');
    el.style.setProperty('--motion-delay',(index%6)*65+'ms');
    observer.observe(el);
  });
  const progress=document.createElement('div');progress.className='page-progress';progress.setAttribute('aria-hidden','true');document.body.prepend(progress);
  const syncProgress=()=>{const max=document.documentElement.scrollHeight-innerHeight;progress.style.transform='scaleX('+(max>0?Math.min(1,scrollY/max):0)+')'};
  syncProgress();window.addEventListener('scroll',syncProgress,{passive:true});
  const form=document.querySelector('#bookingForm'); if(!form)return;
  form.querySelectorAll('#pickupLocation,#dropoffLocation,#returnPickupLocation,#returnDropoffLocation').forEach(select=>{const otherLocation=Array.from(select.options).find(option=>option.textContent.trim().toLowerCase()==='other location'),otherHotel=Array.from(select.options).find(option=>option.textContent.trim().toLowerCase()==='other hotel');if(otherLocation){if(otherHotel)otherHotel.remove();otherLocation.textContent='Other hotel';otherLocation.value='Other hotel'}});
  const pickupCountry=form.querySelector('#pickupCountry'),dropoffCountry=form.querySelector('#dropoffCountry');
  const syncAddressFields=()=>{
    ['pickup','dropoff'].forEach(side=>{
      const location=form.querySelector('#'+side+'Location'),place=form.querySelector('#'+side+'Place'),field=form.querySelector('#'+side+'AddressField'),hotelField=form.querySelector('#'+side+'HotelField'),input=form.querySelector('#'+side+'Address'),hotelInput=form.querySelector('#'+side+'Hotel');
      const selectedLocation=String(location?.value||'').trim().toLowerCase();
      const selectedPlace=String(place?.value||'').trim().toLowerCase();
      const needsHotel=['disney hotel','airport hotel','hotel','hotel / address'].includes(selectedLocation)||['disney hotel','airport hotel'].includes(selectedPlace);
      const needsAddress=['other hotel','other location'].includes(selectedLocation)||['other hotel','other location'].includes(selectedPlace);
      field.hidden=!needsAddress; field.classList.toggle('live-visible',needsAddress);
      hotelField.hidden=!needsHotel; hotelField.classList.toggle('live-visible',needsHotel); hotelInput.required=needsHotel;
      input.required=needsAddress;
      if(needsAddress){field.childNodes[0].textContent=side==='dropoff'?'Drop-off hotel name or address *':'Pickup hotel name or address *';input.placeholder='Type hotel name or full address';}
      if(!needsAddress)input.value='';
      if(!needsHotel)hotelInput.value='';
    });
  };
  form.querySelectorAll('#pickupLocation,#dropoffLocation').forEach(el=>el.addEventListener('change',syncAddressFields));
  syncAddressFields();
  ['Pickup','Dropoff'].forEach(side=>{form.querySelector('#return'+side+'Hotel').innerHTML=form.querySelector('#'+side.toLowerCase()+'Hotel').innerHTML});
  const syncReturnHotels=()=>{
    const round=form.querySelector('[name="journey_type"]:checked')?.value==='Round trip';
    ['Pickup','Dropoff'].forEach(side=>{
      const location=form.querySelector('#return'+side+'Location').value.toLowerCase(),hotelField=form.querySelector('#return'+side+'HotelField'),addressField=form.querySelector('#return'+side+'AddressField'),hotel=form.querySelector('#return'+side+'Hotel'),address=form.querySelector('#return'+side+'Address');
      const needsHotel=round&&['disney hotel','airport hotel'].includes(location),needsAddress=round&&['other hotel','other location'].includes(location);
      hotelField.hidden=!needsHotel;hotelField.classList.toggle('live-visible',needsHotel);hotel.required=needsHotel;
      addressField.hidden=!needsAddress;addressField.classList.toggle('live-visible',needsAddress);address.required=needsAddress;
      if(!needsHotel)hotel.value='';if(!needsAddress)address.value='';
    });
  };
  form.querySelectorAll('#returnPickupLocation,#returnDropoffLocation').forEach(el=>el.addEventListener('change',syncReturnHotels));
  const syncPassengerTotal=()=>{
    const adults=Number(form.querySelector('#adults')?.value||0),children=Number(form.querySelector('#children')?.value||0),babies=Number(form.querySelector('#babies')?.value||0),total=Math.max(1,adults+children+babies);
    form.querySelector('#totalPassengers').value=total;
    const summary=form.querySelector('#passengerSummary');
    if(summary)summary.textContent='Total passengers: '+total+'. '+(total>8?'This booking needs '+Math.ceil(total/8)+' vans.':'One van carries up to 8 people.')+' Guests aged 12+ are counted as adults.';
  };
  form.querySelectorAll('#adults,#children,#babies').forEach(el=>el.addEventListener('change',()=>{syncPassengerTotal();fare()}));
  syncPassengerTotal();
  const syncLuggageTotal=()=>{
    const hand=Number(form.querySelector('[name="hand_luggage"]')?.value||0),large=Number(form.querySelector('[name="large_luggage"]')?.value||0),summary=form.querySelector('#luggageSummary');
    if(summary){summary.textContent='Luggage total: '+(hand+large)+' (hand '+hand+', large '+large+')';summary.classList.remove('live-change');void summary.offsetWidth;summary.classList.add('live-change')}
  };
  form.querySelectorAll('[name="hand_luggage"],[name="large_luggage"]').forEach(el=>el.addEventListener('change',syncLuggageTotal));
  syncLuggageTotal();
  const routeSection=form.querySelector('.form-step[data-step="2"]');
  const returnBox=form.querySelector('.return-fields'),returnInputs=returnBox.querySelectorAll('input'),requiredReturnInputs=returnBox.querySelectorAll('[name="return_date"],[name="return_pickup_location"],[name="return_dropoff_location"]');
  const syncJourneyType=()=>{const selected=form.querySelector('[name="journey_type"]:checked'),round=selected?.value==='Round trip';returnBox.hidden=!round;requiredReturnInputs.forEach(i=>i.required=round);returnInputs.forEach(i=>{if(![...requiredReturnInputs].includes(i))i.required=false});if(round){const returnPickup=form.querySelector('#returnPickupLocation'),returnDropoff=form.querySelector('#returnDropoffLocation');if(!returnPickup.value)returnPickup.value=form.querySelector('#dropoffLocation').value;if(!returnDropoff.value)returnDropoff.value=form.querySelector('#pickupLocation').value}fare()};
  form.querySelectorAll('[name="journey_type"]').forEach(r=>r.addEventListener('change',()=>{syncJourneyType();syncReturnHotels()}));
  requestAnimationFrame(()=>{syncJourneyType();syncReturnHotels()});
  const today=new Date();today.setMinutes(today.getMinutes()-today.getTimezoneOffset());const min=today.toISOString().slice(0,10);document.querySelector('#pickupDate').min=min;document.querySelector('#returnDate').min=min;
  document.querySelector('#pickupDate').addEventListener('change',e=>document.querySelector('#returnDate').min=e.target.value||min);
  const routePrices={'cdg-disney':[80,80,80,85,90,95,95,100],'orly-disney':[100,100,100,105,110,115,115,120],'bva-disney':[160,160,160,165,170,175,175,180],'city-4':230,'city-8':455,'night-4':255};
  const isNightTime=value=>{const hour=Number(String(value||'').split(':')[0]);return Number.isFinite(hour)&&(hour>=22||hour<6)};
  const groupPlan=passengers=>{
    const vehicles=Math.ceil(passengers/8),base=Math.floor(passengers/vehicles),extra=passengers%vehicles;
    return {vehicles,sizes:Array.from({length:vehicles},(_,i)=>base+(i<extra?1:0))};
  };
  const fare=()=>{
    const service=form.transfer_service.value,passengers=Math.max(1,Math.min(24,Number(form.passengers.value||1))),plan=groupPlan(passengers);
    const selectedVehicle=form.querySelector('[name="vehicle"]:checked'),vehicleBase=plan.vehicles>1?125:Number(selectedVehicle?.dataset.base||95);
    let amount=Array.isArray(routePrices[service])?plan.sizes.reduce((total,size)=>total+routePrices[service][size-1],0):(routePrices[service]||vehicleBase)*plan.vehicles;
    const ways=form.journey_type.value==='Round trip'?2:1;
    if(amount)amount*=ways;
    if(form.payment_method.value==='Card to driver')amount+=5*ways;
    const nightJourneys=(isNightTime(form.querySelector('[name="pickup_time"]')?.value)?1:0)+(form.journey_type.value==='Round trip'&&isNightTime(form.querySelector('[name="return_time"]')?.value)?1:0),nightCharge=nightJourneys*15;
    amount+=nightCharge;
    const multiVan=plan.vehicles>1,vanLabel=plan.vehicles+' vans required • '+plan.sizes.join(' + ')+' guests';
    const groupNotice=document.querySelector('#groupVehicleNotice');
    groupNotice.hidden=!multiVan;
    if(multiVan)document.querySelector('#groupVehicleText').textContent=vanLabel+'. Your fare includes every van.';
    document.querySelector('#fareDisplay').textContent=amount?'€'+amount:'Custom quote';
    document.querySelector('#estimatedFare').value=amount;
    const routeReady=[...routeSection.querySelectorAll('input[required],select[required]')].every(el=>String(el.value).trim()!=='');
    const preview=document.querySelector('#routeFarePreview');
    preview.hidden=!routeReady;
    if(routeReady){
      document.querySelector('#routeFareAmount').textContent=amount?'€'+amount:'Tailored quote';
      document.querySelector('#routeFareDetail').textContent=amount?(multiVan?vanLabel+' • '+form.journey_type.value.toLowerCase()+'.':'Price for '+passengers+' guest(s), '+form.journey_type.value.toLowerCase()+'.'):(multiVan?vanLabel+'. Our team will confirm the custom fare.':'Send the completed route and our team will confirm the best fare.');
    }
  };
  form.querySelectorAll('[name="vehicle"],[name="passengers"],[name="journey_type"],[name="transfer_service"],[name="payment_method"]').forEach(el=>el.addEventListener('change',fare));
  document.querySelectorAll('[data-service]').forEach(link=>link.addEventListener('click',()=>{form.transfer_service.value=link.dataset.service;fare()}));
  routeSection.querySelectorAll('input,select').forEach(el=>{el.addEventListener('input',fare);el.addEventListener('change',fare)});
  fare();
});
