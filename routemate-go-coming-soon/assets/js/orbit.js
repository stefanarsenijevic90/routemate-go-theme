/*
 * Potvrda porudžbine: animacija uređaja.
 * Kretanje je preuzeto bez izmena iz dizajnerovog fajla (RouteMate GO Order Confirmed Motion);
 * ne doterivati ovde brojeve, nego zameniti ceo blok kada stigne nova verzija.
 */
(function () {
'use strict';
const stage=document.querySelector('.rm-orbit');
if(!stage){return;}
const result=stage.closest('.rm-result'), orbit=stage.querySelector('canvas'), ctx=orbit.getContext('2d'), reduce=matchMedia('(prefers-reduced-motion: reduce)');
const devices=['car','kids','pet'].map((key,id)=>({id,key,el:stage.querySelector('[data-d="'+key+'"]')}));
// 0 Vehicle, 1 Kids, 2 Pet.
const has=stage.dataset.bought.split(' '), bought=devices.filter(d=>has.includes(d.key)).map(d=>d.id), speed=1;
let ready=false;
const PI=Math.PI,TAU=PI*2,turn=TAU/3,clamp=x=>Math.max(0,Math.min(1,x)),mix=(a,b,t)=>a+(b-a)*t;
const ease=t=>{t=clamp(t);return t*t*t*(10+t*(-15+6*t))};
const smooth=t=>{t=clamp(t);return t*t*(3-2*t)};
const damp=t=>1-Math.exp(-7.2*t)*(Math.cos(5.7*t)+1.26*Math.sin(5.7*t));
const money=x=>'$'+x.toFixed(2);
let W=1,H=1,dpr=1,rx=1,ry=1,cy=1,unit=1,t=0,duration=1,frame=0,stamp=0,playing=false,seq=[],hits=[];
const clip=(t,start,len)=>clamp((t-start)/len);
function layout(){
 W=stage.clientWidth;H=stage.clientHeight;dpr=Math.min(2.5,window.devicePixelRatio||1);orbit.width=Math.round(W*dpr);orbit.height=Math.round(H*dpr);ctx.setTransform(dpr,0,0,dpr,0,0);
 rx=W*.385;ry=Math.min(W*.083,H*.172);cy=H*.644;
 unit=Math.min(W*.39,H*.76);for(const d of devices){d.el.style.width=d.el.style.height=unit+'px'}
 draw(t);
}
// The approach runs on an ellipse. Each subsequent stop is exactly a third of a revolution away.
function plan(){
 let sorted=[1,2,0];seq=sorted.filter(id=>bought.includes(id)).concat(sorted.filter(id=>!bought.includes(id)));
 hits=bought.map((_,i)=>2.58+i*1.52);duration=hits.at(-1)+1.42
}
function angleAt(time){
 let u=clip(time,.08,hits[0]-.08);
 // Integrating a skewed velocity curve leaves a longer braking phase.
 let a=-TAU*.958*(1-u*u*(6+u*(-8+3*u)));
 for(let k=1;k<hits.length;k++)a+=turn*ease(clip(time,hits[k-1]+.19,1.33));
 return a
}
function trajectory(d,time,phase){
 let rank=seq.indexOf(d.id),n=bought.length,next=hits[rank],chosen=rank<n,last=hits[n-1];
 let a=phase-turn*rank,depth=(1+Math.cos(a))/2,s=-Math.sin(a),arrival=clip(time,.018+rank*.036,.83),enter=damp(arrival);
 let f=chosen?clip(time,next-.18,1.14):0,land=chosen?ease(clip(time,next+.08,1.03)):0;
 let active=chosen?Math.sin(PI*clip(time,next-.43,1.13)):0;
 let away=chosen?0:ease(clip(time,last-.73,.9));
 let side=n===1?0:n===2?(rank===0?-1:1):[-1,1,0][rank];
 let mobile=clamp((650-W)/260),space=n===2?Math.min(W*(.15+.032*mobile),unit*.58):Math.min(W*(.227+.056*mobile),unit*.86);
 // Hold the first product clear of the next pickup, then close the spacing as the pair settles.
 let reserve=(n===2&&rank===0)?(1-ease(clip(time,hits[1]+.04,1.14))):0;
 let dx=side*mix(space,Math.min(.326*W,.94*unit),reserve);
 let finalScale=(n===1?[1.22,1.46,1.49]:n===2?[1.04,1.18,1.24]:[1.02,1.13,1.2])[d.id]*(1+mobile*(n===1?.34:n===2?.14:.014));
 let bob=(.48+.52*Math.cos(a))*Math.sin(time*2.5+d.id);
 let x=rx*s*(.84+depth*.16),y=H*.412+ry*(depth*1.6-.74),z=(.47+.62*depth)*[1,1.14,1.2][d.id];
 let alpha=(.43+.57*depth),blur=(1-depth)**2*3.9;
 // As the front tracker peels away, let the last one follow a tighter inner orbit behind it.
 if(rank===2){
  let gather=ease(clip(time,hits[0]-.24,1.64)),approach=ease(clip(time,hits[0]+1.64,1.39));
  
  x=mix(x,-unit*.03*(1-approach),gather)+Math.sin(approach*PI)*unit*.072;
  y=mix(y,H*(.182+approach*.344),gather);
  z=mix(z,(.42+.67*approach)*[1,1.14,1.2][d.id],gather);

  alpha=mix(alpha,.34+.66*approach,gather);blur=mix(blur,4*(1-approach),gather)
 }
 let shadowY=cy+Math.cos(a)*ry*.97,rot=-s*(7+depth*3),tilt=14*s;
 if(rank===2){let funnel=ease(clip(time,hits[0]-.24,1.64));rot*=1-.8*funnel;tilt*=1-.7*funnel;shadowY=mix(shadowY,cy-ry*.8,Math.sin(funnel*PI))}
 let coast=chosen?1-ease(clip(time,next-.12,.15)):1;
 let curv=chosen?Math.sin(PI*land):0;
 let height=H*(n===3?(side?.426:.45):n===1?.432:.436);
 if(n===1)finalScale=Math.min(finalScale,H*[.965,1.21,1.3][d.id]/unit);
 let release=chosen?ease(clip(time,next-.24,.66)):0;
 // A stopped device leaves the moving rail and stays anchored as the other trackers pass behind.
 if(chosen){
  x=mix(x*coast,dx,land)+side*curv*unit*.035;
  y=mix(y,height,release)-H*(.083*active+.044*curv);
  z=mix(z,finalScale,ease(f))*(1+.058*active)*(1-.1*reserve*release);
  rot=mix(rot,side*(side<0?-6:-5),release)+side*curv*4;
  tilt*=1-release;blur*=1-release;alpha=mix(alpha,1,release);
  shadowY=mix(shadowY,Math.min(.863*H,height+unit*finalScale*[.397,.267,.247][d.id]+H*.071),release)
 }
 if(!chosen){x*=1+.32*away;y-=H*.08*away;z*=1-.45*away;alpha*=1-away;blur+=away*5}
 let linger=1-ease(clip(time,last+.36,1.02));
 x*=1+(1-enter)*.12;y+=(1-enter)*H*.075+.009*H*bob*linger;
 let lift=active+.5*curv;
 return {d,x,y,z:z*(.84+.16*enter),rot,tilt,alpha:alpha*smooth(arrival*2.3),blur,shadowY,lift,depth:depth*(1-release)+release*(side?.85:1),stack:Math.round(12+35*depth+release*(side?44:52)),rank,land}
}
function ellipse(x,y,rx,ry,color,weight=1){
 ctx.beginPath();ctx.ellipse(x,y,rx,ry,0,0,TAU);ctx.strokeStyle=color;ctx.lineWidth=weight;ctx.stroke()
}
function disc(x,y,r,c){
 ctx.fillStyle=c;ctx.beginPath();ctx.arc(x,y,r,0,TAU);ctx.fill()
}
function light(x,y,w,h,rgb,opacity){
 ctx.save();ctx.translate(x,y);ctx.scale(w,h);let gr=ctx.createRadialGradient(0,0,0,0,0,1);
 gr.addColorStop(0,'rgba('+rgb+','+opacity+')');gr.addColorStop(.46,'rgba('+rgb+','+(opacity*.52)+')');gr.addColorStop(1,'rgba('+rgb+',0)');ctx.fillStyle=gr;ctx.fillRect(-1,-1,2,2);ctx.restore()
}
function draw(time){
 const phase=angleAt(time),poses=devices.map(d=>trajectory(d,time,phase));
 ctx.clearRect(0,0,W,H);ctx.save();ctx.translate(W/2,0);
 let intro=ease(clip(time,0,.75)),end=ease(clip(time,hits.at(-1)-.21,1.55));
 const b=Math.min(1,W/780),a0=rx*(.91+.09*intro-.04*end),b0=ry*(1+.04*end),y0=cy+ry*.16;
 ctx.globalAlpha=intro;
 for(let i=0;i<3;i++){
  let rr=[.7,1,1.21][i];
  ellipse(0,y0,a0*rr,b0*rr,'rgba(0,107,255,'+[.13,.28,.13][i]+')',i===1?1.15:.92)
 }
 ctx.setLineDash([1.1,6]);ellipse(0,y0,a0*1.085,b0*1.085,'rgba(0,107,255,.28)',1);ctx.setLineDash([]);
 // Moving points trace a GPS fix, then settle on the same plane as the products.
 for(let j=0;j<3;j++){
  const angle=[-1.08,1.91,.48][j]-phase*.55-end*.14;
  let rr=[1,1,1.21][j],x=a0*Math.sin(angle)*rr,y=y0+b0*Math.cos(angle)*rr,r=(j===0?4.2:3.4)*(.65+.35*b);
  let speedG=clamp((angleAt(time+.012)-phase)*16);
  ctx.beginPath();ctx.ellipse(0,y0,a0*rr,b0*rr,0,PI/2-angle-.6*speedG,PI/2-angle);
  ctx.strokeStyle='rgba(0,107,255,.44)';ctx.lineWidth=1.45;ctx.stroke();
  light(x,y,22,16,'0,107,255',.17);disc(x,y,r*2.4,'rgba(0,107,255,.10)');disc(x,y,r+1.3,'white');disc(x,y,r,'#006bff')
 }
 for(let k=0;k<hits.length;k++){
  let v=clip(time,hits[k]-.22,1.34);if(!v||v>=1)continue;
  let e=1-Math.pow(1-v,3);
  ellipse(0,cy+ry*.92,rx*.53*e,ry*.67*e,'rgba(0,107,255,'+.41*(1-v)**2+')',1.4)
 }
 ctx.globalAlpha=1;
 for(let p of poses){
  let {x,y,z,alpha,d,shadowY,depth,lift}=p;
  let sw=unit*z*[.39,.32,.37][d.id],op=(.055+.145*depth)*alpha*(1-.62*lift);
  light(x,shadowY,sw*1.16,sw*.19,'24,51,90',op*.67);
  light(x,shadowY,sw*.81,sw*.09,'14,31,58',op*.87);
  const style=d.el.style;style.opacity=alpha.toFixed(4);style.zIndex=p.stack;
  style.filter=p.blur>.06&&alpha>.005?'blur('+p.blur.toFixed(2)+'px)':'none';
  style.transform='translate3d('+x+'px,'+y+'px,0) translate(-50%,-50%) perspective(960px) rotateY('+p.tilt+'deg) rotateZ('+p.rot+'deg) scale('+z+')';
 }
 ctx.restore()
}
function stop(){cancelAnimationFrame(frame);playing=false;stamp=0}
function tick(now){
 if(!playing||document.hidden)return;
 if(stamp)t=Math.min(duration,t+Math.min(64,now-stamp)*.001*speed);
 stamp=now;draw(t);
 if(t<duration)frame=requestAnimationFrame(tick);else stop()
}
function play(){
  if(!ready)return;
  stop();plan();
  result.classList.remove('is-running');void result.offsetWidth;
  if(reduce.matches){t=duration;draw(t);return}
  result.classList.add('is-running');t=0;playing=true;draw(t);frame=requestAnimationFrame(tick)
}
// Dok je prozor sa detaljima otvoren, animacija stoji.
const dialog=document.querySelector('.rm-order'), opener=document.querySelector('[data-open-order]');
let resume=false;
if(dialog&&opener){
  opener.addEventListener('click',()=>{resume=playing;stop()});
  dialog.addEventListener('close',()=>{if(resume){playing=true;frame=requestAnimationFrame(tick)}});
}
document.addEventListener('visibilitychange',()=>{if(playing){stamp=0;cancelAnimationFrame(frame);if(!document.hidden)frame=requestAnimationFrame(tick)}});
reduce.addEventListener('change',()=>{if(reduce.matches){stop();t=duration;draw(t)}});
Promise.all(devices.map(d=>d.el.firstElementChild.decode())).then(()=>{ready=true;plan();layout();new ResizeObserver(layout).observe(stage);play()});
}());
