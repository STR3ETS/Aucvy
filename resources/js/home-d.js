/*
 | De home (ontwerp D, aucvy-homepage.zip): logo-animatie, pitchvideo, de
 | telefoon met vijf stappen, scroll-onthulling, kaarten die meekantelen,
 | de uitbetalingsstappen, zoeken met Ivy en de carrousels.
 |
 | Zoeken met Ivy filtert tijdens het typen de kaarten op deze pagina;
 | Enter of de knop gaat naar de echte zoekresultaten op Veilingen.
 */
(function(){
  var root=document.documentElement; root.classList.add('js');
  var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fmt=function(n){return '€ '+Math.round(n).toLocaleString('nl-NL')};


  // Logo: tekent zichzelf bij laden, veert elke vijf seconden op en direct bij hover
  var brand=document.getElementById('brand');
  if(brand&&!reduce){var strike=function(){if(document.hidden)return;brand.classList.add('ready');brand.classList.remove('hammer');void brand.offsetWidth;brand.classList.add('hammer')};brand.addEventListener('pointerenter',strike);setTimeout(strike,2600);setInterval(strike,20000);
    brand.addEventListener('animationend',function(e){if(e.animationName==='gvSwing')brand.classList.remove('hammer')})}

  // Pitchvideo
  var pv=document.getElementById('pitch'), pb=document.getElementById('playbtn');
  if(pv&&pb){var warm=function(){if(pv.preload!=='auto'){pv.preload='auto'}};['pointerenter','focus','touchstart'].forEach(function(ev){pb.addEventListener(ev,warm,{passive:true})});pb.addEventListener('click',function(){pb.classList.add('busy');pv.controls=true;var pr=pv.play();if(pr&&pr.catch)pr.catch(function(){pb.classList.remove('busy')})});pv.addEventListener('playing',function(){pb.classList.remove('busy');pb.style.display='none'});
    pv.addEventListener('ended',function(){pv.controls=false;pb.style.display='flex';pb.querySelector('span').firstChild.textContent='Bekijk opnieuw'})}


  // H1: de 5 telt op zodra de derde regel binnenkomt
  var five=document.getElementById('five');
  if(five&&!reduce){five.textContent='0';var n=0;setTimeout(function tk(){n++;five.textContent=n;five.classList.remove('tick');void five.offsetWidth;five.classList.add('tick');if(n<5)setTimeout(tk,150)},1500)}


  // Stippen: de lichtvlek volgt de cursor in de hero
  var hb=document.getElementById('heroband'), dg=document.getElementById('dotglow');
  if(hb&&dg&&!reduce&&window.matchMedia('(hover:hover) and (pointer:fine)').matches){
    hb.addEventListener('pointermove',function(e){var r=hb.getBoundingClientRect();var pos=(e.clientX-r.left-380)+'px '+(e.clientY-r.top-280)+'px';dg.classList.add('follow');dg.style.webkitMaskPosition=pos;dg.style.maskPosition=pos});
    hb.addEventListener('pointerleave',function(){dg.classList.remove('follow');dg.style.webkitMaskPosition='';dg.style.maskPosition=''});
  }


  // Telefoon: speelt de vijf handelingen af en volgt de lijst ernaast
  var pm=document.getElementById('pm'), fl=document.getElementById('flist');
  if(pm&&fl){var fb=[].slice.call(fl.querySelectorAll('.fbtn')), cur=1, tm=null;
    function go(n){cur=n;pm.setAttribute('data-step',n);var fn=document.getElementById('fcn');if(fn)fn.textContent=n;fb.forEach(function(b){b.classList.toggle('past',+b.dataset.go<n)});fb.forEach(function(b){b.setAttribute('aria-current',String(+b.dataset.go===n))})}
    function play(){if(reduce)return;fl.classList.add('auto');clearInterval(tm);tm=setInterval(function(){if(!document.hidden)go(cur%5+1)},4600)}
    var rs=null;function hold(){clearInterval(tm);clearTimeout(rs);fl.classList.remove('auto')}function later(ms){clearTimeout(rs);rs=setTimeout(play,ms)}fb.forEach(function(b){b.addEventListener('click',function(){hold();go(+b.dataset.go);later(9000)})});fl.addEventListener('pointerenter',function(e){if(e.pointerType==='mouse')hold()});fl.addEventListener('pointerleave',function(e){if(e.pointerType==='mouse')later(1200)});fl.addEventListener('focusin',hold);fl.addEventListener('focusout',function(){later(4000)});fl.addEventListener('keydown',function(e){var d=e.key==='ArrowDown'?1:e.key==='ArrowUp'?-1:0;if(!d)return;e.preventDefault();var n=Math.min(5,Math.max(1,cur+d));go(n);fb[n-1].focus()});
    if('IntersectionObserver' in window){new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){go(1);play()}else{clearInterval(tm)}})},{threshold:.3}).observe(pm)}else play();
  }


  // Voortgangsbalk, parallax en actieve menulink
  var secs=[].slice.call(document.querySelectorAll('main section[id]')), links=[].slice.call(document.querySelectorAll('.nav a'));
  var pars=[].slice.call(document.querySelectorAll('.foot-word,.frame')), tick=false;
  function onScroll(){tick=false;var y=window.scrollY,h=document.documentElement.scrollHeight-window.innerHeight,vh=window.innerHeight;
    root.style.setProperty('--sp',h>0?(y/h).toFixed(4):0);root.style.setProperty('--sy',Math.round(y));
    pars.forEach(function(el){var r=el.getBoundingClientRect();var pr=Math.max(0,Math.min(1,1-(r.top-vh*.35)/(vh*.65)));el.style.setProperty('--p',pr.toFixed(3))});
    var curId='';secs.forEach(function(sc){if(sc.getBoundingClientRect().top<vh*.4)curId=sc.id});
    links.forEach(function(a){a.classList.toggle('on',a.getAttribute('href')==='#'+curId)});}
  window.addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(onScroll)}},{passive:true});onScroll();

  var fine=window.matchMedia('(hover:hover) and (pointer:fine)').matches;
  if(!reduce&&fine){
    // Kaarten kantelen mee met de cursor, met een lichtvlek
    [].forEach.call(document.querySelectorAll('.cell,.plan,.rv-card,.trustcard,.vs-old,.vs-new,.flow li,.step,.live,.panel .lot,.cat'),function(el){
      el.classList.add('tilt');var max=el.classList.contains('cell')||el.classList.contains('trustcard')?3.5:6;
      el.addEventListener('pointermove',function(e){var r=el.getBoundingClientRect(),x=(e.clientX-r.left)/r.width,y=(e.clientY-r.top)/r.height;
        el.classList.add('lit');el.style.setProperty('--gx',(x*100).toFixed(1)+'%');el.style.setProperty('--gy',(y*100).toFixed(1)+'%');
        if(!el.closest('.vs-row'))el.style.transform='perspective(900px) rotateY('+((x-.5)*max*2).toFixed(2)+'deg) rotateX('+((.5-y)*max*2).toFixed(2)+'deg) translateY(-4px)';
        el.style.transition='transform .12s ease-out'});
      el.addEventListener('pointerleave',function(){el.classList.remove('lit');el.style.transition='transform .6s cubic-bezier(.34,1.56,.64,1)';el.style.transform=''});
    });
    // Knoppen trekken licht naar de cursor
    [].forEach.call(document.querySelectorAll('.btn'),function(b){
      b.addEventListener('pointermove',function(e){var r=b.getBoundingClientRect();b.style.transform='translate('+((e.clientX-r.left-r.width/2)*.18).toFixed(1)+'px,'+((e.clientY-r.top-r.height/2)*.3).toFixed(1)+'px)'});
      b.addEventListener('pointerleave',function(){b.style.transform=''});
    });
    // Zachte lichtvlek die de cursor volgt
    var cg=document.getElementById('cg'),cx=0,cy=0,tx=0,ty=0,on=false;
    window.addEventListener('pointermove',function(e){tx=e.clientX;ty=e.clientY;if(!on){on=true;cg.style.opacity=1;cx=tx;cy=ty;loop()}},{passive:true});
    function loop(){cx+=(tx-cx)*.12;cy+=(ty-cy)*.12;cg.style.transform='translate('+cx.toFixed(1)+'px,'+cy.toFixed(1)+'px)';requestAnimationFrame(loop)}
  }


  // Uitbetaling: de stip loopt de vier stappen af, in een lus
  var pay=document.getElementById('pay');
  if(pay){var pl=[].slice.call(pay.querySelectorAll('.flow2 li')),po=document.getElementById('payout'),pa=-1,pt=null;
    function setP(n){pa=n;pay.style.setProperty('--a',Math.max(0,n));pl.forEach(function(li,i){li.classList.toggle('done',i<=n);li.classList.toggle('act',i===n)});
      if(n===3)tween(po,0,3570,900,function(v){po.textContent='€ '+Math.round(v).toLocaleString('nl-NL')})}
    if(reduce){setP(3);pl.forEach(function(li){li.classList.remove('act')})}
    else if('IntersectionObserver' in window){new IntersectionObserver(function(es){es.forEach(function(e){clearInterval(pt);if(e.isIntersecting){setP(-1);pt=setInterval(function(){setP(pa>=3?-1:pa+1)},2600);setTimeout(function(){if(pa<0)setP(0)},700)}})},{threshold:.35}).observe(pay)}
    else setP(3);
    if(!reduce){pl.forEach(function(li,i){li.addEventListener('pointerenter',function(e){if(e.pointerType!=='mouse')return;clearInterval(pt);setP(i)});li.addEventListener('pointerleave',function(e){if(e.pointerType!=='mouse')return;clearInterval(pt);pt=setInterval(function(){setP(pa>=3?-1:pa+1)},2600)})})}
  }


  // Onderbalk (telefoon): verdwijnt zolang de knoppen in de hero, de afsluiter of de footer in beeld zijn
  var dock=document.querySelector('.dock');
  if(dock&&'IntersectionObserver' in window){var seen=new Set(),dio=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)seen.add(e.target);else seen.delete(e.target)});dock.classList.toggle('off',seen.size>0)},{threshold:.2});
    [document.querySelector('#hero .btn'),document.querySelector('.cta'),document.querySelector('.foot-in')].forEach(function(el){if(el)dio.observe(el)})}


  // Zoeken met Ivy: filtert de categorieën en kavels op deze pagina
  var isf=document.getElementById('ivysearch'), iq=document.getElementById('iq'), ires=document.getElementById('ivyres');
  if(isf&&iq&&ires){
    var icats=[].slice.call(document.querySelectorAll('.cats .cat')), ilots=[].slice.call(document.querySelectorAll('.lots .lot')), ichips=[].slice.call(document.querySelectorAll('.ivychips button'));
    var stop={tot:1,onder:1,max:1,maximaal:1,euro:1,een:1,zoek:1,met:1,voor:1,van:1,het:1,graag:1,wil:1,naar:1,iets:1,der:1,den:1};
    var norm=function(t){return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'')};
    var price=function(l){var st=l.querySelector('.pr strong');return st?parseInt(st.textContent.replace(/\D/g,''),10):0};
    function search(q){
      q=norm(q.trim());
      ichips.forEach(function(c){c.classList.toggle('on',norm(c.dataset.q)===q)});
      var pm2=q.match(/(?:tot|onder|max(?:imaal)?)\s*€?\s*([\d.]+)\s*(k)?/), cap=pm2?parseInt(pm2[1].replace(/\./g,''),10)*(pm2[2]?1000:1):null;
      var words=q.replace(/€?\s*[\d.]+k?/g,' ').split(/[^a-z]+/).filter(function(w){return w.length>2&&!stop[w]});
      if(!words.length&&cap===null){icats.concat(ilots).forEach(function(e){e.classList.remove('dim')});ires.hidden=true;return}
      var hit=function(el){var t=norm(el.textContent);return !words.length||words.some(function(w){return t.indexOf(w)>-1||(w.length>4&&t.indexOf(w.slice(0,-1))>-1)})};
      var nl=0,nc=0;
      ilots.forEach(function(l){var ok=hit(l)&&(cap===null||price(l)<=cap);l.classList.toggle('dim',!ok);if(ok)nl++});
      var metas=ilots.filter(function(l){return !l.classList.contains('dim')}).map(function(l){var m=l.querySelector('.meta');return m?norm(m.textContent):''});
      icats.forEach(function(c){var nm=norm(c.querySelector('b').textContent);var ok=words.length>0&&(hit(c)||metas.some(function(m){return m.indexOf(nm)>-1}));c.classList.toggle('dim',!ok&&!(words.length===0));if(ok)nc++});
      var lab=iq.value.trim().replace(/[<>&]/g,'');
      var parts=[];if(nl)parts.push(nl+(nl===1?' kavel':' kavels'));if(nc)parts.push(nc+(nc===1?' categorie':' categorieën'));
      ires.innerHTML=(parts.length?'Ivy vond '+parts.join(' en ')+' voor “'+lab+'”.':'Ivy vond nog niets voor “'+lab+'”. <a href="'+(isf.dataset.sell||'#verkopen')+'">Plaats als eerste een kavel</a>')+' <button type="button" id="ivyclr">Wis zoekopdracht</button>';
      ires.hidden=false;ires.style.animation='none';void ires.offsetWidth;ires.style.animation='';
      document.getElementById('ivyclr').addEventListener('click',function(){iq.value='';search('');iq.focus()});
    }
    var ist=null;iq.addEventListener('input',function(){clearTimeout(ist);ist=setTimeout(function(){search(iq.value)},220)});
    iq.addEventListener('keydown',function(e){if(e.key==='Escape'){iq.value='';search('')}});
    ichips.forEach(function(c){c.addEventListener('click',function(){iq.value=c.dataset.q;search(iq.value)})});
    // voorbeeldvragen typen zichzelf in het lege veld
    if(!reduce){var ex=['Ik zoek een heftruck tot € 8.000','Koeling voor mijn horecazaak','Kantoormeubilair voor zes werkplekken'],ei=0,ec=0,ed=1;
      setInterval(function(){if(document.activeElement===iq||iq.value||document.hidden)return;var t=ex[ei];ec+=ed;if(ec>t.length+22){ed=-2}if(ec<=0){ec=0;ed=1;ei=(ei+1)%ex.length}iq.placeholder=ec>0?t.slice(0,Math.min(ec,t.length)):'Vraag het Ivy: wat zoekt u?'},70);
      iq.addEventListener('focus',function(){iq.placeholder='Vraag het Ivy: wat zoekt u?'})}
  }


  // Vragen: één antwoord tegelijk open (ook in browsers zonder name-groepering)
  var fd=[].slice.call(document.querySelectorAll('.faq details'));
  fd.forEach(function(d){d.addEventListener('toggle',function(){if(d.open)fd.forEach(function(o){if(o!==d)o.open=false})})});

  // Stap 4: animatie speelt alleen als ze in beeld is
  var bv=document.getElementById('bodvid');
  if(bv){if(reduce){bv.controls=true}else if('IntersectionObserver' in window){new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){var pr=bv.play();if(pr&&pr.catch)pr.catch(function(){})}else bv.pause()})},{threshold:.35}).observe(bv)}else{bv.autoplay=true}}

  // Reviewcarrousel: pijlen, stippen en toetsenbord
  var pct=document.getElementById('pctrack');
  if(pct){var pcr=document.getElementById('pcar'),pds=[].slice.call(pcr.querySelectorAll('.pcar-dots i')),pp=pcr.querySelector('.prev'),pn=pcr.querySelector('.next');
    var pstep=function(){var c=pct.querySelector('.pc');return c?c.getBoundingClientRect().width+12:300};
    var pupd=function(){var i=Math.round(pct.scrollLeft/pstep()),mx=pct.scrollWidth-pct.clientWidth-4;pds.forEach(function(d,k){d.classList.toggle('on',k===Math.min(i,pds.length-1)||(pct.scrollLeft>=mx&&k===pds.length-1&&false))});
      var per=Math.max(1,Math.round(pct.clientWidth/pstep()));pds.forEach(function(d,k){d.classList.toggle('on',k>=i&&k<i+per)});pp.disabled=pct.scrollLeft<4;pn.disabled=pct.scrollLeft>=mx};
    var pgo=function(d){pct.scrollBy({left:d*pstep(),behavior:reduce?'auto':'smooth'})};
    pp.addEventListener('click',function(){pgo(-1)});pn.addEventListener('click',function(){pgo(1)});
    pct.addEventListener('scroll',function(){window.requestAnimationFrame(pupd)},{passive:true});
    pct.addEventListener('keydown',function(e){if(e.key==='ArrowRight'){e.preventDefault();pgo(1)}if(e.key==='ArrowLeft'){e.preventDefault();pgo(-1)}});
    window.addEventListener('resize',pupd);pupd()}

  // Aanbod-slider: pijlen en toetsenbord
  var ltr=document.getElementById('lotrack');
  if(ltr){var lp=document.querySelector('.ln.prev'),lnx=document.querySelector('.ln.next');
    var lstep=function(){var c=ltr.querySelector('.lot');return c?c.getBoundingClientRect().width+18:300};
    var lupd=function(){lp.disabled=ltr.scrollLeft<4;lnx.disabled=ltr.scrollLeft>=ltr.scrollWidth-ltr.clientWidth-4};
    var lgo=function(d){ltr.scrollBy({left:d*lstep(),behavior:reduce?'auto':'smooth'})};
    lp.addEventListener('click',function(){lgo(-1)});lnx.addEventListener('click',function(){lgo(1)});
    ltr.addEventListener('scroll',function(){window.requestAnimationFrame(lupd)},{passive:true});
    ltr.addEventListener('keydown',function(e){if(e.key==='ArrowRight'){e.preventDefault();lgo(1)}if(e.key==='ArrowLeft'){e.preventDefault();lgo(-1)}});
    window.addEventListener('resize',lupd);lupd()}

  // Gefaseerde hero-opkomst
  var hero=document.getElementById('hero');
  requestAnimationFrame(function(){requestAnimationFrame(function(){hero.classList.add('go')})});

  // Tellers met slow-in/slow-out
  function tween(el,from,to,ms,render){
    if(reduce||ms<=0){render(to);return}
    var t0=null;
    function step(t){ if(t0===null)t0=t; var p=Math.min(1,(t-t0)/ms); var e=1-Math.pow(1-p,3); render(from+(to-from)*e); if(p<1)requestAnimationFrame(step)}
    requestAnimationFrame(step);
  }

  // Scroll-onthulling
  var items=[].slice.call(document.querySelectorAll('.rv'));
  function show(el){
    el.classList.add('in');
    [].forEach.call(el.querySelectorAll('[data-count]'),count);
    if(el.hasAttribute('data-count'))count(el);
  }
  function count(el){
    if(el.dataset.done)return; el.dataset.done='1';
    var to=parseFloat(el.dataset.count), pre=el.dataset.prefix||'', suf=el.dataset.suffix||'';
    var fr=el.dataset.from!==undefined?parseFloat(el.dataset.from):(to>100?to*0.6:0);tween(el,fr,to,el.dataset.from!==undefined?1500:900,function(v){el.textContent=pre+Math.round(v).toLocaleString('nl-NL')+suf});
  }
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){show(e.target);io.unobserve(e.target)}})},{threshold:.18,rootMargin:'0px 0px -6% 0px'});
    items.forEach(function(el){io.observe(el)});
  } else items.forEach(show);

  // Rekenhulp: accepteert elke schrijfwijze (10000, € 10.000, 10k, 12.500,50)
  var RATE=0.16, bid=document.getElementById('bid'), chips=[].slice.call(document.querySelectorAll('.chip'));
  var oldT=document.getElementById('oldTotal'), newT=document.getElementById('newTotal'), sav=document.getElementById('saving');
  var cur={o:11600,n:10000,s:1600};
  function parse(s){
    s=String(s).toLowerCase().replace(/\s|€|eur(o)?/g,'');
    var mult=1; if(/k$/.test(s)){mult=1000;s=s.slice(0,-1)} else if(/(mln|m)$/.test(s)){mult=1e6;s=s.replace(/(mln|m)$/,'')}
    if(s.indexOf(',')>-1) s=s.replace(/\./g,'').replace(',','.');
    else if(/^\d{1,3}(\.\d{3})+$/.test(s)) s=s.replace(/\./g,'');
    s=s.replace(/[^\d.]/g,'');
    var v=parseFloat(s)*mult; if(!isFinite(v)||v<=0) return null;
    return Math.min(v,100000000);
  }
  function update(v,animate){
    var t={o:v*(1+RATE),n:v,s:v*RATE}, f=cur; cur=t;
    var ms=animate?450:0;
    tween(oldT,f.o,t.o,ms,function(x){oldT.textContent=fmt(x)});
    tween(newT,f.n,t.n,ms,function(x){newT.textContent=fmt(x)});
    tween(sav,f.s,t.s,ms,function(x){sav.textContent=fmt(x)});
    if(animate&&!reduce){sav.classList.remove('pop');void sav.offsetWidth;sav.classList.add('pop')}
    chips.forEach(function(c){c.setAttribute('aria-pressed',String(+c.dataset.v===Math.round(v)))});
  }
  bid.addEventListener('input',function(){var v=parse(bid.value); if(v!==null)update(v,true)});
  bid.addEventListener('blur',function(){var v=parse(bid.value); bid.value=fmt(v===null?cur.n:v)});
  bid.addEventListener('focus',function(){bid.select()});
  document.getElementById('calc').addEventListener('submit',function(e){e.preventDefault();bid.blur()});
  chips.forEach(function(c){c.addEventListener('click',function(){var v=+c.dataset.v; bid.value=fmt(v); update(v,true)})});

  // Kopbalk krijgt een achtergrond zodra er gescrold wordt
  var tb=document.getElementById('topbar'); function onS(){tb.classList.toggle('solid',window.scrollY>40)} onS(); window.addEventListener('scroll',onS,{passive:true});
})();
