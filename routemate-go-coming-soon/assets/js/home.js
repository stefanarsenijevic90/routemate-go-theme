/* AUTOGENERISANO: build/js.py iz dizajnerovog HTML fajla (v216). Ne menjati ručno. */
(() => {
const holder = document.getElementById('rmg-home-data');
if (!holder) return;
const cfg = JSON.parse(holder.textContent), data = cfg.data;
const $ = s => document.querySelector(s),
  $$ = s => [...document.querySelectorAll(s)];
const reduce = matchMedia('(prefers-reduced-motion: reduce)');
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
$$('[data-icon]').forEach(e => e.insertAdjacentHTML('afterbegin', icon(e.dataset.icon)));
const hero = $('.hero'),
  stage = $('.theater'),
  pause = $('.pause'),
  marker = null;
const heroDurationMs = 3000;
let lastScroll = -1,
  current = 0,
  selected = 0,
  paused = reduce.matches,
  progress = 0,
  then = null,
  visibility = true;
const label = i => 'GPS tracker for ' + data[i].slug;
const geom = [[.66, .377, .724, .45, 1.22], [.728, .415, .888, .65, 1.22], [.573, .418, .72, .39, 1.26]];
const scenes = [];
function photo(parent, d, i) {
  const el = document.createElement('div');
  el.className = 'scene';
  el.dataset.product = d.slug;
  el.innerHTML = '<div class="photo"><div class="imagepan"><div class="canvas"><img alt="" draggable="false"></div></div></div>';
  const canvas = el.querySelector('.canvas'),
    img = canvas.firstChild;
  img.fetchPriority = i ? 'auto' : 'high';
  img.src = d.homeHero || d.hero;
  img.alt = d.heroAlt;
  {
    const pin = document.createElement('span');
    pin.className = 'rmh-pin';
    pin.setAttribute('aria-hidden', 'true');
    pin.innerHTML = '<span class="token"><img alt=""></span><span class="dot"></span>';
    pin.querySelector('img').src = d.device;
    canvas.append(pin);
  }
  parent.insertBefore(el, parent.querySelector('.shade'));
  return el;
}
data.forEach((d, i) => {

  const useCase = new Image();
  useCase.src = d.stage;
  useCase.alt = d.stageAlt;
  useCase.className = d.slug;
  $('.tracker-scenes').append(useCase);
  const img = new Image();
  img.src = d.device;
  img.alt = 'RouteMate GO ' + label(i);
  const layer = document.createElement('span');
  layer.className = 'hardware';
  layer.style.setProperty('--cutout', 'url("' + img.src + '")');
  layer.append(img);
  layer.dataset.model = d.slug;
  $('.rig').append(layer);
  const choice=document.createElement('button');
  choice.type='button';
  const choiceLabel='For '+d.title.toLowerCase();
  choice.setAttribute('aria-label',choiceLabel);
  choice.innerHTML=icon(d.slug)+'<span>'+choiceLabel+'</span>';
  choice.onclick=()=>{if(selected!==i) productAt(i)};
  $('.tracker-picker').append(choice);
});
// Only models with authored hero compositions enter the hero rotation.
data.slice(0,geom.length).forEach((d,i)=>{
  scenes.push(photo(hero,d,i));
  const btn = document.createElement('button');
  btn.className = 'track';
  btn.innerHTML = icon(d.slug) + d.title + '<span class="meter"></span>';
  btn.onclick = () => heroAt(i);
  $('.tracks').append(btn);
});
const tracks = $$('.track'),
  devices = $$('.hardware');
const clamp = (x, a, b) => Math.min(b, Math.max(a, x));
function layout() {
  const small = innerWidth < 768;
  scenes.forEach((s, i) => {
    const photo = s.firstChild,
      canvas = s.querySelector('.canvas'),
      W = photo.clientWidth,
      H = photo.clientHeight;
    if (!W || !H) return;
    let [x, y, tx, ty, z] = geom[i];
    const ratio = i === 0 ? 3200 / 1562 : i === 1 ? 2048 / 1296 : 1.5;
    if (small) {
      tx = i === 1 ? .79 : .5;
      ty = [.42, .61, .37][i];
      z = 1.01;
    }
    const w = Math.max(W * z, H * ratio * (small && i === 1 ? 1.38 : 1)),
      h = w / ratio;
    const offset = clamp(tx * W - x * w, W - w, 0);
    // Anchor the Kids marker to the backpack independently of the photo crop.
    const [fx, fy] = i === 1 ? [.675, .424] : [x, y];
    if (!small && i === 0) ty = Math.min(.45, Math.max(.33, .93 - .39 * h / H));
    // Keep the full marker below the navbar, including its halo and hover zoom.
    {
      const anchor = fy * h + clamp(ty * H - y * h, H - h, 0);
      const room = anchor - parseFloat(getComputedStyle(hero).getPropertyValue('--bar')) - 10;
      s.style.setProperty('--pin-room', Math.max(52, room / 1.55) + 'px');
    }
    canvas.style.cssText = '--fx:' + fx * 100 + '%;--fy:' + fy * 100 + '%;width:' + w + 'px;height:' + h + 'px;left:' + offset + 'px;top:' + clamp(ty * H - y * h, H - h, 0) + 'px';
  });
}
function heroAt(n) {
  current = (n + tracks.length) % tracks.length;
  progress = 0;
  scenes.forEach((s, i) => {
    const show = i === current;
    if (show) s.querySelector('.canvas').style.transform = !paused && !reduce.matches ? 'scale(1.055)' : 'scale(1)';
    s.classList.toggle('on', show);
    s.inert = !show;
    tracks[i].setAttribute('aria-pressed', String(show));
    if (show) tracks[i].style.setProperty('--elapsed', paused ? 1 : 0);
  });
}
// Order confirmation orbit. One step is one position around the ellipse.
let orbitPhase=0, orbitTarget=0, orbitFrame=0;
function poseTrackers(phase) {
  orbitPhase=phase;
  const count=devices.length;
  devices.forEach((device,i)=>{
    const angle=(i-phase)*2*Math.PI/count;
    const depth=(1+Math.cos(angle))/2;
    const x=Math.sin(angle)*(count>3 ? 1.58 : 1);
    const size=.49+.61*depth*depth;
    const visibleHeight=device.dataset.model==="kids" ? .85 : Math.min(1,device.firstElementChild.naturalHeight/device.firstElementChild.naturalWidth || 1);
    const y=.245+.51*depth-(1-visibleHeight)*size*depth/2;
    const style=device.style;
    style.setProperty('--orbit-x',x);
    style.setProperty('--drop',y);
    style.setProperty('--size',size);
    style.setProperty('--fade',Math.min(1,(1-depth)**2*1.78));
    style.setProperty('--plane',Math.round(100*depth));
  });
}
function productAt(n, instant = false) {
  const count=devices.length;
  let delta=n-selected;
  if(Math.abs(delta)>count/2) delta-=Math.sign(delta)*count;
  selected=(n+count)%count;
  devices.forEach((device,i)=>{
    const show=i===selected;
    $('.tracker-scenes').children[i].classList.toggle('shown',show);
    const offset=(i-selected+count)%count;
    device.style.setProperty('--side',offset>count/2 ? offset-count : offset);
    device.setAttribute('aria-hidden',String(!show));
  });
  $$('.tracker-picker button').forEach((btn,i)=>btn.setAttribute('aria-pressed',String(i===selected)));
  stage.dataset.tracker=data[selected].slug;
  const animate=!instant && stage.classList.contains('settled') && !reduce.matches && delta!==0;
  cancelAnimationFrame(orbitFrame);
  if(!animate){
    poseTrackers(orbitTarget=selected);
    return;
  }
  orbitTarget+=delta;
  const start=orbitPhase,begin=performance.now(),duration=1400*Math.max(1,Math.abs(orbitTarget-start));
  function turn(now){
    const t=clamp((now-begin)/duration,0,1);
    if(t===1 || reduce.matches || !stage.classList.contains('settled')){
      poseTrackers(orbitTarget=selected);
      return;
    }
    const eased=(1-Math.cos(Math.PI*t))/2;
    poseTrackers(start+(orbitTarget-start)*eased);
    orbitFrame=requestAnimationFrame(turn);
  }
  orbitFrame=requestAnimationFrame(turn);
}
function playIcon() {
  pause.innerHTML = icon(paused ? 'play' : 'pause');
  pause.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
  tracks[current].style.setProperty('--elapsed', paused ? 1 : progress);
}
pause.onclick = () => {
  paused = !paused;
  playIcon();
};
document.addEventListener('visibilitychange', () => { then = null; });
function frame(t) {
  if (!heroInView) return;
  const dt = t - (then ?? t);
  then = t;
  if (!document.hidden) {
    if (!paused && visibility) {
      const elapsed = progress * heroDurationMs + dt;
      if (elapsed >= heroDurationMs) heroAt(current + Math.floor(elapsed / heroDurationMs));
      progress = (elapsed % heroDurationMs) / heroDurationMs;
      tracks[current].style.setProperty('--elapsed', progress);
      scenes[current].querySelector('.canvas').style.transform = 'scale(' + (1.055 - .055 * (1 - Math.pow(1 - progress, 2))) + ')';
    }
    if (!reduce.matches && scrollY < hero.offsetHeight && lastScroll !== scrollY) {
      lastScroll = scrollY;
      hero.querySelectorAll('.imagepan').forEach(p => p.style.transform = 'translate3d(0,' + Math.max(0, scrollY * .145) + 'px,0)');
    }

  }
  heroFrame = requestAnimationFrame(frame);
}
let heroInView = false, heroFrame;
new IntersectionObserver(([entry]) => {
  hero.classList.toggle("in-view",entry.isIntersecting);
  if (entry.isIntersecting && !heroInView) {
    then = null;
    heroFrame = requestAnimationFrame(frame);
  }
  if (!entry.isIntersecting) cancelAnimationFrame(heroFrame);
  heroInView = entry.isIntersecting;
}).observe(hero);
new IntersectionObserver(([e]) => visibility = e.isIntersecting, {
  threshold: .35
}).observe(hero);
// Tracker Motion. Use the same Figma map and street layer as the app tour.
(() => {
  const screen = stage.querySelector('.tour-screen');
  screen.innerHTML=rmScreens.live('all');
  const motionMap=screen.querySelector('.selector-map');
  const box=stage.parentElement;
  const rig=stage.querySelector('.rig');
  // Resolve the scale ratio on resize only, keeping animation frames free of layout reads.
  rig.style.setProperty('--pairs',Math.max(1,Math.floor(devices.length/2)));
  const phone=rig.querySelector('.live-preview');
  const sizing=new ResizeObserver(()=>{
    const initial=parseFloat(getComputedStyle(devices[0]).width);
    if(initial) rig.style.setProperty('--ratio',parseFloat(getComputedStyle(phone).width)/initial);
  });
  sizing.observe(phone);
  sizing.observe(devices[0]);
  const heading=stage.querySelector('#productsTitle');
  const entryDuration=950, rowHold=320, travelDuration=1650;
  let active=false,raf=0,startTime=null,finished=false;
  function smooth(x,a,b){
    const t=clamp((x-a)/(b-a),0,1);
    return t*t*(3-2*t);
  }
  function render(entry,travel){
    const lift=smooth(entry,0,.88);
    stage.style.setProperty('--lift',lift);
    stage.style.setProperty('--spread',smooth(entry,.14,.92));
    stage.style.setProperty('--stack',smooth(travel,0,.96));
    stage.style.setProperty('--slide',smooth(travel,0,1));
    stage.style.setProperty('--phone-in',lift*smooth(travel,.24,.88));
    stage.style.setProperty('--scene',lift*smooth(travel,.1,.94));
    stage.classList.toggle('settled',travel>=.96);
    const reveal=lift*smooth(travel,.80,1);
    stage.style.setProperty('--reveal',reveal);
    stage.classList.toggle("is-arriving",travel<.96 || reveal<.15);
  }
  // The heading starts a single clock. Scrolling never drives or pauses it.
  function draw(time){
    const elapsed=time-startTime;
    const entry=clamp(elapsed/entryDuration,0,1);
    const travel=clamp((elapsed-entryDuration-rowHold)/travelDuration,0,1);
    render(entry,travel);
    finished=travel===1;
    if(!finished) raf=requestAnimationFrame(draw);
  }
  function start(instant=false){
    if(finished) return;
    if(instant || reduce.matches){
      cancelAnimationFrame(raf);
      finished=true;
      render(1,1);
    } else if(startTime===null){
      startTime=performance.now();
      raf=requestAnimationFrame(draw);
    }
  }
  function onHeadingRise(event){
    if(event.animationName==='rmk-rise') start();
  }
  heading.addEventListener('animationstart',onHeadingRise);
  heading.addEventListener('animationcancel',onHeadingRise);
  function sync(){
    if(active && !reduce.matches) motionMap.unpauseAnimations();
    else motionMap.pauseAnimations();
    if(reduce.matches) start(true);
  }
  new IntersectionObserver(([entry])=>{
    active=entry.isIntersecting;
    sync();
    // A restored scroll position can skip the heading altogether.
    if(active && heading.getBoundingClientRect().bottom<0) start();
  }).observe(box);
  const fallback=new IntersectionObserver(([entry])=>{
    if(!entry.isIntersecting) return;
    fallback.disconnect();
    if(!heading.dataset.rise) start();
  });
  fallback.observe(heading);
  stage.addEventListener('focusin',e=>{if(e.target.matches(':focus-visible')) start(true)});
  reduce.addEventListener('change',sync);
  render(0,0);
  sync();
})();
function swipe(el, callback) {
  let start;
  el.addEventListener('touchstart', e => {
    start = e.touches[0];
  }, {
    passive: true
  });
  el.addEventListener('touchend', e => {
    if (!start) return;
    const dx = start.clientX - e.changedTouches[0].clientX,
      dy = start.clientY - e.changedTouches[0].clientY;
    if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.4) callback(Math.sign(dx));
    start = null;
  }, {
    passive: true
  });
}
swipe(hero, d => heroAt(current + d));
swipe(stage, d => productAt(selected + d));
document.addEventListener('keydown', e => {
  if (!['ArrowLeft', 'ArrowRight'].includes(e.key)) return;
  const d = e.key === 'ArrowRight' ? 1 : -1;
  if (e.target.closest('.products')) {
    productAt(selected + d);
    if(e.target.closest(".tracker-picker")) $$(".tracker-picker button")[selected].focus({preventScroll:true});
    e.preventDefault();
  } else if (visibility) {
    heroAt(current + d);
    tracks[current].focus({
      preventScroll: true
    });
  }
});
function goToProduct(index) {
  window.location.href = data[index].url;
}

// v250: ikonica na fotografiji otvara prozor proizvoda.
(() => {
  const box = $('.rmh-product');
  if (!box) return;
  const panel = box.querySelector('.rmh-product__panel');
  const esc = t => String(t).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
  let index = 0, opener = null, keyboard = false;
  function open(i, from) {
    index = i; opener = from;
    const d = data[i], plan = d.plan;
    panel.innerHTML = '<div class="studio"><img src="' + esc(d.device) + '" alt=""></div><div class="modalbody"><h2 id="rmh-product-title">GPS tracker for ' + esc(d.slug) + '</h2><p>' + esc(d.desc) + '</p>'
      + '<div class="summary"><span>Device + 6-month plan</span><strong>' + (plan ? esc(plan.price) : 'Currently unavailable') + '</strong></div>'
      + '<div class="product-actions"><button type="button" class="pill" data-action="view">Order now</button><button type="button" class="pill" data-action="add"' + (plan ? '' : ' disabled') + '>Add to cart</button></div></div>';
    box.showModal();
    // Dodirom ili mišem: fokus ide na sam prozor, da X ne izgleda izabrano. Tastaturom: na X.
    if (!keyboard) box.focus({preventScroll: true});
    box.scrollTop = 0;
  }
  function add() {
    const d = data[index], plan = d.plan, form = document.createElement('form');
    form.method = 'post'; form.action = d.url; form.hidden = true;
    const fields = {'add-to-cart': plan.product, product_id: plan.product, variation_id: plan.variation, 'attribute_pa_starter-package': plan.value, quantity: 1, rmg_go: 'cart'};
    Object.keys(fields).forEach(name => { const input = document.createElement('input'); input.name = name; input.value = fields[name]; form.appendChild(input); });
    document.body.appendChild(form);
    form.submit();
  }
  $$('.case-pin').forEach(pin => pin.addEventListener('click', e => { keyboard = e.detail === 0; open(data.findIndex(p => p.slug === pin.dataset.icon), pin); }));
  box.addEventListener('click', e => {
    if (e.target === box) { box.close(); return; }
    const b = e.target.closest('button');
    if (!b) return;
    if (b.classList.contains('close')) box.close();
    else if (b.dataset.action === 'view') { box.close(); goToProduct(index); }
    else if (b.dataset.action === 'add' && !b.disabled) { b.disabled = true; add(); }
  });
  box.addEventListener('close', () => { if (!opener) return; if (keyboard) opener.focus({preventScroll: true}); else opener.blur(); });
  window.addEventListener('pageshow', e => { if (e.persisted && box.open) box.close(); });
})();
reduce.onchange = () => {
  paused = reduce.matches;
  playIcon();
};
window.addEventListener('resize', layout);
layout();
function resetHomeTrackers() {
  then = null;
  heroAt(0);
  productAt(0, true);
}
resetHomeTrackers();
window.addEventListener('pageshow', e => {
  if (e.persisted) resetHomeTrackers();
});
playIcon();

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
(() => {
  const stories = $$('.story'), dots = $$('.story-dot');
  let active = 0;
  function storyAt(index) {
    active = (index + stories.length) % stories.length;
    stories.forEach((item,i) => {
      item.inert = i !== active;
      dots[i].setAttribute('aria-pressed',String(i === active));
    });
  }
  dots.forEach((dot,i) => dot.onclick = () => storyAt(i));
  $('.story-controls [data-icon=prev]').onclick = () => storyAt(active-1);
  $('.story-controls [data-icon=next]').onclick = () => storyAt(active+1);
  swipe($('.story-window'), step => storyAt(active + step));
  $('.stories').onkeydown = e => {
    if (!['ArrowRight','ArrowLeft'].includes(e.key)) return;
    storyAt(active + (e.key === 'ArrowRight' ? 1 : -1));
    dots[active].focus({preventScroll:true});
  };
  $$('[data-shop]').forEach(btn => btn.onclick = () => goToProduct(Number(btn.dataset.shop)));
  $$('.questions').forEach(group=>accordion(group.querySelectorAll('button'),null,0,{requireOpen:true}));
  const choices = $$('.switcher button');
  choices.forEach((b,i) => {
    b.onclick = () => {
      if (b.getAttribute("aria-pressed") === "true") return;
      choices.forEach((choice,j) => {
        choice.setAttribute('aria-pressed',String(i===j));
        $('#cases-'+j).hidden = i!==j;
        if (i === j) $("#cases-"+j).dispatchEvent(new Event("solutionselected"));
      });
    };
    b.onkeydown = e => {
      if (!['ArrowLeft','ArrowRight'].includes(e.key)) return;
      const next = choices[(i + (e.key === 'ArrowRight'?1:2))%3];
      next.focus();
      next.click();
    };
  });
})();

(() => {
  const film = document.querySelector('.fleet-photo video');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let nearby = false;
  function syncFleet(){
    if (!nearby || document.hidden || reduced.matches) {
      film.pause();
      return;
    }
    if (!film.src) {
      film.muted = true;
      const file = matchMedia('(max-width: 767px)').matches
        ? film.dataset.srcMobile || film.dataset.src : film.dataset.src;
      if (!file) return;
      film.src = file;
    }
    film.play().catch(()=>{});
  }
  new IntersectionObserver(([entry])=>{
    nearby = entry.isIntersecting;
    syncFleet();
  },{rootMargin:'300px 0px'}).observe(film);
  document.addEventListener('visibilitychange',syncFleet);
  reduced.addEventListener('change',syncFleet);
})();
// One shared map and route keep the tracker in sync with each feature.
(() => {
  const root = document.querySelector('#app');
  const stage = root.querySelector('.tour-stage');
  const buttons = [...root.querySelectorAll('.tour-list button')];
  const rail = root.querySelector('.tour-list');
  const [prev,next] = root.querySelectorAll('.tour-nav');
  const summary = root.querySelector('.tour-description');
  const mobile = matchMedia('(max-width:767px)');
  function centerFeature(i) {
    if (!mobile.matches) return;
    const btn=buttons[i];
    rail.scrollTo({left:btn.offsetLeft+(btn.offsetWidth-rail.clientWidth)/2,behavior:reduce.matches?'instant':'smooth'});
  }
  function edges() {
    const overflow=rail.scrollWidth > rail.parentElement.clientWidth;
    prev.disabled=!overflow || rail.scrollLeft<1;
    next.disabled=!overflow || rail.scrollLeft+rail.clientWidth>=rail.scrollWidth-1;
  }
  rail.addEventListener('scroll',edges,{passive:true});
  new ResizeObserver(()=>{edges();centerFeature(Math.max(current,0))}).observe(rail);
  function advance(dir) {
    const target=Math.max(0,Math.min(buttons.length-1,current+dir));
    if (target===current) centerFeature(current);
    else buttons[target].click();
  }
  prev.onclick=()=>advance(-1);
  next.onclick=()=>advance(1);
  const art=root.querySelector('.tour-art');
  let start;
  art.addEventListener('pointerdown',e=>{
    start=mobile.matches && e.isPrimary && !e.target.closest('button') ? [e.clientX,e.clientY] : null;
    if(start) art.setPointerCapture(e.pointerId);
  });
  art.addEventListener('pointercancel',()=>{start=null});
  art.addEventListener('pointerup',e=>{
    if(!start) return;
    const dx=e.clientX-start[0],dy=e.clientY-start[1];
    start=null;
    if(Math.abs(dx)>42 && Math.abs(dx)>1.4*Math.abs(dy)) advance(dx<0?1:-1);
  });
  rail.addEventListener('keydown',e=>{
    if (!mobile.matches || !['ArrowLeft','ArrowRight'].includes(e.key)) return;
    e.preventDefault();
    advance(e.key==='ArrowRight'?1:-1);
    buttons[current].focus({preventScroll:true});
  });
  const views=[...root.querySelectorAll('.ios-view')];
  const markers=[...root.querySelectorAll('.ios-marker')];
  views[1].innerHTML=rmScreens.render('all','history');
  views[2].innerHTML=rmScreens.render('kids','zone');
  markers.forEach((b,i)=>b.innerHTML=rmScreens.badge(['vehicles','dog','emma','cat','lucas'][i]));
  const extra=root.querySelector('.ios-extra');
  const listLink=root.querySelector('.ios-devices');
  const person=extra.querySelector('.ios-sara');
  const historyLink=extra.querySelector('.ios-history-link');
  const back=extra.querySelector('.ios-back');
  const manual = () => getComputedStyle(stage).position !== 'sticky';
  let current=-1, visible=false, motion;
  // Vehicle, dog, Emma, cat and Lucas. Offsets scale with the marker diameter.
  const paths=[
    [18000, [[-52,18],[0,0],[64,-21],[65,-78]]],
    [22000, [[-60,12],[-15,0],[25,18],[79,8]]],
    [26000, [[-28,-31],[0,-20],[0,18],[39,18]]],
    [24000, [[17,-54],[10,-16],[-30,9],[-61,43]]],
    [29000, [[-54,42],[-15,5],[24,-33],[61,-32]]]
  ];
  const tracks=markers.map((marker,i)=>{
    const [duration,points]=paths[i];
    const track=marker.animate(points.map(([x,y])=>({transform:`translate(${x}%,${y}%)`})),
      {duration,iterations:Infinity,direction:'alternate',easing:'ease-in-out',delay:-duration*(.25+i*.065)});
    track.pause();
    return track;
  });
  function syncTracks(){
    const running=visible && current===0 && extra.hidden && !reduce.matches;
    tracks.forEach(track=>running?track.play():track.pause());
  }

  function showDevice(screen) {
    extra.hidden=!screen;
    syncTracks();
    views[0].inert=!!screen || current!==0;
    if (!screen) return;
    const details=screen==='details';
    const img=extra.querySelector('img');
    img.src=cfg.app+'/'+screen+'.webp';
    img.alt=details?'Vehicle tracker details':'RouteMate GO devices';
    extra.querySelector('.device-sheet')?.remove();
    img.insertAdjacentHTML('afterend',rmScreens.sheet(details));
    if(!reduce.matches)extra.querySelector('.device-sheet').animate([{transform:'translateY(1%)'},{transform:'none'}],{duration:320});
    back.setAttribute('aria-label',details?'Back to devices':'Back to map');
    person.hidden=details;
    historyLink.hidden=!details;
    back.focus({preventScroll:true});
  }
  listLink.onclick=()=>showDevice('devices');
  person.onclick=()=>showDevice('details');
  back.onclick=()=>{
    if (!historyLink.hidden) showDevice('devices');
    else {showDevice(null);listLink.focus({preventScroll:true})}
  };
  historyLink.onclick=()=>{buttons[1].click();buttons[1].focus({preventScroll:true})};
  extra.onkeydown=e=>{if(e.key==='Escape')back.click()};

  function play(){
    motion?.cancel();
    if (!visible || reduce.matches || current<0 || !extra.hidden) return;
    if(current===3){
      motion=root.querySelector('.ios-banner').animate([{transform:'translateY(-170%)',opacity:0},{transform:'none',opacity:1}],{duration:640,delay:180,fill:'backwards',easing:'cubic-bezier(.2,.85,.25,1)'});
    }
  }
  markers.forEach(btn=>btn.onclick=()=>{
    markers.forEach(b=>b.setAttribute('aria-pressed',b===btn));
  });
  markers[0].click();
  function select(i,force=false) {
    if (current===i && !force) return;
    current=i;
    showDevice(null);
    views.forEach((v,j)=>{v.classList.toggle('is-active',i===j);v.inert=i!==j});
    if (mobile.matches) edges();
    root.dataset.step=i;
    summary.querySelector('strong').textContent=buttons[i].querySelector('span').textContent+'.';
    summary.querySelector('span').textContent=buttons[i].querySelector('small').textContent;
    centerFeature(i);
    if (mobile.matches && !reduce.matches) summary.animate([{opacity:0,transform:'translateY(5px)'},{opacity:1,transform:'none'}],{duration:350});
    buttons.forEach((btn,j)=>btn.setAttribute('aria-pressed',i===j));
    play();
  }

  let startY, distance;
  function measureTour() {
    distance = manual() ? 0 : root.offsetHeight-stage.offsetHeight;
    startY = scrollY + root.getBoundingClientRect().top - parseFloat(getComputedStyle(stage).top);
    sync();
  }
  const sizes = new ResizeObserver(measureTour);
  [root,stage,document.body].forEach(node=>sizes.observe(node));
  function sync(force=false) {
    if (!visible || !distance) return;
    const step = Math.floor((scrollY-startY)/distance*4);
    select(Math.max(0,Math.min(3,step)),force);
  }
  buttons.forEach((btn,i)=>btn.onclick=()=>{
    if (!manual()) {
      const offset=root.getBoundingClientRect().top-parseFloat(getComputedStyle(stage).top);
      window.scrollBy({top:offset+(i+.5)*(root.offsetHeight-stage.offsetHeight)/4,behavior:'instant'});
    }
    select(i);
  });
  select(0);
  new IntersectionObserver(([entry])=>{
    visible=entry.isIntersecting;
    if (!visible) {motion?.cancel();syncTracks()}
    else if (manual()) select(current,true);
    else {measureTour();syncTracks();play()}
  }).observe(root);
  window.addEventListener('scroll',()=>sync(),{passive:true});
  window.addEventListener('resize',measureTour);
  reduce.addEventListener('change',()=>{manual()?select(current,true):sync(true);syncTracks()});
})();
// Reveal each content block once. Keep the navigation and its overlays immediate.
(() => {
  if (reduce.matches || !('IntersectionObserver' in window)) return;
  const group = new WeakMap();
  const observer = new IntersectionObserver(entries => {
    const counts = new Map();
    for (const {target, isIntersecting} of entries) {
      if (!isIntersecting) continue;
      observer.unobserve(target);
      const parent = group.get(target);
      const index = counts.get(parent) || 0;
      counts.set(parent, index + 1);
      target.style.setProperty('--rise-index', Math.min(3,index));
      target.dataset.rise = 'enter';
    }
  }, {threshold:0, rootMargin:'0px 0px -24px 0px'});

  function watch(scope, selector) {
    for (const item of scope.querySelectorAll(selector)) {
      group.set(item,scope);
      item.dataset.rise='pending';
      observer.observe(item);
    }
  }
  for (const [scope, selector] of [
    ['.contact-intro',':scope > *'],
    ['.contact-form','.contact-fields, .pill'],
    ['.copy','h1, p, .pill'],
    ['.hero','.playback'],
    ['.benefits','li'],
    ['.intro',':scope > *'],
    ['.stories','.story-window, .story-controls'],
    ['.story','h2, p, .pill'],
    ['.reasons','article'],
    ['.solutions','.switcher'],
    // Fleet text uses .intro above. Keep the photograph and CTA stationary.
    ['.final-cta','.trio, .pill']
  ]) $$(scope).forEach(el => watch(el,selector));

  // Replay the same stagger whenever a solution is selected again.
  $$('.cases').forEach(panel => {
    const reveal = () => !reduce.matches && watch(panel, '.case-photo, .case-question');
    if (!panel.hidden) reveal();
    panel.addEventListener('solutionselected', reveal);
  });

  function finish(el) {
    if (!el) return;
    observer.unobserve(el);
    delete el.dataset.rise;
    el.style.removeProperty('--rise-index');
  }
  document.addEventListener('animationend', e => {
    if (e.animationName === 'rmk-rise') finish(e.target);
  });
  document.addEventListener('focusin',e => {
    // Route focus on this non-interactive heading should preserve its reveal.
    if (e.target.id === 'contact-title') return;
    for (let el=e.target;el;el=el.parentElement) if (el.dataset.rise) finish(el);
  });
  reduce.addEventListener('change',() => {
    observer.disconnect();
    $$('[data-rise]').forEach(finish);
  },{once:true});
})();

})();
