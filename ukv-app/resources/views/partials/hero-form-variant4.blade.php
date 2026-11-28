{{-- Hero form VARIANT 4 (premium design pass): same 2-step flow as variant 2 (Country ->
     Name + Phone) and the exact same lead pipeline/JS/validation, built on top of variant 2's
     already-reviewed markup rather than written from scratch. Only the visual layer is new:
     the card reads as a visa-file dossier, with a wax-seal stamp pinned to its top-right
     corner that fills in as the visitor progresses (UK -> destination ISO -> OK) — the one
     deliberate signature element, everything else stays disciplined and reuses the real brand
     tokens (--navy/--gold/--serif/--sans from lp-gold.css), no new fonts or CSS files.
     Design exploration — default OFF, only active when config('ukv.hero_form.variant')==='4'.
     See memory [[hero-form-variants]] for the variant-switch history. --}}
@php
  $bpWa = config('ukv.whatsapp') ?: '447882747584';
@endphp
<div class=hf4wrap>
 <div class=hf4seal id=hf4seal>
  <span class=hf4sealtop>UK</span>
  <span class=hf4sealmid id=hf4sealmid>01</span>
  <span class=hf4sealbot>File</span>
 </div>

<div id=hf4-step1>
  <div class=htoprow><span class=pill>Step 1 of 2</span></div>
  <h2 class=q>Where are you going?</h2>
  <div class=grid id=hf4hcgrid style="grid-template-columns:repeat(2,1fr)">
    <button type=button class=tile onclick="hf4pick('Spain','es')"><img class=hflag src="https://flagcdn.com/w80/es.png" width="26" height="19" alt=""><span class=cn>Spain</span></button>
    <button type=button class=tile onclick="hf4pick('France','fr')"><img class=hflag src="https://flagcdn.com/w80/fr.png" width="26" height="19" alt=""><span class=cn>France</span></button>
    <button type=button class=tile onclick="hf4pick('Italy','it')"><img class=hflag src="https://flagcdn.com/w80/it.png" width="26" height="19" alt=""><span class=cn>Italy</span></button>
    <button type=button class=tile onclick="hf4pick('Germany','de')"><img class=hflag src="https://flagcdn.com/w80/de.png" width="26" height="19" alt=""><span class=cn>Germany</span></button>
    <button type=button class=tile onclick="hf4pick('Greece','gr')"><img class=hflag src="https://flagcdn.com/w80/gr.png" width="26" height="19" alt=""><span class=cn>Greece</span></button>
    <button type=button class=tile onclick="hf4hCsearch()"><img class=hflag src="https://flagcdn.com/w80/eu.png" width="26" height="19" alt=""><span class=cn>Other Schengen</span></button>
  </div>
  <div id=hf4hcwrap class=mhide style="margin-top:10px">
    <div class=msearch><span class=euchip><img class=flag src="https://flagcdn.com/w80/eu.png" width="24" height="17" alt=""><span>Schengen</span></span><input id=hf4hcq placeholder="Search countries" oninput="hf4hCrender(this.value)" autocomplete=off><button type=button class=bk onclick="hf4hCclose()">Cancel</button></div>
    <ul class=mres id=hf4hclist></ul>
  </div>
</div>

<div id=hf4-step2 style="display:none">
  <div class=htoprow><button type=button class=back id=hf4back aria-label=Back onclick="hf4back()"><svg viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.4 stroke-linecap=round stroke-linejoin=round><path d="M15 18l-6-6 6-6"/></svg></button><span class=pill>Step 2 of 2</span></div>
  <h2 class=q>Where should we contact you<span id=hf4destq></span>?</h2>
  <div class="v-flabel" style="margin-top:2px">Full name</div>
  <input type=text id=hf4name class=hf4-input placeholder="Your name" autocomplete=name>
  <div class=errmsg id=hf4e_name style="display:none">Please enter your name</div>
  <div class="v-flabel">WhatsApp number</div>
  @include('partials.phone-country', ['id' => 'hf4phone', 'name' => 'hf4phone', 'placeholder' => '7911 123456'])
  <div class=errmsg id=hf4e_phone style="display:none">Please enter a valid phone number</div>
  <button type=button class=wabtn onclick="hf4send()"><svg width=19 height=19 viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg> <span id=hf4cta>Get urgent visa help</span></button>
  <button type=button class=cta-ghost id=hf4cbBtn onclick="hf4startCallback(this)">
    <svg viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.1 stroke-linecap=round stroke-linejoin=round><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/></svg>
    <span id=hf4cbLabel>Get a call back in 60 seconds</span>
  </button>
  <p class=reassure>Nothing is charged. A UK specialist replies within 30 minutes.</p>
