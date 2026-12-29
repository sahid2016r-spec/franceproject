import home from './home.html';

const statuses = ['New','Confirmed','Completed','Cancelled'];
const countries = ['France','Belgium','Italy','Ireland','Spain','Switzerland','Germany','Netherlands','Luxembourg','United Kingdom','Austria','Portugal','Other Europe'];
const prices = {
  'cdg-disney':[80,80,80,85,90,95,95,100],
  'orly-disney':[100,100,100,105,110,115,115,120],
  'bva-disney':[160,160,160,165,170,175,175,180],
  'city-4':230,'city-8':455,'night-4':255,custom:95,
  hourly:0,'long-distance':0,group:0
};
const paris = new Intl.DateTimeFormat('sv-SE',{timeZone:'Europe/Paris',year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit',hourCycle:'h23'});
const local = ms => paris.format(ms);
function pickupTime(date,time) {
  const label = date+' '+time;
  const utc = Date.parse(date+'T'+time+':00Z');
  return [1,2].map(h=>utc-h*3600000).find(ms=>Number.isFinite(ms)&&local(ms)===label);
}
const esc = x => String(x??'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'",'&#39;');
const html = (body,status=200,cookie) => new Response(body,{status,headers:{
  'Content-Type':'text/html; charset=utf-8','Cache-Control':'no-store','Referrer-Policy':'no-referrer',
  'X-Frame-Options':'DENY',...(cookie?{'Set-Cookie':cookie}:{})
}});
const redirect = (location,cookie) => new Response(null,{status:303,headers:{Location:location,'Cache-Control':'no-store',...(cookie?{'Set-Cookie':cookie}:{})}});
const fail = message => {throw html(message,422)};
const cookie = (name,value,age) => '__Host-'+name+'='+value+'; Secure; HttpOnly; SameSite=Lax; Path=/; Max-Age='+age;
async function signature(key,value) {
  const bytes = new TextEncoder();
  const secret = await crypto.subtle.importKey('raw',bytes.encode(key),{name:'HMAC',hash:'SHA-256'},false,['sign']);
  return Array.from(new Uint8Array(await crypto.subtle.sign('HMAC',secret,bytes.encode(value))),n=>n.toString(16).padStart(2,'0')).join('');
}
function booking(form) {
  const b = Object.create(null);
  for(const [key,value] of form) {
    if(!/^[a-z_]{1,50}$/.test(key)||typeof value!=='string'||value.length>3000) fail('Invalid field');
    if(key!=='csrf') b[key]=value.trim();
  }
  const required='journey_type transfer_service pickup_country pickup_location dropoff_country dropoff_location pickup_date pickup_time arrival_number passengers vehicle first_name last_name phone email';
  if(required.split(' ').some(k=>!b[k])) fail('Please complete all required booking fields.');
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(b.email)) fail('Invalid email address.');
  if(!countries.includes(b.pickup_country)||!countries.includes(b.dropoff_country)) fail('Invalid country.');
  const trip=pickupTime(b.pickup_date,b.pickup_time);
  if(!trip||trip<=Date.now()) fail('Pickup must be a future date and time in Paris.');
  const round=b.journey_type==='Round trip';
  if(!round&&b.journey_type!=='One way') fail('Invalid journey.');
  if(round&&!(pickupTime(b.return_date,b.return_time)>trip)) fail('Return must be after pickup.');
  function count(field,max) {
    const n=Number(b[field]||0);
    if(!Number.isInteger(n)||n<0||n>max) fail('Invalid passenger or luggage count.');
    return n;
  }
  const children=count('children',11), babies=count('babies',6);
  const total=count('adults',24)+children+babies;
  if(total<1||total>24) fail('Choose 1 to 24 passengers.');
  const vans=Math.ceil(total/8);
  const split=Array.from({length:vans},(_,i)=>Math.floor(total/vans)+Number(i<total%vans));
  if(!Object.hasOwn(prices,b.transfer_service)) fail('Invalid service.');
  const rate=b.transfer_service==='custom'&&vans>1?125:prices[b.transfer_service];
  const base=split.reduce((sum,n)=>sum+(Array.isArray(rate)?rate[n-1]:rate),0);
  const night=t=>t<'06:00'||t>='22:00'?15:0;
  const fare=base ? (base+(b.payment_method==='Card to driver'?5:0))*(round?2:1)+night(b.pickup_time)+(round?night(b.return_time):0) : 0;
  return Object.assign(b,{
    id:'DCG-'+local(Date.now()).slice(2,10).replaceAll('-','')+'-'+crypto.randomUUID().slice(0,8).toUpperCase(),
    status:'New',created_at:new Date().toISOString(),passengers:total,vehicles_required:vans,
    passenger_distribution:split.join(' + '),vehicle:vans>1?vans+' Comfort Vans':b.vehicle,
    luggage:count('hand_luggage',10)+count('large_luggage',10),small_luggage:0,
    child_seats:[children&&children+' booster seat(s)',babies&&babies+' baby seat(s)'].filter(Boolean).join(' + ')||'None requested',
    estimated_fare:fare
  });
}
const logo='<img width="100" src="/assets/images/disneyluxe-paris-transfers.png" alt="Disneyluxe Paris Transfers">';
const fareLabel=b=>b.estimated_fare?'€'+b.estimated_fare:'Custom quote';
function details(b) {
  return Object.entries(b).filter(([,v])=>v!=='').map(([k,v])=>k.replaceAll('_',' ')+': '+(k==='estimated_fare'?'':'')+v).join('\n');
}
function whatsapp(b,kind) {
  const customer=kind!=='Request';
  const phone=customer?b.phone.replace(/\D/g,''):'33634040444';
  const intro=customer?'Hello '+b.first_name+',\n*TRANSFER '+kind.toUpperCase()+'*':'*NEW TRANSFER REQUEST*';
  const end=kind==='Reminder'?'Please be ready 10 minutes early.':customer?'Please reply CONFIRMED if all details are correct.':'';
  return 'https://wa.me/'+phone+'?text='+encodeURIComponent([intro,details(b),end].join('\n'));
}
function success(b) {
  return html(`<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width, initial-scale=1"><title>Booking received</title>
  <link rel=stylesheet href="/assets/css/site.css"><link rel=stylesheet href="/assets/css/enhancements.css"><link rel=stylesheet href="/assets/css/responsive.css">
  <body class="success-page"><main class="success-card">${logo}<p class="eyebrow coral">Request received</p>
  <h1>Thank you, ${esc(b.first_name)}.</h1><p>Your reference is <strong>${b.id}</strong>. Your booking is safely stored and ready for our team to confirm.</p>
  <div class="success-route">${esc(b.pickup_location)} → ${esc(b.dropoff_location)}</div>
  <div class="success-booking-summary">${[['Passengers',b.passengers],['Vehicles',b.vehicles_required],['Guest split',b.passenger_distribution],['Estimated fare',fareLabel(b)]].map(([label,value])=>`<span><small>${label}</small><b>${value}</b></span>`).join('')}</div>
  <a class="button whatsapp-button" href="${whatsapp(b,'Request')}" target="_blank" rel="noopener">Send full details on WhatsApp</a><a class="text-button" href="/">Return home</a></main>`);
}
function adminPage(title,body,csrf,refresh=false) {
  return html(`<!doctype html><html lang=en><meta charset=utf-8><meta name=viewport content="width=device-width, initial-scale=1">
  ${refresh?'<meta http-equiv="refresh" content="60">':''}<title>${title}</title>
  <style>body{font:16px/1.6 system-ui;background:#f2f6fc;color:#14284b;margin:4% auto;padding:0 4%;max-width:1100px}
  nav,form,article{display:flex;align-items:center;flex-wrap:wrap;gap:12px}article,pre,section{background:white;padding:20px;border-radius:16px;margin:12px 0;overflow-wrap:anywhere}
  pre{white-space:pre-wrap;font:inherit}a{color:#145ba5}button,input,select{font:inherit;border:1px solid #bccada;padding:9px;border-radius:8px}
  button{background:#163668;color:white;cursor:pointer}article strong{flex:1;min-width:180px}@media print{nav,form,button,a{display:none}article{break-inside:avoid}body{margin:0;padding:0}}</style>
  ${logo}${csrf?`<nav><a href="dashboard.php">Bookings</a><a href="tomorrow-report.php">Tomorrow’s trips</a><a href="/">Website</a><form method=post action="logout.php">${csrf}<button>Log out</button></form></nav>`:''}
  <h1>${title}</h1>${body}</html>`);
}
function row(b) {
  return `<article><strong>${esc(b.pickup_date)} · ${esc(b.pickup_time)}<br>${esc(b.first_name)} ${esc(b.last_name)}<br>${esc(b.pickup_location)} → ${esc(b.dropoff_location)}</strong>
  <span>${b.passengers} guests · ${b.estimated_fare} · ${esc(b.status)}</span>
  <a href="view.php?id=${b.id}">${b.id}</a><a href="trip-sheet.php?id=${b.id}">Trip sheet</a><a href="${whatsapp(b,'Reminder')}">WhatsApp reminder</a></article>`;
}
async function desk(path,query,db,form,csrf) {
  const id=form?.get('id')||query.get('id')||'';
  if(path==='update.php'&&form) {
    const status=form.get('status');
    if(!statuses.includes(status)) fail('Invalid status.');
    await db.prepare("UPDATE bookings SET data=json_set(data,'$.status',?) WHERE id=?").bind(status,id).run();
    return redirect('/admin/view.php?id='+encodeURIComponent(id));
  }
  if(['view.php','trip-sheet.php'].includes(path)) {
    const item=await db.prepare('SELECT data FROM bookings WHERE id=?').bind(id).first();
    if(!item) return html('Booking not found',404);
    const b=JSON.parse(item.data);
    const controls=`<form method=post action="update.php">${csrf}<input type=hidden name=id value="${b.id}">
    <select name=status>${statuses.map(s=>`<option ${s===b.status?'selected':''}>${s}</option>`).join('')}</select><button>Update status</button></form>
    <nav>${b.status==='Confirmed'?`<a href="${whatsapp(b,'Confirmed')}">Send confirmation on WhatsApp</a>`:''}
    <a href="${whatsapp(b,'Reminder')}">Send reminder</a><a href="trip-sheet.php?id=${b.id}">Trip sheet</a></nav>`;
    return adminPage(b.id,(path==='view.php'?controls:'<button onclick="print()">Print trip sheet</button>')+'<pre>'+esc(details(b))+'</pre>',csrf);
  }
  const {results}=await db.prepare('SELECT data FROM bookings ORDER BY rowid DESC').all();
  const all=results.map(r=>JSON.parse(r.data));
  const active=all.filter(b=>['New','Confirmed'].includes(b.status)).sort((a,b)=>(a.pickup_date+a.pickup_time).localeCompare(b.pickup_date+b.pickup_time));
  const tomorrow=new Date(Date.parse(local(Date.now()).slice(0,10))+86400000).toISOString().slice(0,10);
  const list=items=>items.map(row).join('')||'<p>No trips.</p>';
  if(path==='tomorrow-report.php') {
    const date=query.get('date')||tomorrow;
    return adminPage('Trips report · '+esc(date),`<form><input type=date name=date value="${esc(date)}"><button>Show trips</button><button type=button onclick="print()">Print</button></form>`+list(active.filter(b=>b.pickup_date===date)),csrf);
  }
  const filter=query.get('status')||'All';
  const matching=s=>all.filter(b=>s==='All'||b.status===s);
  const alerts=active.filter(b=>{
    const delta=pickupTime(b.pickup_date,b.pickup_time)-Date.now();
    return delta>=-21600000&&delta<=86400000;
  });
  return adminPage('Bookings',`<h2>Pickup alerts · past 6 hours and next 24 hours</h2>${list(alerts)}
  <h2>Tomorrow’s trips (${active.filter(b=>b.pickup_date===tomorrow).length})</h2><h2>${esc(filter)} bookings</h2>
  <nav>${['All',...statuses].map(s=>`<a href="?status=${s}">${s} (${matching(s).length})</a>`).join('')}</nav>${list(matching(filter))}`,csrf,true);
}
async function handle(request,env) {
  const url=new URL(request.url);
  const path=url.pathname;
  if(path.startsWith('/assets/')) {
    url.pathname=path.slice(7);
    return env.ASSETS.fetch(new Request(url,request));
  }
  const cookies=Object.fromEntries((request.headers.get('Cookie')||'').split(/;\s*/).map(s=>s.split('=')));
  const token=cookies['__Host-csrf'];
  const csrf=/^[a-f0-9-]{36}$/.test(token||'')?token:crypto.randomUUID();
  const field='<input type=hidden name=csrf value="'+csrf+'">';
  const sessionCookie=cookie('csrf',csrf,86400);
  let form;
  if(request.method==='POST') {
    if(request.headers.get('Origin')!==url.origin||!token) return html('Invalid origin',403);
    if(Number(request.headers.get('Content-Length'))>65536) return html('Form too large',413);
    form=await request.formData();
    if(form.get('csrf')!==csrf||csrf!==token) return html('Reload the page and try again.',403);
  } else if(request.method!=='GET'&&request.method!=='HEAD') return html('Method not allowed',405);
  if(path==='/'||path==='/index.php') return html(home.replaceAll('__CSRF__',csrf).replaceAll('__YEAR__',local(Date.now()).slice(0,4)),200,sessionCookie);
  if(path==='/admin') return redirect('/admin/');
  if(path!=='/book.php'&&!path.startsWith('/admin/')) return html('Not found',404);
  const db=env.DB;
  const init=()=>db.prepare('CREATE TABLE IF NOT EXISTS bookings(id TEXT PRIMARY KEY,data TEXT NOT NULL)').run();
  if(path==='/book.php') {
    if(!form) return redirect('/#book');
    const b=booking(form);
    await init();
    await db.prepare('INSERT INTO bookings(id,data) VALUES (?,?)').bind(b.id,JSON.stringify(b)).run();
    return success(b);
  }
  if(!env.ADMIN_PASSWORD) return html('Admin access is not configured.',503);
  const route=path.slice(7);
  const sign=expiry=>signature(env.ADMIN_PASSWORD,'admin:'+expiry+':'+csrf);
  if(route==='logout.php'&&form) return redirect('/admin/',cookie('admin','',0));
  if(route===''||route==='index.php') {
    if(form&&form.get('password')===env.ADMIN_PASSWORD) {
      const expiry=Date.now()+28800000;
      return redirect('/admin/dashboard.php',cookie('admin',expiry+'.'+await sign(expiry),28800));
    }
    return html(`<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width, initial-scale=1"><title>Operations portal</title><link rel=stylesheet href="/assets/css/admin.css"><body class="login-page"><form class="login-card" method=post>${logo}<h1>Welcome back</h1>${form?'Incorrect password.':''}${field}<label>Password<input name=password type=password required autocomplete=current-password></label><button>Open dashboard</button><a href="/">Back to website</a></form>`,form?401:200,sessionCookie);
  }
  const [expiry,mac]=(cookies['__Host-admin']||'').split('.');
  if(!(Number(expiry)>Date.now())||mac!==await sign(expiry)) return redirect('/admin/');
  await init();
  return desk(route,url.searchParams,db,form,field);
}
export default {
  async fetch(request,env) {
    try { return await handle(request,env); }
    catch(error) {
      if(error instanceof Response) return error;
      return html('Unable to process your request. Please try again later.',500);
    }
  }
};
