/* AUTOGENERISANO: build/product.py iz dizajnerovog HTML fajla (v216). Ne menjati ručno. */
(() => {
const holder = document.getElementById('rmg-product-data');
if (!holder) return;
const cfg = JSON.parse(holder.textContent), data = [], productCopy = [];
data[cfg.id] = cfg.data;
productCopy[cfg.id] = cfg.copy;
const $ = s => document.querySelector(s),
  $$ = s => [...document.querySelectorAll(s)];
const reduce = matchMedia('(prefers-reduced-motion: reduce)');
const attr = s => String(s).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;');
const icons = {
  cart: 'M2 3h2l2.4 12h12.8L22 6H5M6.4 15Q4 15 4 17Q4 18.6 6.5 18.6H19M10.1 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0 M19.9 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0',
  menu: 'M3 5h18M3 12h18M3 19h18',
  close: 'M5 5l14 14M19 5L5 19',
  prev: 'M14.5 5L7.5 12l7 7',
  next: 'M9.5 5l7 7-7 7',
  pause: 'M9 5v14M15 5v14',
  play: 'M7 4l12 8-12 8z',
  plus: 'M5 12h14M12 5v14',
  minus: 'M5 12h14',
  shield: 'M12 2c3 2 6 3 9 3v6c0 5-4 9-9 11-5-2-9-6-9-11V5c3 0 6-1 9-3ZM8.5 11.7l2.5 2.5 5-5',
  truck: 'M2 16.5V6a2 2 0 0 1 2-2h10v13H8m-5 0H2 M14 8h4.5l3.5 5v4h-2.5M14 17h1 M8.2 17.5a2.2 2.2 0 1 1-4.4 0 2.2 2.2 0 1 1 4.4 0M19.5 17.5a2.2 2.2 0 1 1-4.4 0 2.2 2.2 0 1 1 4.4 0',
  support: 'M3 13v-2a9 9 0 0 1 18 0v5a5 5 0 0 1-5 5h-3M3 11h2a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-.5A1.5 1.5 0 0 1 3 16.5ZM21 11h-2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1M11 21h2',
  vehicles: 'M4 10l2.1-5a2 2 0 0 1 1.8-1h8.2a2 2 0 0 1 1.8 1L20 10m-16 0h16l1.5 2v6H2.5v-6L4 10Zm1 8v2m14-2v2M6 14h2m8 0h2M2 9h2m16 0h2',
  kids: 'M9 5V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1m-5 0h4a6 6 0 0 1 6 6v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-9a6 6 0 0 1 6-6ZM8 21v-6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v6M10 9h4M9 16h6',
  pets: 'M12 11c-2.5 0-3.6 2.5-5.4 4.5C4 18.5 6 22 9 21c2-.6 4-.6 6 0 3 1 5-2.5 2.4-5.5C15.6 13.5 14.5 11 12 11ZM6 10a2 2.5 -20 1 1-4 1 2 2.5 -20 1 1 4-1ZM22 11a2 2.5 20 1 1-4-1 2 2.5 20 1 1 4 1M11 5.5a2 2.7 0 1 1-4 0 2 2.7 0 1 1 4 0M17 5.5a2 2.7 0 1 1-4 0 2 2.7 0 1 1 4 0'
};
const icon = k => '<svg viewBox="0 0 24 24" class="icon" aria-hidden="true"><path d="' + icons[k] + '"/></svg>';
// Shared, category-specific screen layers over the exported iOS chrome.
const rmScreens=(()=>{
 const base=cfg.app+'/', blue='var(--blue)', street=base+'streets.webp';
 const photo={emma:[81,245],lucas:[189,469],dog:[174.5,181.5]};
 function pin(type){
   const car=type==='vehicles', [x,y]=photo[type]||[0,0];
   return '<circle cy="2" r="26" fill="#132238" opacity=".14"/><circle r="25" fill="white" stroke="#18181a"/>'+
    (car?`<circle r="23" fill="${blue}"/><path d="${icons.vehicles}" transform="translate(-15 -15) scale(1.25)" fill="none" stroke="white" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>`:
    `<image href="${base}${type==='cat'?'cat.jpg':'map.webp'}" x="${-x||-34}" y="${-y||-34}" width="${x?300:68}" height="${y?650:68}" style="clip-path:circle(23px at ${x||34}px ${y||34}px) fill-box"/>`);
 }
 const badge=t=>`<svg viewBox="-27 -27 54 54" aria-hidden="true">${pin(t)}</svg>`;
 const timing=(sec,offset=sec/4)=>`dur="${sec}s" begin="-${offset}s" repeatCount="indefinite" calcMode="spline" keyTimes="0;.5;1" keySplines=".38 0 .62 1;.38 0 .62 1"`;
 const move=(t,path,time,range='0;1;0')=>`<g><animateMotion path="${path}" keyPoints="${range}" ${time}/>${pin(t)}</g>`;
 const overlay=(body,cls='')=>`<svg class="rm-motion ${cls}" viewBox="0 0 300 650" aria-hidden="true" fill="#151519">${body}</svg>`;
 const label=(x,y,s,size=12,color='#171719')=>`<text x="${x}" y="${y}" text-anchor="middle" fill="${color}" font-size="${size}" font-weight="550">${s}</text>`;
 function trackingArt(kind){
   const type={vehicles:'vehicles',kids:'emma',pets:'dog'}[kind];
   return `<svg class="pd-route rm-motion" viewBox="0 0 720 280" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
    <image width="720" height="280" href="${base}blocks.svg"/>
    <g><animateMotion path="M380 149 H425 Q433 149 439 143 L489 93 Q494 88 502 88 H640" keyPoints="0;1;0" ${timing(44)}/>
     <circle r="52" fill="${blue}" opacity=".1"/><g transform="scale(1.42)">${pin(type)}</g>
    </g></svg>`;
 }
 const north='M48 183 C65 130 106 126 140 148 S230 155 246 134', south='M90 228 C120 199 170 242 218 212 S250 212 261 224';
 function live(kind){
   const compact=kind==='all';
   const maps={
    vehicles:compact?history('vehicles',true):move('vehicles','M143 260 L143 50',timing(42)),
    kids:move('emma','M64 148 H114 Q122 148 122 157 V196',timing(36,4))+move('lucas','M238 219 L199 219 Q189 219 189 209 V145',timing(44,6)),
    pets:`<path fill="#d7ecd6" d="M15 183L51 121 128 112 173 138 254 109 295 177 283 243 221 283 136 272 80 300 14 253Z"/>
     <path fill="#badfee" d="M13 235Q33 197 68 215T113 277L81 295 12 254Z"/>
     <path d="${north} ${south} M130 142 Q163 199 136 220 M198 160 Q211 206 250 207" fill="none" stroke="white" stroke-width="5"/>
     ${label(146,186,'Memorial Park',10,'#508061')}${move('dog',north,timing(44,3))}${move('cat',south,timing(36,10))}`
   };
   const content=compact?Object.entries(maps).map(([name,body])=>`<g data-map="${name}">${body}</g>`).join(''):`<g transform="translate(0 120)">${maps[kind]}</g>`;
   return `<img src="${base}map.webp" alt="Live GPS map for ${kind}"><img class="live-base" src="${street}" alt="">`+overlay(content,compact?'selector-map':'');
 }
 const layer=(name,alt,body)=>`<img src="${base}${name}.webp" alt="${alt}">`+overlay(body);
 const streets=(y,h)=>`<image href="${street}" width="300" height="650" style="clip-path:inset(${y}px 0 ${650-y-h}px 0)"/>`;
 function zone(kind){
   const kids=kind==='kids',pets=kind==='pets', place=kids?'School':pets?'Home':'Work';
   const names=kids?['Emma','Lucas']:pets?['Dog','Cat']:['Vehicle'];
   const first=kids?'emma':pets?'dog':'vehicles';
   return layer('zone',place+' safe zone for '+kind,`${streets(93,288)}
    <circle cx="150" cy="236" r="96" fill="${blue}" fill-opacity=".11" stroke="${blue}" stroke-width="1.7"/>
    <circle cx="150" cy="236" r="5" fill="${blue}" stroke="white" stroke-width="2"/>
    ${move(first,'M174 203 H219 Q235 203 235 188 V140',timing(kids||pets?32:24,4))}
    ${names.length>1?move(kids?'lucas':'cat','M81 232 Q96 286 158 288',timing(38,7)):''}
    <rect x="10" y="407" width="218" height="45" fill="white"/>${label(134,432,place,15)}
    <rect x="10" y="477" width="280" height="153" fill="white"/>
    ${names.map((n,i)=>`<rect x="${18+74*i}" y="488" width="68" height="22" rx="11" fill="#eaf4ff"/>${label(52+i*74,503,n,11,'#005ace')}`).join('')}
    ${label(38,548,'Radius',12,'#666')}${label(256,548,pets?'150 ft':'500 ft')}
    ${label(52,581,'Entry alerts',12,'#666')}${label(267,581,'On',12,blue)}`);
 }
 function history(kind,compact=false){
   const path=compact?'M38 220 H119 Q132 220 132 207 V186 Q132 173 145 173 H210 Q224 173 224 160 V131':kind==='vehicles'?'M48 339 L131 337 Q143 337 143 325 V245 Q143 235 153 235 H208 Q224 235 224 219 V137':'M128 404 L215 279 L167 261 H145 Q142 261 142 258 V152';
   const time=timing(44);
   const location=kind==='vehicles'
     ? `<g transform="translate(224 ${compact?131:137})">${pin('vehicles')}</g>`
     : `<image href="${base}history.webp" width="300" height="650" style="clip-path:circle(21px at 142px 152px)"/>`;
   const body=`${streets(94,310)}
    <g fill="none" stroke-width="3" stroke-linejoin="round">
      <path d="${path}" stroke="#171719"/>
      <path d="${path}" stroke="${blue}" pathLength="1" stroke-dasharray="1 1"><animate attributeName="stroke-dashoffset" values=".9;.1;.9" ${time}/></path>
    </g>
    ${location}
    <g><animateMotion path="${path}" keyPoints=".1;.9;.1" ${time}/>
      <circle r="8" fill="white" stroke="#171719" stroke-width="1.5"/><circle r="5" fill="#111"/>
    </g>
    <rect x="50" y="426" width="165" height="36" fill="white"/>${label(135,448,'Trip history',15)}
    <rect x="22" y="521" width="256" height="31" fill="white"/>
    <path d="M30 535H270" stroke="#dfe4ec" stroke-width="4"/>
    <path d="M30 535H270" stroke="${blue}" stroke-width="4" pathLength="1" stroke-dasharray="1 1"><animate attributeName="stroke-dashoffset" values=".9;.1;.9" ${time}/></path>
    <g><animateTransform attributeName="transform" type="translate" values="54 535;246 535;54 535" ${time}/><circle r="9" fill="${blue}" stroke="white" stroke-width="2"/></g>`;
   if(compact) return `<image href="${base}history.webp" width="300" height="650"/>${body}`;
   return layer('history','Trip history along Kirby Drive',body);
 }
 function abroad(){
  const bridge='M270 308 L248 282 Q238 267 218 267 H207 Q192 267 182 254 L128 193 Q118 181 100 181 H32';
  return layer('map','Car crossing Peace Bridge from Buffalo, USA to Fort Erie, Canada',`<svg y="95" width="300" height="472" viewBox="0 0 300 472">
   <defs><pattern id="blocks-erie" width="36" height="24" patternUnits="userSpaceOnUse" patternTransform="rotate(-12)"><rect width="36" height="24" fill="#f1f1ef"/><path d="M36 0H0V24" stroke="white" stroke-width="3" fill="none"/></pattern></defs>
   <rect width="300" height="472" fill="url(#blocks-erie)"/>
   <path fill="#dcebd9" d="M0 0H104L127 82 61 103 0 86ZM0 219L66 202 98 258 68 291 0 279ZM300 348L244 375 257 439H300ZM300 96L250 111 267 161 300 155Z"/>
   <path d="M-5 140L130 113 M35 0L76 176 52 293 M0 252L105 227 M181 177L300 150 M178 243L300 217 M201 310L300 289 M230 0L263 131 245 251 300 351 M198 290L252 472" stroke="white" stroke-width="6" fill="none"/>
   <path fill="#b7def5" d="M153 -5C180 97 110 160 133 235S29 316 -5 321V477H212C156 412 173 366 155 332S202 276 185 216 230 75 205 -5Z"/>
   <path d="M179 -5C205 92 136 156 159 225S75 309 84 477" stroke="#759eb6" stroke-dasharray="5 5" fill="none"/>
   <path d="${bridge}" stroke="#d4d5d5" stroke-width="10" fill="none"/>
   <path d="${bridge}" stroke="white" stroke-width="8" fill="none"/>
   ${label(72,71,'CANADA',14,'#536650')}${label(242,389,'USA',14,'#596275')}
   ${label(68,130,'Fort Erie',16)}${label(232,343,'Buffalo',16)}
   ${label(70,396,'Lake Erie',12,'#437595')}
   <g transform="translate(174 95) rotate(-78)">${label(0,0,'Niagara River',10,'#437595')}</g>
   ${move('vehicles',bridge,timing(38,3))}
   </svg>`);
 }
 function sheet(details){
   let content=details?`<rect y="88" width="300" height="176" fill="white"/><g transform="translate(150 154) scale(1.8)">${pin('vehicles')}</g>${label(150,226,'Vehicle',17)}${label(150,250,'GPS Tracker for Vehicles',11,'#606069')}`:
    `<rect y="87" width="300" height="387" fill="white"/>${['emma','vehicles','lucas','cat','dog'].map((t,i)=>`<g transform="translate(0 ${133+72*i})"><g transform="translate(42 0)">${pin(t)}</g><text x="79" y="-2" font-size="14" font-weight="600">${['Emma','Vehicle','Lucas','Luna','Boromir'][i]}</text><text x="79" y="15" font-size="10" fill="#626267">GPS Tracker for ${['Kids','Vehicles','Kids','Pets','Pets'][i]}</text><path d="M18 35H282" stroke="#eee"/><path d="M270 -5l5 5-5 5" stroke="#888" fill="none"/></g>`).join('')}`;
   return `<svg class="device-sheet" viewBox="0 0 300 650" aria-hidden="true">${content}</svg>`;
 }
 const render=(kind,mode)=>mode==='zone'?zone(kind):mode==='history'?history(kind):mode==='abroad'?abroad():live(kind);
 return {render,live,trackingArt,badge,sheet};
})();

// Suspend SVG timelines in hidden panels and thumbnail previews.
(()=>{
 const watched=new Set();
 function sync(node){
   const pause=reduce.matches || !watched.has(node) || node.closest('.pd-thumbs,.ios-view:not(.is-active)');
   if(pause) node.pauseAnimations(); else node.unpauseAnimations();
 }
 const observer=new IntersectionObserver(entries=>entries.forEach(e=>{
   if(e.isIntersecting && e.target.isConnected) watched.add(e.target);
   else watched.delete(e.target);
   sync(e.target);
 }));
 const scan=n=>{
   if(n.nodeType!==1)return;
   if(n.matches('svg.rm-motion:not(.selector-map)'))observer.observe(n);
   n.querySelectorAll('svg.rm-motion:not(.selector-map)').forEach(el=>observer.observe(el));
 };
 new MutationObserver(changes=>{
  for(const change of changes){
    change.addedNodes.forEach(scan);
    if(change.target.matches?.('.ios-view'))change.target.querySelectorAll('svg.rm-motion').forEach(sync);
  }
  for(const el of watched)if(!el.isConnected){watched.delete(el);observer.unobserve(el)}
 }).observe(document.body,{subtree:true,childList:true,attributes:true,attributeFilter:['class']});
 document.addEventListener('DOMContentLoaded',()=>reduce.addEventListener('change',()=>watched.forEach(sync)));
})();
function accordion(buttons,onOpen,initialIndex,{requireOpen=false}={}){
 function select(index){
  buttons.forEach((item,i)=>{
    const open=i===index;
    const panel=document.getElementById(item.getAttribute('aria-controls'));
    item.setAttribute('aria-expanded',String(open));
    if(requireOpen) item.setAttribute('aria-disabled',String(open));
    panel.setAttribute('aria-hidden',String(!open));
    panel.inert=!open;
  });
  if(index>=0) onOpen?.(index);
 }
 if(initialIndex!==undefined) select(initialIndex);
 buttons.forEach((button,i)=>button.onclick=()=>{
  const expanded=button.getAttribute('aria-expanded')==='true';
  if(requireOpen && expanded) return;
  select(expanded ? -1 : i);
 });
}
const rmProduct = (() => {
 const root = $('#product-page');
 const svg = path => '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="'+path+'"/></svg>';
 const tick=svg('M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M7 12l3 3 7-7');
 const expand=svg('M14 4h6v6m0-6-7 7M4 14v6h6m-6 0 7-7');
 const paths={
  live:'M12 2v5m0 10v5M2 12h5m10 0h5M20 12a8 8 0 1 1-16 0 8 8 0 1 1 16 0M13 12a1 1 0 1 1-2 0 1 1 0 0 1 2 0',
  zone:'M4 17h16l-2-4V9a6 6 0 0 0-12 0v4zM10 20q2 3 4 0',
  battery:'M4 6h14q2 0 2 2v8q0 2-2 2H4q-2 0-2-2V8q0-2 2-2m19 4v4M6 10v4m4-4v4m4-4v4',
  water:'M12 2Q5 11 5 15a7 7 0 0 0 14 0Q19 11 12 2M9 15q0 2 2 3',
  magnet:'M4 11V3h5v8a3 3 0 0 0 6 0V3h5v8a8 8 0 1 1-16 0M4 7h5m6 0h5',
  phone:'M6 3h12v18H6zM11 18h2M2 2l20 20',
  share:'M9 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0M21 5a3 3 0 1 1-6 0 3 3 0 1 1 6 0M21 19a3 3 0 1 1-6 0 3 3 0 1 1 6 0M9 11l6-5M9 13l6 5',
  signal:'M4 20v-3m5 3v-7m5 7V9m5 11V4',paw:icons.pets,
  pulse:'M2 12h5l3-9 4 18 3-9h5',history:'M3 5v5h5M3 10a9 9 0 1 1 1 7M12 7v5l4 2'
 };
 const specGroups=[
  [0,paths.battery],[2,paths.live],
  [4,'M12 2 3 7v10l9 5 9-5V7L12 2Zm-9 5 9 5 9-5m-9 5v10M7.5 4.5l9 5'],
  [3,icons.shield],[1,paths.signal]
 ];
 const go=(num,txt)=>'<button type="button" class="pd-round" aria-label="'+txt+'" data-step="'+num+'">'+icon(num<0?'prev':'next')+'</button>';
 const arrows=go(-1,'Previous image')+go(1,'Next image');
 const faqItem=([question,answer],i)=>`
  <div class="pd-question">
   <button type="button" aria-expanded="false" aria-controls="pd-answer-${i}">${question}${icon('next')}</button>
   <div id="pd-answer-${i}" class="pd-answer" aria-hidden="true" inert>
    <div><p>${answer}</p></div>
   </div>
  </div>`;
 const featureControl='<svg class="pd-toggle" aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 8h8"/><path class="vertical" d="M8 4v8"/></svg>';
 const mobileSpecs=matchMedia('(max-width:767px)');
 let railObserver;
 function render(id) {
  railObserver?.disconnect();
  mobileSpecs.onchange=null;
  document.querySelectorAll('header .catalog-toggle').forEach(b=>{
    if(id>=0)b.setAttribute('aria-current','page');
    else b.removeAttribute('aria-current');
  });
  const d=data[id], c=productCopy[id];
  let count=1, months=cfg.months, slide=0;
  const img='<img class="pd-device" src="'+d.device+'" alt="'+attr(d.alt.device||c.title)+'">';
  const steps=['Activate your tracker to start service.', ['Place the tracker in your vehicle.', 'Put the tracker in your child’s backpack.', 'Attach the tracker to your pet’s collar.'][id],['Check the map to find your car.', 'Set a safe zone around school or home.', 'Check the map to see where they go.'][id]];
  const highlights=[['live','zone','battery','water','magnet'],['live','zone','phone','share','signal'],['paw','live','zone','pulse','history']][id];
  const phone=(screen,finish="silver")=>`<div class="pd-phone pro18 ${finish}"><div class="tour-screen">${rmScreens.render(d.slug,screen)}</div></div>`;
  const mapArt=rmScreens.trackingArt(d.slug);
  // Bez galerije na proizvodu prikazuje se samo slika uređaja.
  const media=d.gallery && d.gallery.length ? d.gallery : [{src:d.device,thumb:d.device,alt:d.alt.device||c.title}];
  const railArrow=(dir,name)=>`<button class="pd-rail-arrow" aria-label="${name} thumbnails" data-dir="${dir}">${icon(dir<0?'prev':'next')}</button>`;
  const art=(i,thumb)=>`<img class="pd-art" src="${thumb?media[i].thumb:media[i].src}" width="${thumb?320:2000}" height="${thumb?320:2000}" alt="${thumb?'':attr(media[i].alt)}" draggable="false">`;
  const qs=s=>root.querySelector(s);
  const all=s=>Array.from(root.querySelectorAll(s));

  qs('.pd-gallery').innerHTML=`<div class="pd-frame"><div class="pd-scene">${art(0)}</div>${arrows}<button class="pd-round pd-expand" aria-label="Enlarge photo">${expand}</button></div>
     <div class="pd-rail">
      ${railArrow(-1,'Previous')}
      <div class="pd-thumbs">${media.map((_,i)=>`<button aria-label="Show image ${i+1}: ${attr(media[i].alt)}" aria-pressed="${!i}">${art(i,true)}</button>`).join('')}</div>
      ${railArrow(1,'Next')}
     </div>
    `;
  qs('.pd-zoom').innerHTML=`<div class="pd-scene"></div>${arrows}<button aria-label="Close gallery" class="pd-round pd-exit">${icon('close')}</button>`;
  qs('.pd-how').insertAdjacentHTML('afterbegin',mapArt);
  accordion(all('.pd-question > button'));
  function renderSpecs(){
   const mobile=mobileSpecs.matches;
   qs('.pd-spec-grid').innerHTML=specGroups.map(([index,path])=>{
    const [title,rows]=c.specs[index];
    const list=`<dl>${rows.map(([k,v])=>`<div><dt>${attr(k)}</dt><dd>${attr(v)}</dd></div>`).join('')}</dl>`;
    if(!mobile)return `<article><h3>${svg(path)}${attr(title)}</h3>${list}</article>`;
    return `<article><h3><button type="button" aria-expanded="false" aria-controls="pd-spec-${index}">${svg(path)}<span>${attr(title)}</span>${icon('plus')}</button></h3>
     <div class="pd-answer" id="pd-spec-${index}" aria-hidden="true" inert><div>${list}</div></div></article>`;
   }).join('');
   if(mobile)accordion(all('.pd-spec-grid h3 button'));
  }
  mobileSpecs.onchange=renderSpecs;
  renderSpecs();
  const zoom=qs('.pd-zoom');
  const rail=qs('.pd-rail'), strip=qs('.pd-thumbs'), thumbs=all('.pd-thumbs button');
  const [prev,next]=all('.pd-rail-arrow');
  let first=0, slots=6;
  function moveRail(index){
    const last=Math.max(0,thumbs.length-slots);
    first=Math.max(0,Math.min(last,index));
    strip.style.setProperty('--first',first);
    thumbs.forEach((b,i)=>b.inert=i<first||i>=first+slots);
    prev.disabled=first===0;
    next.disabled=first===last;
  }
  function revealThumb(){
    moveRail(Math.max(slide-slots+1,Math.min(first,slide)));
  }
  for(const arrow of [prev,next]) arrow.onclick=()=>moveRail(first+Number(arrow.dataset.dir));
  let touch;
  strip.addEventListener('touchstart',e=>{touch=e.touches[0]},{passive:true});
  strip.addEventListener('touchend',e=>{
    if(!touch)return;
    const dx=touch.clientX-e.changedTouches[0].clientX;
    if(Math.abs(dx)>Math.max(28,Math.abs(touch.clientY-e.changedTouches[0].clientY)))moveRail(first+Math.sign(dx));
    touch=null;
  },{passive:true});
  railObserver=new ResizeObserver(()=>{
    const capacity=Number(getComputedStyle(rail).getPropertyValue('--slots'));
    if(capacity===slots && strip.style.getPropertyValue("--first"))return;
    slots=capacity;
    rail.classList.toggle('overflowing',thumbs.length>slots);
    revealThumb();
  });
  railObserver.observe(rail);
  const show=n=>{
    slide=(n+media.length)%media.length;
    all('.pd-scene').forEach(el=>el.innerHTML=art(slide));
    thumbs.forEach((b,i)=>b.setAttribute('aria-pressed',i===slide));
    revealThumb();
  };
  thumbs.forEach((b,i)=>b.onclick=()=>show(i));
  all('.pd-frame [data-step],.pd-zoom [data-step]').forEach(b=>b.onclick=()=>show(slide+Number(b.dataset.step)));
  qs('.pd-expand').onclick=()=>{show(slide);zoom.showModal()};
  qs('.pd-exit').onclick=()=>zoom.close();
  for (const box of [zoom,qs('.pd-gallery')]){
    let x;
    box.addEventListener('touchstart',e=>{x=rail.contains(e.target)?null:e.touches[0].clientX},{passive:true});
    box.addEventListener('touchend',e=>{if(x===null)return;let dx=e.changedTouches[0].clientX-x;if(Math.abs(dx)>55)show(slide-Math.sign(dx))},{passive:true});
    box.onkeydown=e=>{if(['ArrowLeft','ArrowRight'].includes(e.key)){e.preventDefault();show(slide+(e.key==='ArrowRight'?1:-1));if(strip.contains(e.target))thumbs[slide].focus({preventScroll:true})}}
  }
  const qty=all('.pd-qty button');
  function priceInfo(){
   const plan=cfg.plans[months], unit=plan.price, regular=plan.regular, save=regular>unit?Math.round(100-unit/regular*100):0;
   qs('.pd-cost').innerHTML=`<div><strong>$${(unit*count).toFixed(2)}</strong>${save?`<s>$${(regular*count).toFixed(2)}</s><b>Save ${save}%</b>`:''}</div><small>${months?'Device + '+months+' months of service':'Device only · Subscription sold separately'}</small>`;
   qs('output').textContent=count;
   qty[0].disabled=count===1;
   all('.pd-included li')[2].hidden=!months;
  }
  priceInfo();
  qty.forEach((b,i)=>b.onclick=()=>{count=Math.max(1,count+(i?1:-1));priceInfo()});
  const plans=all('.pd-plans button');
  plans.forEach(b=>b.onclick=()=>{months=Number(b.dataset.months);plans.forEach(x=>x.setAttribute('aria-pressed',x===b));priceInfo()});
  const form=qs('.pd-form');
  all('.pd-actions button').forEach((b,i)=>b.onclick=()=>{
    const plan=cfg.plans[months];
    form.variation_id.value=plan.id;
    form['attribute_pa_starter-package'].value=plan.value;
    form.quantity.value=count;
    form.rmg_go.value=i?'checkout':'cart';
    form.submit();
  });
  function petHistory(){
   const trail='M55 343 C81 285 165 341 209 284 S268 204 213 189 S120 233 81 194 S77 132 128 132';
   const timing='dur="42s" begin="-6s" repeatCount="indefinite" keyTimes="0;.5;1" calcMode="spline" keySplines=".3 0 .7 1;.3 0 .7 1"';
   return `<div class="pd-phone pro18 silver"><div class="tour-screen">
    <img src="${cfg.app}/history.webp" alt="A dog’s route through Memorial Park">
    <svg class="pet-fence rm-motion" viewBox="0 0 300 650" aria-hidden="true">
     <defs>
      <clipPath id="trail-avatar"><circle r="23"/></clipPath>
      <clipPath id="park-bounds"><rect y="94" width="300" height="310"/></clipPath>
      <g id="grove" fill="#a8d3a2"><circle r="9"/><circle cx="12" cy="-7" r="7"/><circle cx="17" cy="6" r="10"/></g>
     </defs>
     <g clip-path="url(#park-bounds)">
      <rect width="300" height="410" fill="#e2efdb"/>
      <path fill="#c9e5c1" d="M0 91H300V134Q201 188 166 112L60 130 0 210ZM0 215Q115 201 88 303L0 345ZM300 222Q208 300 144 343L167 410H300Z"/>
      <path fill="#abd9f1" d="M310 322C287 268 253 274 248 318S148 346 191 409H310ZM-5 120Q75 120 28 170T-5 241Z"/>
      <g fill="none" stroke="white" stroke-width="5">
       <path d="M0 261Q50 266 81 194M124 210Q190 278 142 309M211 189Q202 145 300 104M55 343L82 416M209 284Q167 348 108 405M128 132Q169 129 155 90M209 284Q274 246 309 260"/>
       <path d="${trail}" stroke-width="9"/>
      </g>
      <use href="#grove" x="23" y="291"/><use href="#grove" x="63" y="243"/>
      <use href="#grove" x="169" y="152"/><use href="#grove" x="264" y="176"/>
      <use href="#grove" x="115" y="365"/><use href="#grove" x="202" y="325"/>
      <text x="109" y="264" fill="#437555" font-size="11" text-anchor="middle">Memorial Park</text>
      <path d="${trail}" fill="none" stroke="var(--blue)" stroke-width="4"/>
      <g fill="var(--blue)" stroke="white" stroke-width="2"><circle cx="55" cy="343" r="6"/><circle cx="128" cy="132" r="6"/></g>
      <g>
       <animateMotion path="${trail}" keyPoints=".1;.9;.1" ${timing}/>
       <circle r="8" fill="white" stroke="#171719" stroke-width="1.5"/><circle r="5" fill="#111"/>
      </g>
      <g transform="translate(128 132)">
       <circle r="26" fill="white" stroke="#18181a" stroke-width="1.4"/>
       <image href="${cfg.app}/map.webp" x="-174.5" y="-181.5" width="300" height="650" clip-path="url(#trail-avatar)"/>
      </g>
     </g>
     <rect x="50" y="426" width="165" height="36" fill="white"/>
     <rect x="22" y="499" width="256" height="48" fill="white"/>
     <g text-anchor="middle" font-weight="600">
      <text x="135" y="448" font-size="15">Location history</text>
      <text x="150" y="518" font-size="12">Memorial Park</text>
     </g>
     <path d="M30 535H270" stroke="#dfe4ec" stroke-width="4" stroke-linecap="round"/>
     <path d="M30 535H270" stroke="var(--blue)" stroke-width="4" stroke-linecap="round" pathLength="1" stroke-dasharray="1 1">
      <animate attributeName="stroke-dashoffset" values=".9;.1;.9" ${timing}/>
     </path>
     <g fill="var(--blue)" stroke="white" stroke-width="2">
      <animateTransform attributeName="transform" type="translate" values="54 535;246 535;54 535" ${timing}/>
      <circle r="9"/>
     </g>
    </svg></div></div>`;
  }
  const feature=idx=>{
   const view=[['map','abroad','zone','history'],['map','zone',null,null],['map','zone',null,'history']][id][idx];
   qs('.pd-screen').innerHTML=d.slug==='pets' && idx===2
    ? '<img class="pd-water" src="'+d.water+'" alt="'+attr(d.alt.water||"Golden retriever splashing through shallow water")+'">'
    : d.slug==='pets' && idx===3 ? petHistory()
    : d.slug==='kids' && idx===2
    ? '<img class="pd-sos" src="'+d.sos+'" alt="'+attr(d.alt.sos||"A child pressing the blue-ringed SOS button on the Kids GPS tracker")+'">'
    : d.slug==='kids' && idx===3
    ? '<img class="pd-backpack" src="'+d.backpack+'" alt="'+attr(d.alt.backpack||"A parent slipping the Kids GPS Tracker into a backpack pocket")+'">'
    : view?phone(view):img;
   const trail=qs('.pd-screen svg.pet-fence');
   if(trail && reduce.matches) trail.pauseAnimations();
  };
  accordion(all('.pd-feature button'),feature,0,{requireOpen:true});
  const movie=qs('video'),play=qs('.pd-film button');
  movie.onplay=()=>play.hidden=true;
  movie.onended=()=>play.hidden=false;
  play.onclick=()=>movie.play().catch(()=>play.hidden=true);
  all('.pd-cases button').forEach(b=>b.onclick=()=>all('.pd-cases article').forEach(a=>a.hidden=!a.hidden));
}
 return {render};
})();


rmProduct.render(cfg.id);
})();
