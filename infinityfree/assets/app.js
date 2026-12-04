document.querySelectorAll('.filter').forEach(button=>button.addEventListener('click',()=>{document.querySelectorAll('.filter').forEach(x=>x.classList.remove('active'));button.classList.add('active');const f=button.dataset.filter;document.querySelectorAll('.project-card').forEach(card=>card.hidden=f!=='all'&&card.dataset.category!==f)}));
const reveal=document.querySelectorAll('.section-kicker,.hero-copy,.portrait-wrap,.about-grid,.timeline article,.projects-head,.project-card,.skill-grid>div,.credential-grid,.contact h2,.contact>p,.form-wrap');
if('IntersectionObserver' in window){const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target)}}),{threshold:.12});reveal.forEach(el=>io.observe(el))}else reveal.forEach(el=>el.classList.add('visible'));
const links=[...document.querySelectorAll('.topbar nav a[href^="#"]')];if('IntersectionObserver' in window){const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)links.forEach(a=>a.classList.toggle('nav-active',a.hash==='#'+e.target.id))}),{rootMargin:'-35% 0px -55% 0px'});links.forEach(a=>{const s=document.querySelector(a.hash);if(s)io.observe(s)})}

// Subtle animated network background (decorative and click-through).
(()=>{
 const canvas=document.getElementById('network-bg');
 if(!canvas)return;
 const ctx=canvas.getContext('2d');
 if(!ctx)return;
 const reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 let w=0,h=0,points=[],raf=0;
 const resize=()=>{const dpr=Math.min(window.devicePixelRatio||1,1.5);w=window.innerWidth;h=window.innerHeight;canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);canvas.style.width=w+'px';canvas.style.height=h+'px';ctx.setTransform(dpr,0,0,dpr,0,0);const count=Math.max(45,Math.min(105,Math.round(w*h/14000)));points=Array.from({length:count},()=>({x:Math.random()*w,y:Math.random()*h,vx:(Math.random()-.5)*.22,vy:(Math.random()-.5)*.22,r:Math.random()*1.8+.9}));};
 const draw=()=>{ctx.clearRect(0,0,w,h);for(let i=0;i<points.length;i++){const p=points[i];if(!reduce){p.x+=p.vx;p.y+=p.vy;if(p.x<0||p.x>w)p.vx*=-1;if(p.y<0||p.y>h)p.vy*=-1;}for(let j=i+1;j<points.length;j++){const q=points[j],dx=p.x-q.x,dy=p.y-q.y,d=Math.hypot(dx,dy);if(d<190){ctx.strokeStyle='rgba(181,137,255,'+(0.23*(1-d/190))+')';ctx.lineWidth=.7;ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(q.x,q.y);ctx.stroke();}}ctx.fillStyle='rgba(207,174,255,.58)';ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fill();}if(!reduce)raf=requestAnimationFrame(draw);};
 resize();draw();window.addEventListener('resize',()=>{cancelAnimationFrame(raf);resize();draw();},{passive:true});
})();