</div>

{{-- Thank-you screen, verbatim markup/CSS from the real default flow's own #sent (.snt/.sntgrid/
     .sntL/.sntR/.seal/.ring/.wac/.disc/.pk/.cnt/.waopen all already global on every real page) -
     3s auto-open-WhatsApp countdown ring + manual "Open now" fallback, not our own simpler box. --}}
<div class=snt id=hf4sent><div class=sntgrid>
 <div class=sntL>
  <div class=seal><svg width=27 height=27 viewBox="0 0 24 24" fill=none stroke="#C5963A" stroke-width=2.4 stroke-linecap=round stroke-linejoin=round><path d="M20 6L9 17l-5-5"/></svg></div>
  <h3 id=hf4sntHead>You're all set.</h3>
  <p class=b>A UK-based specialist reads your answers and replies, usually within 30 minutes.</p>
  <div class=sntsum id=hf4sntSummary></div>
 </div>
 <div class=sntR>
  <div class=ring><svg width=96 height=96 viewBox="0 0 104 104"><circle class=bg cx=52 cy=52 r=45></circle><circle class=fg cx=52 cy=52 r=45></circle></svg><span class=wac><span class=disc><svg width=26 height=26 viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg></span></span></div>
  <p class=pk>Opening WhatsApp</p>
  <p class=cnt>The chat opens in <b id=hf4sntCount>3</b> seconds, prefilled with your details.</p>
  <a class=waopen id=hf4sntWa href="#" target=_blank rel=noopener><svg width=18 height=18 viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg> Open now</a>
 </div>
</div></div>
</div>{{-- /hf4wrap --}}

