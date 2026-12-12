(()=>{const T=document.getElementById('toast'),B=document.body;
function toast(m,ok){T.textContent=m;T.className='show'+(ok?'':' bad');setTimeout(()=>T.className='',3500)}
document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault()}));
const pid=document.getElementById('pid'),qty=document.getElementById('qty');
if(qty){const m=n=>'₱'+n.toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}),$=i=>document.getElementById(i);
function calc(){let p,c;if(pid){const o=pid.selectedOptions[0];p=+o.dataset.p||0;c=+o.dataset.c||0}else{p=+$('up').textContent;c=+$('uc').textContent}
const q=Math.max(0,+qty.value||0);$('sp').textContent=m(p);$('cc').textContent=m(c);$('rv').textContent=m(p*q);$('cp').textContent=m(c*q);$('pf').textContent=m((p-c)*q)}
(pid||qty).addEventListener('input',calc);qty.addEventListener('input',calc);calc()}
const el=document.getElementById('robot');if(!el||!window.THREE)return;
const R=new THREE.WebGLRenderer({alpha:true,antialias:true}),W=el.clientWidth,H=el.clientHeight;R.setSize(W,H);el.appendChild(R.domElement);
const S=new THREE.Scene(),C=new THREE.PerspectiveCamera(40,W/H,.1,50),G=new THREE.Group();C.position.set(0,.8,9);S.add(G,new THREE.AmbientLight(0xffffff,.8));
const L=new THREE.PointLight(0x66ccff,1.5);L.position.set(3,4,6);S.add(L);
const M=(c,e=0)=>new THREE.MeshStandardMaterial({color:c,metalness:.5,roughness:.3,emissive:e}),
A=(g,m,x,y,z,p=G)=>{const o=new THREE.Mesh(g,m);o.position.set(x,y,z);p.add(o);return o},Sp=r=>new THREE.SphereGeometry(r,24,24);
const body=A(Sp(.9),M(0xeaf6ff),0,-.9,0),head=new THREE.Group();head.position.y=.5;G.add(head);
A(new THREE.BoxGeometry(1.7,1.3,1.3),M(0x3b9cff),0,0,0,head);A(new THREE.BoxGeometry(1.4,.9,.1),M(0x0a2a6a),0,0,.66,head);
const eyes=[-.35,.35].map(x=>A(Sp(.17),M(0x00ffff,0x00e5ff),x,.05,.72,head));
A(new THREE.CylinderGeometry(.7,.6,.5,24),M(0xffffff),0,.9,0,head);A(Sp(.62),M(0xffffff),0,1.3,0,head);
const aL=new THREE.Group(),aR=new THREE.Group();aL.position.set(-1,-.5,0);aR.position.set(1,-.5,0);G.add(aL,aR);
[aL,aR].forEach(a=>A(Sp(.28),M(0x3b9cff),0,-.3,0,a));[-.4,.4].forEach(x=>A(Sp(.3),M(0x3b9cff),x,-1.8,.1));
let act='',at=0,mx=0,my=0;addEventListener('pointermove',e=>{mx=e.clientX/innerWidth*2-1;my=e.clientY/innerHeight*2-1});
window.robot=a=>{act=a;at=0};addEventListener('click',e=>robot(e.target.closest('button,a,.btn')?'jump':'wave'));
(function loop(){requestAnimationFrame(loop);const t=performance.now()/1000;at+=.016;let j=0,z=0,w=0;
G.position.y=Math.sin(t*2)*.06;body.scale.setScalar(1+Math.sin(t*2)*.03);
head.rotation.y+=(mx*.7-head.rotation.y)*.1;head.rotation.x+=(my*.3-head.rotation.x)*.1;
if(act&&at<1.6){if(act=='jump'||act=='happy')j=Math.abs(Math.sin(at*5))*.8;if(act=='happy')G.rotation.y=at*4;if(act=='wave')w=1.6+Math.sin(at*14)*.4;if(act=='happy')w=2.5;if(act=='confused')z=Math.sin(at*7)*.35}else{act='';G.rotation.y*=.9}
G.position.y+=j;head.rotation.z+=(z-head.rotation.z)*.3;aR.rotation.z+=((-.3-w)-aR.rotation.z)*.3;aL.rotation.z=.3+Math.sin(t*2)*.05;
const b=(t%3.5)<.12?.1:1;eyes.forEach(e=>e.scale.y=b);R.render(S,C)})();
if(window.WAVE)setTimeout(()=>robot('wave'),600);
const f=B.dataset.flash;if(f){const ok=B.dataset.ok=='1';toast(f,ok);setTimeout(()=>robot(ok?'happy':'confused'),300)}})();
