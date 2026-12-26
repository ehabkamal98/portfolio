// The 3D scale model on the home page. Data comes from the projects table through #projects-data.
{
const $=i=>document.getElementById(i),say=$('say'),box=$('model'),lb=$('lb'),still=matchMedia('(prefers-reduced-motion:reduce)').matches;
const P=JSON.parse($('projects-data').textContent),by=k=>P.find(p=>p.k===k),home=say.innerHTML;const small=matchMedia('(max-width:699px)'),touch=matchMedia('(pointer:coarse)').matches,tip=touch?'Drag to turn the city, tap a building to open it.':'Drag to turn the city, pick a building to open it.';let cur=null,back=null,fly=()=>{};
// What each system does all day, shown over its building as the event it would fire. A project that is not listed stays quiet.
const EVENTS={'raya-cx':'EmployeeEnrolled','drovox':'WaslSynced','cutebrains':'FeePaid','jinni-jts':'ServiceBooked','yozya':'BookingApproved','gymdues':'CheckoutCompleted','ehub':'VisitorApproved','rrs-complaints':'ComplaintReceived','e-serve':'OrderAssigned','university-bus':'BoardingScanned','capital-compass':'ReviewPosted','saudi-calendars':'EventPublished','majesty-school':'AdmissionSubmitted','transiic':'TripStatusChanged','instaprop':'WalletCredited','multi-brand':'ContentUpdated'};
// Project text is typed in the admin panel, so it is escaped before it joins the page.
const esc=t=>String(t??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
function show(k,scroll){cur=k;if(!k)back=null;const p=k&&by(k);
 say.innerHTML=p?`<div class="win"><pre><span class="t">Project</span>::<span class="f">firstWhere</span>(<span class="s">'slug'</span>, <span class="s">'${esc(p.k)}'</span>);</pre></div><h2>${esc(p.n)}</h2><p class="role">${esc(p.r)}</p><p>${esc(p.d)}</p><dl><div><dt>Inside</dt><dd>${esc(p.w)}</dd></div><div><dt>Built with</dt><dd class="js">[${String(p.s??'').split(', ').map(t=>`<span class="s">'${esc(t)}'</span>`).join(', ')}]</dd></div></dl><div class="nav">${p.u?`<a href="${esc(p.u)}">${esc(new URL(p.u).host)}</a>`:''}<button id="next">Next building</button>${back===null?'':'<button id="list">Back to the list</button>'}</div>`:home;
 if(p){$('next').onclick=()=>{show(P[(P.indexOf(p)+1)%P.length].k);$('next').focus({preventScroll:true})};if(back!==null)$('list').onclick=()=>{const b=back;show(null);b.focus({preventScroll:true});b.scrollIntoView({block:'center',behavior:still?'auto':'smooth'})}}
 $('stage').classList.toggle('on',!!p);$('out').hidden=!p;$('hint').textContent=p?'Drag to look around it.':'Each building is software I worked on. '+tip;
 fly();if(scroll)$('stage').scrollIntoView({behavior:still?'auto':'smooth'})}
$('idx').onclick=e=>{const b=e.target.closest('.it');if(b){back=b;show(b.dataset.k,1)}};
document.addEventListener('click',e=>{const a=e.target.closest('[data-hit]');if(a)navigator.sendBeacon('/hit/'+a.dataset.hit)});
$('out').onclick=()=>show(null);addEventListener('keydown',e=>{if(e.key==='Escape'&&cur)show(null)});
show(null);
{const li=$('mail'),to=atob(li.dataset.at),a=document.createElement('a'),b=document.createElement('b'),s=document.createElement('span');a.href='mailto:'+to;b.textContent=to;s.textContent='From your own mail app';a.append(b,s);li.append(a);
 if(navigator.clipboard){const c=document.createElement('button');c.type='button';c.className='copy';c.textContent='Copy';c.setAttribute('aria-label','Copy the email address');c.setAttribute('aria-live','polite');c.onclick=()=>navigator.clipboard.writeText(to).then(()=>{c.textContent='Copied';setTimeout(()=>{c.textContent='Copy'},2000)},()=>{});li.append(c)}li.hidden=false}
// one press sends one message, and coming back with the browser button makes the form usable again
{const f=$('form'),b=$('send');if(f){f.addEventListener('submit',()=>{b.disabled=true;b.textContent='Sending'});addEventListener('pageshow',()=>{b.disabled=false;b.textContent='Send message'})}}

function model(){
// four plots to a row, and as many rows as the projects need
const S=5.1,rows=Math.max(4,...P.map(p=>p.z+1)),far=rows/4;
const T=THREE,re=new T.WebGLRenderer({antialias:true,alpha:true});re.outputEncoding=T.sRGBEncoding;re.toneMapping=T.ACESFilmicToneMapping;re.shadowMap.enabled=true;re.shadowMap.type=T.PCFSoftShadowMap;re.setPixelRatio(Math.min(devicePixelRatio||1,small.matches?1.75:2));
const cv=re.domElement;box.insertBefore(cv,lb);
const sc=new T.Scene(),cam=new T.PerspectiveCamera(24,1,1,200),hemi=new T.HemisphereLight(0xffffff,0xcbb9b0,.6),sun=new T.DirectionalLight(0xfff1de,1),fill=new T.DirectionalLight(0xdfe2ff,.2);
sun.position.set(-15,21,9);fill.position.set(12,8,-10);sun.castShadow=true;sun.shadow.mapSize.setScalar(touch?2048:4096);sun.shadow.radius=5;sun.shadow.bias=-.0004;sun.shadow.normalBias=.03;Object.assign(sun.shadow.camera,{left:-17*far,right:17*far,top:17*far,bottom:-17*far,near:1,far:60});sc.add(hemi,sun,fill);
const mt=(c,r=.92,m=0)=>{const o=new T.MeshStandardMaterial({roughness:r,metalness:m});o.color.set(c).convertSRGBToLinear();return o};
const glass=mt('#2c4650',.3,.2),dark=mt('#17131d'),white=mt('#e6dff0'),cap=[mt('#7a6aa3',.5),mt('#4f7f8c',.5)],tin=mt('#cfc6da',.35,.4),water=mt('#8fd3e2',.2,.1),line=mt('#efebea'),board=mt('#2d2539',.6),under=mt('#1d1727',.7),copper=mt('#d2a679',.45,.35),bit=mt('#ffc58f',.4);bit.emissive.set('#ff9d57');bit.emissiveIntensity=.9;
const C=new T.BoxGeometry(1,1,1);C.translate(0,.5,0);const CY=new T.CylinderGeometry(.5,.5,1,28);CY.translate(0,.5,0);
let G,A,B;const sh=o=>{o.castShadow=o.receiveShadow=true;return o};
const bx=(w,h,d,x,y,z,m=A,g=G)=>{const o=sh(new T.Mesh(C,m));o.scale.set(w,h,d);o.position.set(x,y,z);g.add(o);return o};
const cy=(r,h,x,y,z,m=A,r2)=>{const o=sh(new T.Mesh(r2===undefined?CY:new T.CylinderGeometry(r2,r,1,28).translate(0,.5,0),m));o.scale.set(r2===undefined?r*2:1,h,r2===undefined?r*2:1);o.position.set(x,y,z);G.add(o);return o};
const ex=(pts,len,x,y,z,m,ry=0)=>{const s=new T.Shape();pts.forEach((p,i)=>i?s.lineTo(...p):s.moveTo(...p));const o=sh(new T.Mesh(new T.ExtrudeGeometry(s,{depth:len,bevelEnabled:false}).translate(0,0,-len/2),m));o.position.set(x,y,z);o.rotation.y=ry;G.add(o);return o};
const gable=(w,h,len,x,y,z,m=B,ry=0)=>ex([[-w/2,0],[w/2,0],[0,h]],len,x,y,z,m,ry);
const dome=(r,x,y,z,m=B,sy=1)=>{const o=sh(new T.Mesh(new T.SphereGeometry(r,32,16,0,Math.PI*2,0,Math.PI/2),m));o.scale.y=sy;o.position.set(x,y,z);G.add(o)};
const q=new T.Object3D();
// every wall is a screen of code: rows of words in the colours of an editor
const ink=['#ffb27d','#c9b6ff','#b9d8a4','#8fd3e2','#efeaf4'].map(c=>new T.Color(c).convertSRGBToLinear()),word=new T.MeshBasicMaterial({toneMapped:false});let seed=7;const rnd=()=>(seed=(seed*16807)%2147483647)/2147483647;
const win=(w,h,d,x,y,z,fl,nx,nz)=>{const L=[],n=Math.max(2,Math.round(h/.15)),fh=h/n;for(const[len,along,s]of[[w,0,1],[w,0,-1],[d,1,1],[d,1,-1]]){if(!(along?nz:nx))continue;let step=0;
 for(let r=n-1;r>=0;r--){step=Math.max(0,Math.min(3,step+Math.floor(rnd()*3)-1));if(rnd()<.12)continue;let u=.07+step*.07;const end=len*(.45+rnd()*.45);while(u<end){const l=Math.min(.08+rnd()*.24,len-.07-u);if(l<.05)break;const v=(along?-s:s)*(u+l/2-len/2),yy=y+r*fh+fh*.3;L.push(along?[x+s*w/2,yy,z+v,.02,fh*.42,l]:[x+v,yy,z+s*d/2,l,fh*.42,.02]);u+=l+.05}}}
 if(!L.length)return;const o=new T.InstancedMesh(C,word,L.length);L.forEach((l,i)=>{q.position.set(l[0],l[1],l[2]);q.scale.set(l[3],l[4],l[5]);q.updateMatrix();o.setMatrixAt(i,q.matrix);o.setColorAt(i,ink[Math.floor(rnd()*rnd()*5)])});G.add(o)};
const slabs=(w,h,d,x,y,z,n,o=.07)=>{for(let i=0;i<=n;i++)bx(w+o,.035,d+o,x,y+h*i/n-.017,z)};
// where a city has trees, a board has capacitors and small chips
const tree=(x,z,s=1,g=G)=>{const k=new T.Group(),n=Math.round(Math.abs(x*7+z*3));if(n%3){const a=sh(new T.Mesh(CY,cap[n%2])),b=sh(new T.Mesh(CY,tin));a.scale.set(.24,.34,.24);b.scale.set(.2,.36,.2);k.add(a,b)}else{bx(.44,.03,.2,0,0,0,copper,k);bx(.32,.12,.26,0,.01,0,dark,k)}k.position.set(x,0,z);k.scale.setScalar(s);g.add(k)};
const veh=(l,h,x,z,ry=0,m=B,g=G)=>{const k=new T.Group(),w=.2+l*.1;bx(l,h*.62,w,0,.05,0,m,k);bx(l*(l>.6?.96:.55),h*.42,w*.9,l>.6?0:-l*.05,.05+h*.62,0,l>.6?m:glass,k);if(l>.6)bx(l*.9,h*.26,w+.012,0,.05+h*.55,0,glass,k);for(const a of[-.3,.3])for(const s of[-1,1]){const c=sh(new T.Mesh(CY,dark));c.scale.set(.1,.04,.1);c.rotation.x=Math.PI/2;c.position.set(a*l,.05,s*w/2-.02);k.add(c)}k.position.set(x,0,z);k.rotation.y=ry;g.add(k);return k};
const D={
raya(){bx(2.5,.55,2.5,0,0,0,B);win(2.5,.55,2.5,0,0,0,1,7,7,.75,.6);bx(1.5,5.6,1.5,0,.55,-.1);win(1.5,5.6,1.5,0,.55,-.1,20,6,6,.68,.6);slabs(1.5,5.6,1.5,0,.55,-.1,20,.06);bx(.9,.3,.9,0,6.15,-.1,B);cy(.02,.7,.3,6.45,-.1,dark);bx(.9,.05,.5,0,.4,1.4)},
drovox(){bx(2.3,.75,1.2,0,0,-.6);bx(2.4,.07,1.3,0,.75,-.6,B);for(let i=0;i<4;i++)bx(.42,.48,.03,-.84+i*.56,0,.01,glass);bx(.7,.35,.6,-.7,.82,-.7,B);win(.7,.35,.6,-.7,.82,-.7,1,3,2);bx(2.3,.05,.9,0,.62,.45,B);for(const x of[-1.05,1.05])cy(.025,.62,x,0,.82,dark);[-.8,-.25,.3,.85].forEach((x,i)=>veh(.44,.24,x,i%2?1.05:.6,Math.PI/2,i%2?A:B));const m=cy(.1,.34,.8,.98,-.6,B,0);m.rotation.x=0;m.scale.set(1,1,1);m.rotation.z=Math.PI;m.position.y=1.36;const b=sh(new T.Mesh(new T.SphereGeometry(.17,24,16),B));b.position.set(.8,1.44,-.6);G.add(b)},
cute(){bx(2.4,1.05,.75,0,0,-.75);win(2.4,1.05,.75,0,0,-.75,3,9,2);bx(.75,1.05,1.3,-.82,0,.25);win(.75,1.05,1.3,-.82,0,.25,3,2,5);bx(2.46,.06,.81,0,1.05,-.75,B);bx(.81,.06,1.36,-.82,1.05,.25,B);bx(.5,1.65,.5,.15,0,-.45);gable(.62,.35,.62,.15,1.65,-.45,B);const f=cy(.15,.03,.15,1.3,-.19,white);f.rotation.x=Math.PI/2;bx(1.35,.02,1.1,.5,0,.65,B);bx(1.2,.022,.02,.5,.002,.65,line);const r=sh(new T.Mesh(new T.TorusGeometry(.17,.01,6,30),line));r.rotation.x=Math.PI/2;r.position.set(.5,.025,.65);G.add(r);tree(1.2,-.1);tree(-.2,1.15,.8);tree(1.25,1.2,.8)},
jinni(){bx(2.3,.55,.9,0,0,-.7);win(2.3,.55,.9,0,0,-.7,1,8,3,.7,.6);for(let i=0;i<4;i++){const s=[];for(let a=0;a<=12;a++){const t=Math.PI*a/12;s.push([-.29*Math.cos(t),.24*Math.sin(t)])}ex(s,1,-.87+i*.58,.55,-.7,B)}for(let r=0;r<2;r++)for(let i=0;i<4;i++){const x=-.87+i*.58,z=.2+r*.7;bx(.36,.16,.22,x,0,z);const c=gable(.46,.14,.44,x,.36,z,(i+r)%2?A:B);for(const a of[-.19,.19])for(const b of[-.17,.17])cy(.012,.36,x+a,0,z+b,dark)}},
yozya(){bx(.85,2.5,2.2,-.65,0,0);win(.85,2.5,2.2,-.65,0,0,8,3,7,.66,.6);for(let f=0;f<8;f++)for(let i=0;i<7;i++)bx(.16,.03,.24,-.16,f*2.5/8+.04,-1.1+2.2*(i+.5)/7,B);bx(.95,.08,2.3,-.65,2.5,0,B);bx(.4,.25,.6,-.65,2.58,-.4);bx(1.1,.05,1.8,.6,0,.05,B);bx(.7,.02,1.3,.65,.05,.05,water);for(let i=0;i<4;i++){bx(.09,.04,.24,.16,.05,-.55+i*.36,white)}for(const z of[-.85,.95]){cy(.012,.4,.35,.05,z,dark);const u=sh(new T.Mesh(new T.ConeGeometry(.24,.12,8),B));u.position.set(.35,.48,z);G.add(u)}tree(1.25,-1.15,.9);tree(1.3,1.2)},
gym(){bx(2.2,.8,1.6,0,0,-.25);const s=[];for(let a=0;a<=20;a++){const t=Math.PI*a/20;s.push([-.86*Math.cos(t),.55*Math.sin(t)])}ex(s,2.3,0,.8,-.25,B,Math.PI/2);bx(1.9,.6,.03,0,.08,.56,glass);for(let i=0;i<7;i++)bx(.03,.62,.05,-.95+i*.317,.07,.56);win(.01,.8,1.6,0,0,-.25,1,0,0);bx(2.4,.02,.7,0,0,1.02,B);for(let i=0;i<5;i++)bx(.02,.022,.6,-1+i*.5,.002,1.02,line);tree(-1.25,.75,.8)},
ehub(){for(const[x,z,h]of[[-.75,-.75,1.3],[.7,-.75,.9],[-.75,.55,.9],[.7,.55,.6]]){bx(.85,h,.85,x,0,z);win(.85,h,.85,x,0,z,Math.round(h/.3),3,3);bx(.95,.05,.95,x,h,z,B);bx(.35,.18,.35,x+.1,h+.05,z-.1,B)}for(const[w,d,x,z]of[[2.7,.05,0,-1.33],[.05,2.7,-1.33,0],[.05,2.7,1.33,0],[.95,.05,-.87,1.33],[.95,.05,.87,1.33]])bx(w,.18,d,x,0,z);bx(.95,.06,.3,0,.42,1.33,B);for(const x of[-.42,.42])bx(.07,.42,.2,x,0,1.33);tree(0,-.1);tree(-.05,.65,.8);tree(.05,-.8,.8)},
rrs(){for(let i=0;i<4;i++)bx(2.7-i*.1,.05,2.5-i*.14,0,i*.05,0);bx(2.1,.95,1.7,0,.2,-.1);win(2.1,.95,1.7,0,.2,-.1,2,0,5);for(let i=0;i<7;i++)cy(.065,.95,-.93+i*.31,.2,.98);bx(2.25,.13,2.1,0,1.15,.05,B);gable(2.25,.32,.3,0,1.28,.95,B);cy(.5,.3,0,1.28,-.15);dome(.52,0,1.58,-.15,B,.95);cy(.015,.5,0,2.05,-.15,dark);bx(.24,.13,.01,.12,2.4,-.15,B)},
eserve(){bx(1.3,.6,1.1,-.5,0,-.6);gable(1.25,.5,1.45,-.5,.6,-.6,B,Math.PI/2);win(1.3,.6,1.1,-.5,0,-.6,1,3,2,.5,.5);bx(.95,.75,1.4,.75,0,-.45);bx(1.02,.06,1.47,.75,.75,-.45,B);bx(.7,.5,.03,.75,0,.26,glass);veh(.62,.36,-.75,.6,0);veh(.62,.36,.1,1.05,.1);veh(.62,.36,.75,.75,Math.PI/2);tree(-1.2,.15,.8);tree(-1.2,1.2)},
bus(){bx(2.4,.42,.45,0,0,-1.05);win(2.4,.42,.45,0,0,-1.05,1,8,1,.75,.6);for(let i=0;i<3;i++){const z=-.45+i*.72;bx(2.3,.05,.34,0,.72,z,B);for(const x of[-.95,0,.95])cy(.022,.72,x,0,z,dark)}veh(1.05,.42,-.5,-.1,0);veh(1.05,.42,.55,.62,0);veh(1.05,.42,-.45,1.3-.02,0,A)},
compass(){bx(2.3,.4,2.3,0,0,0,B);win(2.3,.4,2.3,0,0,0,1,7,7,.8,.6);const n=17;for(let i=0;i<n;i++){const s=1.25-.028*i,y=.4+i*.27,a=bx(s,.21,s,0,y,0,glass),b=bx(s+.1,.06,s+.1,0,y+.21,0);a.rotation.y=b.rotation.y=i*.045}cy(.32,.5,0,.4+n*.27,0,B,.05);cy(.015,.7,0,.9+n*.27,0,dark)},
cal(){bx(2.4,.55,2.4,0,0,0);for(const s of[-1,1])for(let i=0;i<6;i++){bx(.24,.36,.04,-1+i*.4,.04,s*1.2,dark);bx(.04,.36,.24,s*1.2,.04,-1+i*.4,dark)}bx(2.5,.06,2.5,0,.55,0,B);bx(.75,2,.75,0,.6,0);win(.75,1.3,.75,0,.7,0,4,2,2,.35,.55);bx(.9,.07,.9,0,2.6,0,B);for(const s of[-1,1]){const a=cy(.24,.03,0,2.28,s*.37,white);a.rotation.x=s*Math.PI/2;const b=cy(.24,.03,s*.37,2.28,0,white);b.rotation.z=-s*Math.PI/2}for(let i=0;i<8;i++)cy(.03,.4,.3*Math.cos(i*.785),2.67,.3*Math.sin(i*.785));cy(.36,.05,0,3.07,0,B);dome(.33,0,3.12,0,B,1.25);const m=sh(new T.Mesh(new T.TorusGeometry(.1,.022,8,24,4.6),dark));m.position.set(0,3.68,0);m.rotation.z=.9;G.add(m);for(const[x,z]of[[-1,-1],[1,-1],[-1,1],[1,1]])dome(.17,x,.61,z,B)},
majesty(){bx(2.2,.9,1,0,0,-.5);win(2.2,.9,1,0,0,-.5,2,9,3);gable(1.15,.35,2.35,0,.9,-.5,B,Math.PI/2);bx(.8,1.05,.35,0,0,.1);gable(.95,.3,.5,0,1.05,.12,B);for(let i=0;i<4;i++)cy(.035,.85,-.3+i*.2,.1,.38);bx(1,.1,.4,0,0,.4);cy(.015,1.1,-1.1,0,.6,dark);bx(.26,.15,.01,-.96,.93,.6,B);bx(.35,.012,.9,0,0,.98,B);tree(-.7,.95);tree(.7,.95);tree(1.2,.4,.8);tree(-1.25,1.15,.7)},
transiic(){for(let i=0;i<4;i++)ex([[-.3,0],[.3,0],[.3,.12],[-.3,.36]],1.5,-.9+i*.6,.8,-.5,B);bx(2.4,.8,1.5,0,0,-.5);for(let i=0;i<5;i++)bx(.32,.45,.03,-.92+i*.46,.08,.26,glass);bx(2.4,.04,.25,0,.6,.38,B);veh(.95,.5,-.6,.78,Math.PI/2);veh(.95,.5,.1,.85,Math.PI/2,A);veh(.95,.5,.8,.78,Math.PI/2)},
insta(){for(const[x,z,h]of[[-.75,-.6,3.1],[.15,-.6,2.3],[.9,-.6,1.5]]){bx(.78,h,1.1,x,0,z);win(.78,h,1.1,x,0,z,Math.round(h/.3),3,4,.6,.55);slabs(.78,h,1.1,x,0,z,Math.round(h/.3),.05);bx(.86,.07,1.18,x,h,z,B)}bx(2.5,.4,.6,0,0,.35,B);win(2.5,.4,.6,0,0,.35,1,8,2,.75,.6);tree(-1,1.1);tree(-.3,1.15,.85);tree(.4,1.1);tree(1.1,1.15,.85)},
multi(){[[-.88,.75,0],[0,1.05,1],[.88,.6,2]].forEach(([x,h,i])=>{bx(.76,h,1.5,x,0,-.35,i===1?B:A);bx(.6,h*.55,.03,x,.06,.41,glass);bx(.84,.05,1.62,x,h,-.33,i===1?A:B);bx(.5,.14,.05,x,h+.05,.3,i===1?A:B)});bx(2.6,.02,.9,0,0,.95,B);for(const x of[-.9,0,.9]){bx(.4,.1,.12,x,.02,1.1,white);tree(x+.42,1.2,.65)}}};
const off=1.5*S,offZ=(rows-1)/2*S,E=4*S+.6,EZ=rows*S+.6,groups={},pickable=[];
G=sc;bx(E+.7,.62,EZ+.7,0,-.75,0,under);bx(E,.13,EZ,0,-.13,0,board);
// the city sits on a chip: metal legs down each side
{const L=[],n=19,m=Math.round(n*rows/4);for(const s of[-1,1]){for(let i=0;i<n;i++){const x=-E/2+E*(i+.5)/n;L.push([x,-.5,s*(EZ/2+.55),.34,.12,.5],[x,-1.02,s*(EZ/2+.8),.34,.6,.12],[x,-1.02,s*(EZ/2+1.02),.34,.1,.5])}
 for(let i=0;i<m;i++){const z=-EZ/2+EZ*(i+.5)/m;L.push([s*(E/2+.55),-.5,z,.5,.12,.34],[s*(E/2+.8),-1.02,z,.12,.6,.34],[s*(E/2+1.02),-1.02,z,.5,.1,.34])}}
 const o=sh(new T.InstancedMesh(C,copper,L.length));L.forEach((l,i)=>{q.position.set(l[0],l[1],l[2]);q.scale.set(l[3],l[4],l[5]);q.updateMatrix();o.setMatrixAt(i,q.matrix)});sc.add(o)}
for(const p of P){const g=new T.Group();g.position.set(p.x*S-off,.06,p.z*S-offZ);g.userData=p;G=g;A=mt('#352c44',.75);B=mt('#8a7bb0',.7);
 const pad=mt('#4a3f5c',.8);G=g;bx(3.7,.06,3.7,0,-.06,0,pad);g.userData.m=[[A,A.color.clone(),.3],[B,B.color.clone(),.82],[pad,pad.color.clone(),.3]];(D[p.b]||D.multi)();for(const[x,z]of[[-1.62,-1.62],[1.62,-1.62],[-1.62,1.62],[1.62,1.62]])tree(x,z,.75);sc.add(g);groups[p.k]=g;pickable.push(g)}
G=sc;const lanesX=[-1,0,1].map(v=>v*S),lanesZ=[...Array(rows-1)].map((_,i)=>(i+1)*S-offZ-S/2);
// copper traces in place of road markings, with a branch from the lanes to every building
const flat=(w,d,x,z,ry=0)=>{const o=new T.Mesh(C,copper);o.scale.set(w,.012,d);o.position.set(x,0,z);o.rotation.y=ry;o.receiveShadow=true;sc.add(o)},via=(x,z,r=.09)=>{const o=new T.Mesh(CY,copper);o.scale.set(r*2,.02,r*2);o.position.set(x,0,z);sc.add(o);const h=new T.Mesh(CY,under);h.scale.set(r,.026,r);h.position.set(x,0,z);sc.add(h)};
const TR=[-.36,-.12,.12,.36];
for(const z of lanesZ)for(const o of TR)flat(E-.5,.045,0,z+o);for(const x of lanesX)for(const o of TR)flat(.045,EZ-.5,x+o,0);
for(const z of lanesZ)for(const x of lanesX)for(const a of TR)for(const b of TR)if(Math.abs(a)===Math.abs(b))via(x+a,z+b,.075);
for(const g of pickable){const x=g.position.x,z=g.position.z,s=x<0?1:-1,lane=x+s*S/2;for(const o of[-.9,-.3,.3,.9]){flat(.55,.045,x+s*2.05,z+o);via(lane-s*.36,z+o,.07)}}
// data on the traces
const bits=[];if(!still)for(let i=0;i<14;i++){const ax=i%2,l=ax?lanesX:lanesZ,o=new T.Mesh(C,bit),tr=TR[(i*3)%4];o.scale.set(ax?.09:.42,.07,ax?.42:.09);sc.add(o);bits.push([o,ax,l[(i>>1)%l.length]+tr,(tr<0?1:-1)*(2.2+i%3*.7),i*3.7])}
// Thousands of small boxes are slow on a phone, so the still ones that share a material become one mesh.
const join=(root,skip=[])=>{const sets=new Map();root.updateMatrixWorld(true);const inv=root.matrixWorld.clone().invert();
 const walk=o=>{if(skip.includes(o))return;if(o.isMesh&&!o.isInstancedMesh){const k=o.material.uuid+o.castShadow+o.receiveShadow;sets.has(k)||sets.set(k,[]);sets.get(k).push(o)}o.children.forEach(walk)};walk(root);
 for(const L of sets.values()){if(L.length<2)continue;const pos=[],nor=[];for(const o of L){const g=(o.geometry.index?o.geometry.toNonIndexed():o.geometry.clone()).applyMatrix4(inv.clone().multiply(o.matrixWorld));pos.push(g.attributes.position.array);nor.push(g.attributes.normal.array);o.parent.remove(o)}
  const flat=a=>{const r=new Float32Array(a.reduce((n,x)=>n+x.length,0));let i=0;for(const x of a){r.set(x,i);i+=x.length}return r},g=new T.BufferGeometry();g.setAttribute('position',new T.BufferAttribute(flat(pos),3));g.setAttribute('normal',new T.BufferAttribute(flat(nor),3));const m=new T.Mesh(g,L[0].material);m.castShadow=L[0].castShadow;m.receiveShadow=L[0].receiveShadow;root.add(m)}};
pickable.forEach(g=>join(g));join(sc,[...pickable,...bits.map(b=>b[0])]);
// camera
const V=(x,y,z)=>new T.Vector3(x,y,z),now={t:V(0,.6,0),d:60,a:.72,e:.62},to={t:V(0,.6,0),d:60,a:.72,e:.62};let hot=null,busy=true,seen=true;
fly=()=>{const g=cur&&groups[cur],k=box.clientHeight/box.clientWidth,w=small.matches&&!g?1.03*k:Math.max(1,1.12*k);if(g){const tall={raya:3,compass:2.6,cal:1.7,yozya:1.3,insta:1.5}[by(cur).b]||.75;to.t.set(g.position.x,tall,g.position.z);to.d=({raya:23,compass:21,cal:16.5}[by(cur).b]||13.5)*w;to.e=.5}else{to.t.set(0,.2,0);to.d=69*w*(1+(far-1)*.7);to.e=.62}
 to.a=Math.round((now.a-.72)/(Math.PI*2))*Math.PI*2+.72;if(still)Object.assign(now,{d:to.d,a:to.a,e:to.e}),now.t.copy(to.t);busy=true};
const tint=new T.Color(),tick=()=>{let mv=false;for(const k in groups){const u=groups[k].userData,on=k===cur?1:k===hot?.45:0;for(const[m,base,f]of u.m){tint.set(u.h).convertSRGBToLinear();const w=base.clone().lerp(tint,f*on);if(Math.abs(w.r-m.color.r)+Math.abs(w.g-m.color.g)+Math.abs(w.b-m.color.b)>.003){m.color.lerp(w,still?1:.12);mv=true}}}return mv};
hemi.color.set(0xe9e2ff);hemi.groundColor.set(0x3a2f4d);hemi.intensity=.75;sun.intensity=1.35;fill.intensity=.45;glass.emissive.set('#8fd3e2');glass.emissiveIntensity=.35;
const size=()=>{const w=box.clientWidth,h=box.clientHeight;re.setSize(w,h,false);cam.aspect=w/h;cam.updateProjectionMatrix();fly()};const ro=new ResizeObserver(size);ro.observe(box);size();
const io=new IntersectionObserver(e=>{seen=e[0].isIntersecting});io.observe(box);
const place=()=>{cam.position.set(now.t.x+now.d*Math.cos(now.e)*Math.sin(now.a),now.t.y+now.d*Math.sin(now.e),now.t.z+now.d*Math.cos(now.e)*Math.cos(now.a));cam.lookAt(now.t)};
const high=k=>({raya:7,compass:6.3,cal:4.2,insta:3.7,yozya:3}[by(k).b]||2);
// one event at a time, over the building it belongs to
const ev=$('ev'),talkers=P.filter(p=>EVENTS[p.k]);let told=-1;
const event=t=>{const n=Math.floor(t/2400),on=!cur&&!hot&&talkers.length&&(still||t%2400<1900);ev.classList.toggle('s',!!on);if(!on)return;const p=talkers[(still?1:n*7+1)%talkers.length];if(told!==p.k){told=p.k;ev.textContent=EVENTS[p.k]}
 const g=groups[p.k];v3.set(g.position.x,high(p.k),g.position.z).project(cam);const w=ev.offsetWidth;ev.style.transform=`translate(${Math.max(4,Math.min(box.clientWidth-w-4,(v3.x+1)/2*box.clientWidth-w/2))}px,${Math.max(4,(1-v3.y)/2*box.clientHeight-34)}px)`};
const v3=V(0,0,0),label=()=>{const k=hot&&hot!==cur?hot:null;lb.classList.toggle('s',!!k);if(!k)return;const g=groups[k];v3.set(g.position.x,high(k),g.position.z).project(cam);lb.textContent=by(k).n;const w=lb.offsetWidth,x=(v3.x+1)/2*box.clientWidth-w/2;lb.style.transform=`translate(${Math.max(4,Math.min(box.clientWidth-w-4,x))}px,${Math.max(4,(1-v3.y)/2*box.clientHeight-28)}px)`};
const draw=t=>{for(const[c,ax,l,v,o]of bits){const L=(ax?EZ:E)-.5,u=(((t/1000*v+o)%L)+L)%L-L/2;if(ax)c.position.set(l,0,u);else c.position.set(u,0,l)}place();re.render(sc,cam);label();event(t)};
re.shadowMap.autoUpdate=false;re.shadowMap.needsUpdate=true;
let last=0;const loop=t=>{requestAnimationFrame(loop);if(!seen||document.hidden)return;let mv=tick();for(const k of['d','a','e']){const x=to[k]-now[k];if(Math.abs(x)>.002){now[k]+=x*.07;mv=true}}if(now.t.distanceTo(to.t)>.004){now.t.lerp(to.t,.07);mv=true}
 if(mv||busy||(bits.length&&t-last>32)){busy=false;last=t;draw(t)}};
draw(0);cv.classList.add('up');setTimeout(()=>{box.querySelector('img').style.visibility='hidden'},700);requestAnimationFrame(loop);
// pointer: drag turns, a press without a drag picks
const ray=new T.Raycaster(),m2=new T.Vector2(),at=e=>{const r=cv.getBoundingClientRect();m2.set((e.clientX-r.left)/r.width*2-1,1-(e.clientY-r.top)/r.height*2);ray.setFromCamera(m2,cam);const h=ray.intersectObjects(pickable,true)[0];let o=h&&h.object;while(o&&!o.userData.k)o=o.parent;return o?o.userData.k:null};
let dn=null,mvd=0;cv.addEventListener('pointerdown',e=>{dn=[e.clientX,to.a];mvd=0;cv.setPointerCapture(e.pointerId)});
cv.addEventListener('pointermove',e=>{if(dn){const x=e.clientX-dn[0];mvd=Math.max(mvd,Math.abs(x));if(mvd>5)to.a=dn[1]-x*.007}else if(e.pointerType==='mouse'){const k=at(e);if(k!==hot){hot=k;busy=true;cv.style.cursor=k?'pointer':''}}});
cv.addEventListener('pointerup',e=>{if(dn&&mvd<=5){const k=at(e);if(k&&k!==cur){hot=null;show(k)}}dn=null});cv.addEventListener('pointercancel',()=>{dn=null});cv.addEventListener('pointerleave',()=>{hot=null;busy=true});
fly();
}
try{if(window.THREE)model()}catch(e){console.error(e);$('hint').textContent='Pick a project from the list below.'}
}