@once
<style>
.hf4wrap{position:relative}
.hf4seal{position:absolute;top:-34px;right:16px;width:64px;height:64px;border-radius:50%;background:#fff;border:2px solid var(--gold);display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 14px 28px -10px rgba(11,21,40,.35);transform:rotate(-8deg);transition:transform .3s ease,background .3s ease,border-color .3s ease;z-index:3;pointer-events:none}
.hf4seal::before{content:"";position:absolute;inset:5px;border-radius:50%;border:1px dashed rgba(197,150,58,.55)}
.hf4sealtop{font:700 7px var(--sans);letter-spacing:.14em;text-transform:uppercase;color:var(--gold);margin-top:8px}
.hf4sealmid{font-family:var(--serif);font-weight:400;font-size:15px;color:var(--navy);line-height:1;margin:1px 0}
.hf4sealbot{font:700 6.5px var(--sans);letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
.hf4seal.filled{background:var(--navy);border-color:var(--gold)}
.hf4seal.filled .hf4sealtop{color:#E6C885}
.hf4seal.filled .hf4sealmid{color:#fff}
.hf4seal.filled .hf4sealbot{color:rgba(255,255,255,.7)}
.hf4-input{width:100%;border:1.5px solid var(--border);border-radius:12px;padding:14px 15px;font:500 15px var(--sans);color:var(--navy);background:#fff;margin-bottom:4px;box-sizing:border-box}
.hf4-input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(197,150,58,.14)}
#hf4-step1 .tile,#hf4-step2{animation:hf4in .18s ease}
@keyframes hf4in{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
#hf4-step1 .df-close,#hf4-step2 .df-close{display:none!important}
.cta-ghost{margin-top:10px;width:100%;background:#fff;color:var(--navy);border:1.5px solid var(--border);border-radius:13px;padding:14px;font:700 14px var(--sans);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.15s}
.cta-ghost:hover{border-color:var(--gold);background:#fffdf8}
.cta-ghost svg{width:17px;height:17px;flex:none;color:var(--gold)}
.cb-timer{font:800 13px var(--sans);color:var(--gold);min-width:28px;text-align:left}
@media(prefers-reduced-motion:reduce){.hf4seal{transition:none}#hf4-step1 .tile,#hf4-step2{animation:none}}
</style>
@endonce

<script>
(function(){
  var WA={!! json_encode($bpWa) !!};
  var state={dest:null,iso:null};

  function setSeal(step){
    var seal=document.getElementById('hf4seal'), mid=document.getElementById('hf4sealmid');
    if(!seal||!mid)return;
    if(step===1){ seal.classList.remove('filled'); mid.textContent='01'; }
    else if(step===2){ seal.classList.add('filled'); mid.textContent=state.iso?state.iso.toUpperCase():'02'; }
    else { seal.classList.add('filled'); mid.textContent='OK'; }
  }

  function hf4NormalizePhone(raw){
    return (raw||'').replace(/[^0-9]/g,'').replace(/^0+/,'');
  }
  function hf4PhoneOk(d){ return d.length>=6 && d.length<=15; }
  function hf4DialCode(){
    var dc=document.querySelector('[name="hf4phone_dialcode"]');
    return dc?dc.value:'+44';
  }

  var HF4_HSC=[["Austria","at"],["Belgium","be"],["Bulgaria","bg"],["Croatia","hr"],["Czechia","cz"],["Denmark","dk"],["Estonia","ee"],["Finland","fi"],["France","fr"],["Germany","de"],["Greece","gr"],["Hungary","hu"],["Iceland","is"],["Italy","it"],["Latvia","lv"],["Liechtenstein","li"],["Lithuania","lt"],["Luxembourg","lu"],["Malta","mt"],["Netherlands","nl"],["Norway","no"],["Poland","pl"],["Portugal","pt"],["Romania","ro"],["Slovakia","sk"],["Slovenia","si"],["Spain","es"],["Sweden","se"],["Switzerland","ch"]];
  var HF4_HSLOT={fr:['open','Open'],de:['open','Open'],gr:['open','Open'],es:['lim','Filling'],it:['lim','Limited']};

  window.hf4hCsearch=function(){
    var g=document.getElementById('hf4hcgrid');if(g)g.style.display='none';
    var w=document.getElementById('hf4hcwrap');if(w)w.classList.remove('mhide');
    hf4hCrender('');
    var q=document.getElementById('hf4hcq');if(q)q.focus();
  };
  window.hf4hCclose=function(){
    var w=document.getElementById('hf4hcwrap');if(w)w.classList.add('mhide');
    var g=document.getElementById('hf4hcgrid');if(g)g.style.display='';
    var q=document.getElementById('hf4hcq');if(q)q.value='';
  };
  window.hf4hCrender=function(q){
    q=(q||'').toLowerCase();
    var ul=document.getElementById('hf4hclist');if(!ul)return;
    ul.innerHTML='';
    var m=HF4_HSC.filter(function(c){return !q||c[0].toLowerCase().indexOf(q)>-1;});
    if(!m.length){ul.innerHTML='<li class=nomatch>No match. Try another spelling.</li>';return;}
    m.forEach(function(c){
      var st=HF4_HSLOT[c[1]]||['chk','Check'];
      var li=document.createElement('li');
      li.innerHTML='<img class=flag src="https://flagcdn.com/w80/'+c[1]+'.png" width="24" height="17" alt=""><span class=cn2>'+c[0]+'</span><span class="cst2 '+st[0]+'"><span class=cdot2></span>'+st[1]+'</span>';
      li.onclick=function(){ hf4hCclose(); window.hf4pick(c[0],c[1]); };
      ul.appendChild(li);
    });
  };

  function lockToFlowDest(){
    if (window.BP_FLOW_DEST && window.BP_FLOW_DEST.dest) {
      state.dest = window.BP_FLOW_DEST.dest;
      state.iso = window.BP_FLOW_DEST.iso || '';
      document.getElementById('hf4destq').textContent=' for your '+state.dest+' visa';
      document.getElementById('hf4-step1').style.display='none';
      document.getElementById('hf4-step2').style.display='block';
      document.getElementById('hf4back').classList.add('show');
      setSeal(2);
    }
  }

  window.hf4pick=function(name,iso){
    state.dest=name; state.iso=iso;
    document.getElementById('hf4destq').textContent='';
    document.getElementById('hf4-step1').style.display='none';
    document.getElementById('hf4-step2').style.display='block';
    document.getElementById('hf4back').classList.add('show');
    setSeal(2);
  };
  window.hf4back=function(){
    document.getElementById('hf4-step2').style.display='none';
    document.getElementById('hf4-step1').style.display='block';
    document.getElementById('hf4back').classList.remove('show');
    setSeal(1);
  };

  window.hf4startCallback=function(btn){
    if(btn.dataset.running)return;

    var name=(document.getElementById('hf4name').value||'').trim();
    var phoneRaw=(document.getElementById('hf4phone').value||'').trim();
    var phoneDigits=hf4NormalizePhone(phoneRaw);
    var okName=name.length>=2, okPhone=hf4PhoneOk(phoneDigits);
    document.getElementById('hf4e_name').style.display=okName?'none':'block';
    document.getElementById('hf4e_phone').style.display=okPhone?'none':'block';
    if(!okName||!okPhone)return;

    btn.dataset.running='1';
    var fullPhone=hf4DialCode()+' '+phoneDigits;
    try{ if(window.postLead) window.postLead(name, fullPhone, state.dest||'', 'case-callback'); }catch(e){}

    var n=60,label=document.getElementById('hf4cbLabel');
    var tick=setInterval(function(){
      n--;
      label.innerHTML='Calling you back&hellip; <span class=cb-timer>'+n+'s</span>';
      if(n<=0){
        clearInterval(tick);
        label.textContent='Request sent — stay by your phone';
        btn.style.borderColor='var(--green)';
        btn.style.color='var(--green)';
      }
    },1000);
    label.innerHTML='Calling you back&hellip; <span class=cb-timer>60s</span>';
  };

  window.hf4send=function(){
    var name=(document.getElementById('hf4name').value||'').trim();
    var phoneRaw=(document.getElementById('hf4phone').value||'').trim();
    var phoneDigits=hf4NormalizePhone(phoneRaw);
    var okName=name.length>=2, okPhone=hf4PhoneOk(phoneDigits);
    document.getElementById('hf4e_name').style.display=okName?'none':'block';
    document.getElementById('hf4e_phone').style.display=okPhone?'none':'block';
    if(!okName||!okPhone)return;

    var fullPhone=hf4DialCode()+' '+phoneDigits;
    try{ if(window.postLead) window.postLead(name, fullPhone, state.dest||'', 'case-short'); }catch(e){}

    var text='Hi Beyond Passports, I would like help with my Schengen visa.'
      +'\nName: '+name
      +(state.dest?'\nDestination: '+state.dest:'')
      +'\nNumber: '+fullPhone;
    var enc=encodeURIComponent(text);
    var web=(window.bpWaUrl||String)('https://wa.me/'+WA+'?text='+enc);
    var app='whatsapp://send?phone='+WA+'&text='+enc;
    var isMobile=/Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    document.getElementById('hf4-step2').style.display='none';
    if(state.dest){ document.getElementById('hf4sntSummary').innerHTML='<div class=row><span class=k>Destination</span><span class=v>'+state.dest+'</span></div>'; }
    document.getElementById('hf4sntWa').href=web;
    document.getElementById('hf4sent').classList.add('active');
    setSeal(3);

    var went=false;
    function go(){
      if(went)return; went=true;
      if(isMobile){ try{location.href=app;}catch(e){} setTimeout(function(){location.href=web;},1500); }
      else{ window.open(web,'_blank'); }
    }
    var c=3,el=document.getElementById('hf4sntCount');
    var t=setInterval(function(){c--;if(el)el.textContent=c<0?0:c;if(c<=0){clearInterval(t);go();}},1000);
    setTimeout(go,3300);
  };

  // The page's own header CTA and the hero's primary CTA (static markup OUTSIDE this partial)
  // still call mOpenAny(), opening the separate, older shared modal (partials.lp-flow) instead
  // of this dossier form sitting right next to them. Rebind just that above-the-fold pair
  // (identified by their existing onclick, the page has 14 mOpenAny() CTAs in total and the
  // rest — FAQ/refusal sections etc. — legitimately still belong to the general modal) to
  // scroll here instead, relabelled to match. Scoped to this script only.
  function hf4RouteTopCtas(){
    var label='Start my Schengen visa application';
    function rebind(a){
      var svg=a.querySelector('svg');
      a.removeAttribute('onclick');
      a.innerHTML=(svg?svg.outerHTML+' ':'')+label;
      a.href='#hf4wrap';
      a.addEventListener('click',function(e){ e.preventDefault(); var el=document.getElementById('hf4wrap'); if(el) el.scrollIntoView({behavior:'smooth',block:'center'}); });
    }
    var header=document.querySelector('nav a[onclick*="mOpenAny"]');
    if(header) rebind(header);
    var heroCta=document.querySelector('.heroctas a[onclick*="mOpenAny"]');
    if(heroCta) rebind(heroCta);
  }

  document.addEventListener('DOMContentLoaded', function(){ lockToFlowDest(); hf4RouteTopCtas(); });
})();
</script>
