(() => {
  const page = document.querySelector('#missing-page');
  if (!page) return;
    const motion=matchMedia('(prefers-reduced-motion: reduce)');
if(!motion.matches){
const ink=page.querySelectorAll('#ink use'),way=page.querySelector('#way'),dot=page.querySelector('#traveler');
const lengths=['four','zero','four'].map(id=>page.querySelector('#'+id).getTotalLength());
const start=performance.now();
function frame(now){
const t=(now-start)/1000,limit=n=>Math.max(0,Math.min(n,1));
ink.forEach((el,i)=>{const l=lengths[i],x=limit((t-i*.43)/.82);el.style.strokeDasharray=l+' '+l;el.style.strokeDashoffset=l*(1-x*x*(3-2*x))});
const u=limit((t-1.65)/1.35),pt=way.getPointAtLength(way.getTotalLength()*u*u*(3-2*u));
dot.setAttribute('cx',pt.x);dot.setAttribute('cy',pt.y);dot.setAttribute('opacity',Math.sin(Math.PI*u)**.35);
const r=limit((t-2.85)/1.35);page.querySelector('#pulse').setAttribute('r',12+46*r);page.querySelector('#pulse').setAttribute('opacity',.21*(1-r));
page.querySelector('#pin').setAttribute('transform','translate(0 '+(-10*Math.sin(Math.PI*limit((t-2.8)/.55)))+')');
if(t<4.3&&!motion.matches)requestAnimationFrame(frame);else{ink.forEach(el=>el.style.strokeDashoffset=0);dot.setAttribute('opacity',0);page.querySelector('#pin').removeAttribute('transform')}}
requestAnimationFrame(frame)}
  
})();
