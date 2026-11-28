{{-- Hero form VARIANT 5 (premium + two-doors): builds on variant 4's visual pass (the
     wax-seal stamp + card chrome, same brand tokens, no new fonts) and adds ONE new step in
     front of it — "What do you need?" (appointment-date help vs full application) — before the
     country picker, so the visitor's own intent is captured first and the final CTA/WhatsApp
     message speak to the outcome they actually asked for, not a generic one. Flow:
     need -> country -> name+phone -> WhatsApp (country step skipped on a per-country page via
     BP_FLOW_DEST, same precedent as variant 2/4). Same real lead pipeline (postLead/bpWaUrl),
     same validation, same thank-you screen. No invented pricing/guarantee copy — door
     descriptions and reassurance lines only restate what's already live elsewhere on the page.
     Design exploration — default OFF, only active when config('ukv.hero_form.variant')==='5'.
     See memory [[hero-form-variants]] for the variant-switch history. --}}
@php
  $bpWa = config('ukv.whatsapp') ?: '447882747584';
@endphp
<div class=hf5wrap>
 <div class=hf5seal id=hf5seal>
  <span class=hf5sealtop>UK</span>
  <span class=hf5sealmid id=hf5sealmid>01</span>
  <span class=hf5sealbot>File</span>
 </div>

<div id=hf5-step-need>
  <div class=htoprow><span class=pill id=hf5pillneed>Step 1 of 3</span></div>
  <h2 class=q>What do you need?</h2>
  <button type=button class=door onclick="hf5pickNeed('date')">
    <span class=doortxt><b>I need an appointment date</b><small>Stuck on the booking site? Start here.</small></span>
    <svg class=doorarrow viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.2 stroke-linecap=round stroke-linejoin=round><path d="M9 6l6 6-6 6"/></svg>
  </button>
  <button type=button class="door door-main" onclick="hf5pickNeed('application')">
    <span class=doortxt><b>I need my application done</b><small>Form, cover letter, every document checked.</small></span>
    <svg class=doorarrow viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.2 stroke-linecap=round stroke-linejoin=round><path d="M9 6l6 6-6 6"/></svg>
  </button>
</div>

<div id=hf5-step-country style="display:none">
  <div class=htoprow><button type=button class=back id=hf5backc aria-label=Back onclick="hf5back()"><svg viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.4 stroke-linecap=round stroke-linejoin=round><path d="M15 18l-6-6 6-6"/></svg></button><span class=pill id=hf5pillcountry>Step 2 of 3</span></div>
  <h2 class=q>Where are you going?</h2>
  <div class=grid id=hf5hcgrid style="grid-template-columns:repeat(2,1fr)">
    <button type=button class=tile onclick="hf5pick('Spain','es')"><img class=hflag src="https://flagcdn.com/w80/es.png" width="26" height="19" alt=""><span class=cn>Spain</span></button>
    <button type=button class=tile onclick="hf5pick('France','fr')"><img class=hflag src="https://flagcdn.com/w80/fr.png" width="26" height="19" alt=""><span class=cn>France</span></button>
    <button type=button class=tile onclick="hf5pick('Italy','it')"><img class=hflag src="https://flagcdn.com/w80/it.png" width="26" height="19" alt=""><span class=cn>Italy</span></button>
    <button type=button class=tile onclick="hf5pick('Germany','de')"><img class=hflag src="https://flagcdn.com/w80/de.png" width="26" height="19" alt=""><span class=cn>Germany</span></button>
    <button type=button class=tile onclick="hf5pick('Greece','gr')"><img class=hflag src="https://flagcdn.com/w80/gr.png" width="26" height="19" alt=""><span class=cn>Greece</span></button>
    <button type=button class=tile onclick="hf5hCsearch()"><img class=hflag src="https://flagcdn.com/w80/eu.png" width="26" height="19" alt=""><span class=cn>Other Schengen</span></button>
  </div>
  <div id=hf5hcwrap class=mhide style="margin-top:10px">
    <div class=msearch><span class=euchip><img class=flag src="https://flagcdn.com/w80/eu.png" width="24" height="17" alt=""><span>Schengen</span></span><input id=hf5hcq placeholder="Search countries" oninput="hf5hCrender(this.value)" autocomplete=off><button type=button class=bk onclick="hf5hCclose()">Cancel</button></div>
    <ul class=mres id=hf5hclist></ul>
  </div>
</div>

<div id=hf5-step-contact style="display:none">
  <div class=htoprow><button type=button class=back id=hf5back aria-label=Back onclick="hf5back()"><svg viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.4 stroke-linecap=round stroke-linejoin=round><path d="M15 18l-6-6 6-6"/></svg></button><span class=pill id=hf5pillcontact>Step 3 of 3</span></div>
  <h2 class=q>Where should we contact you<span id=hf5destq></span>?</h2>
  <div class="v-flabel" style="margin-top:2px">Full name</div>
  <input type=text id=hf5name class=hf5-input placeholder="Your name" autocomplete=name>
  <div class=errmsg id=hf5e_name style="display:none">Please enter your name</div>
  <div class="v-flabel">WhatsApp number</div>
  @include('partials.phone-country', ['id' => 'hf5phone', 'name' => 'hf5phone', 'placeholder' => '7911 123456'])
  <div class=errmsg id=hf5e_phone style="display:none">Please enter a valid phone number</div>
  <button type=button class=wabtn onclick="hf5send()"><svg width=19 height=19 viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg> <span id=hf5cta>Get urgent visa help</span></button>
  <button type=button class=cta-ghost id=hf5cbBtn onclick="hf5startCallback(this)">
    <svg viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2.1 stroke-linecap=round stroke-linejoin=round><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/></svg>
    <span id=hf5cbLabel>Get a call back in 60 seconds</span>
  </button>
  <p class=reassure>Nothing is charged. A UK specialist replies within 30 minutes.</p>
</div>

{{-- Thank-you screen, verbatim markup/CSS from the real default flow's own #sent. --}}
<div class=snt id=hf5sent><div class=sntgrid>
 <div class=sntL>
  <div class=seal><svg width=27 height=27 viewBox="0 0 24 24" fill=none stroke="#C5963A" stroke-width=2.4 stroke-linecap=round stroke-linejoin=round><path d="M20 6L9 17l-5-5"/></svg></div>
  <h3 id=hf5sntHead>You're all set.</h3>
  <p class=b>A UK-based specialist reads your answers and replies, usually within 30 minutes.</p>
  <div class=sntsum id=hf5sntSummary></div>
 </div>
 <div class=sntR>
  <div class=ring><svg width=96 height=96 viewBox="0 0 104 104"><circle class=bg cx=52 cy=52 r=45></circle><circle class=fg cx=52 cy=52 r=45></circle></svg><span class=wac><span class=disc><svg width=26 height=26 viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg></span></span></div>
  <p class=pk>Opening WhatsApp</p>
  <p class=cnt>The chat opens in <b id=hf5sntCount>3</b> seconds, prefilled with your details.</p>
  <a class=waopen id=hf5sntWa href="#" target=_blank rel=noopener><svg width=18 height=18 viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg> Open now</a>
 </div>
</div></div>
</div>{{-- /hf5wrap --}}

@once
<style>
.hf5wrap{position:relative}
.hf5seal{position:absolute;top:-34px;right:16px;width:64px;height:64px;border-radius:50%;background:#fff;border:2px solid var(--gold);display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 14px 28px -10px rgba(11,21,40,.35);transform:rotate(-8deg);transition:transform .3s ease,background .3s ease,border-color .3s ease;z-index:3;pointer-events:none}
.hf5seal::before{content:"";position:absolute;inset:5px;border-radius:50%;border:1px dashed rgba(197,150,58,.55)}
.hf5sealtop{font:700 7px var(--sans);letter-spacing:.14em;text-transform:uppercase;color:var(--gold);margin-top:8px}
.hf5sealmid{font-family:var(--serif);font-weight:400;font-size:15px;color:var(--navy);line-height:1;margin:1px 0}
.hf5sealbot{font:700 6.5px var(--sans);letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
.hf5seal.filled{background:var(--navy);border-color:var(--gold)}
.hf5seal.filled .hf5sealtop{color:#E6C885}
.hf5seal.filled .hf5sealmid{color:#fff}
.hf5seal.filled .hf5sealbot{color:rgba(255,255,255,.7)}
.hf5-input{width:100%;border:1.5px solid var(--border);border-radius:12px;padding:14px 15px;font:500 15px var(--sans);color:var(--navy);background:#fff;margin-bottom:4px;box-sizing:border-box}
.hf5-input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(197,150,58,.14)}
#hf5-step-need .door,#hf5-step-country .tile,#hf5-step-contact{animation:hf5in .18s ease}
@keyframes hf5in{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
#hf5-step-need .df-close,#hf5-step-country .df-close,#hf5-step-contact .df-close{display:none!important}
.cta-ghost{margin-top:10px;width:100%;background:#fff;color:var(--navy);border:1.5px solid var(--border);border-radius:13px;padding:14px;font:700 14px var(--sans);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.15s}
.cta-ghost:hover{border-color:var(--gold);background:#fffdf8}
.cta-ghost svg{width:17px;height:17px;flex:none;color:var(--gold)}
.cb-timer{font:800 13px var(--sans);color:var(--gold);min-width:28px;text-align:left}
.door{display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;min-height:68px;padding:15px 16px;border-radius:14px;border:1.5px solid var(--border);background:#fff;color:var(--navy);cursor:pointer;text-align:left;font-family:var(--sans);transition:border-color .16s,background .16s,transform .16s,box-shadow .16s;margin-bottom:11px}
.door:hover{border-color:var(--gold);background:#fffdf8;transform:translateY(-2px);box-shadow:0 16px 28px -16px rgba(11,21,40,.3)}
.door:last-of-type{margin-bottom:0}
.door .doortxt{display:flex;flex-direction:column;gap:3px}
.door .doortxt b{font:700 15px var(--sans);color:var(--navy)}
.door .doortxt small{font:500 12.5px var(--sans);color:var(--muted)}
.door .doorarrow{width:18px;height:18px;flex:none;color:var(--muted);transition:transform .16s,color .16s}
.door:hover .doorarrow{transform:translateX(3px);color:var(--navy)}
.door-main{background:var(--gold);border-color:var(--gold)}
.door-main .doortxt b{color:var(--gold-ink,#3d2b08)}
.door-main .doortxt small{color:rgba(61,43,8,.72)}
.door-main .doorarrow{color:var(--gold-ink,#3d2b08)}
.door-main:hover{background:#d9a441;border-color:#d9a441}
@media(prefers-reduced-motion:reduce){.hf5seal{transition:none}#hf5-step-need .door,#hf5-step-country .tile,#hf5-step-contact{animation:none}.door,.door .doorarrow{transition:none}}
</style>
@endonce

<script>
(function(){
  var WA={!! json_encode($bpWa) !!};
  var state={need:null,dest:null,iso:null};
  var SEQ=['need','country','contact'];
  var CUR=0;
  var STEP_IDS={need:'hf5-step-need',country:'hf5-step-country',contact:'hf5-step-contact'};
  var PILL_IDS={need:'hf5pillneed',country:'hf5pillcountry',contact:'hf5pillcontact'};

  function setSeal(mode){
    var seal=document.getElementById('hf5seal'), mid=document.getElementById('hf5sealmid');
    if(!seal||!mid)return;
    if(mode==='done'){ seal.classList.add('filled'); mid.textContent='OK'; }
    else if(state.iso){ seal.classList.add('filled'); mid.textContent=state.iso.toUpperCase(); }
    else { seal.classList.remove('filled'); mid.textContent='01'; }
  }

  function show(i){
    CUR=i;
    var key=SEQ[i];
    Object.keys(STEP_IDS).forEach(function(k){
      var el=document.getElementById(STEP_IDS[k]);
      if(el) el.style.display=(k===key)?'block':'none';
    });
    var pill=document.getElementById(PILL_IDS[key]);
    if(pill) pill.textContent='Step '+(i+1)+' of '+SEQ.length;
    var backEl=key==='country'?document.getElementById('hf5backc'):(key==='contact'?document.getElementById('hf5back'):null);
    if(backEl) backEl.classList.toggle('show',i>0);
    setSeal();
  }

  window.hf5pickNeed=function(need){
    state.need=need;
    if(window.BP_FLOW_DEST && window.BP_FLOW_DEST.dest){
      state.dest=window.BP_FLOW_DEST.dest; state.iso=window.BP_FLOW_DEST.iso||'';
      SEQ=['need','contact'];
      document.getElementById('hf5destq').textContent=' for your '+state.dest+' visa';
    } else {
      SEQ=['need','country','contact'];
    }
    updateCtaLabel();
    show(1);
  };

  window.hf5pick=function(name,iso){
    state.dest=name; state.iso=iso;
    document.getElementById('hf5destq').textContent='';
    updateCtaLabel();
    show(SEQ.indexOf('contact'));
  };

  window.hf5back=function(){
    if(CUR>0) show(CUR-1);
  };

  function hf5NormalizePhone(raw){
    return (raw||'').replace(/[^0-9]/g,'').replace(/^0+/,'');
  }
  function hf5PhoneOk(d){ return d.length>=6 && d.length<=15; }
  function hf5DialCode(){
    var dc=document.querySelector('[name="hf5phone_dialcode"]');
    return dc?dc.value:'+44';
  }

  var HF5_HSC=[["Austria","at"],["Belgium","be"],["Bulgaria","bg"],["Croatia","hr"],["Czechia","cz"],["Denmark","dk"],["Estonia","ee"],["Finland","fi"],["France","fr"],["Germany","de"],["Greece","gr"],["Hungary","hu"],["Iceland","is"],["Italy","it"],["Latvia","lv"],["Liechtenstein","li"],["Lithuania","lt"],["Luxembourg","lu"],["Malta","mt"],["Netherlands","nl"],["Norway","no"],["Poland","pl"],["Portugal","pt"],["Romania","ro"],["Slovakia","sk"],["Slovenia","si"],["Spain","es"],["Sweden","se"],["Switzerland","ch"]];
  var HF5_HSLOT={fr:['open','Open'],de:['open','Open'],gr:['open','Open'],es:['lim','Filling'],it:['lim','Limited']};

  window.hf5hCsearch=function(){
    var g=document.getElementById('hf5hcgrid');if(g)g.style.display='none';
    var w=document.getElementById('hf5hcwrap');if(w)w.classList.remove('mhide');
    hf5hCrender('');
    var q=document.getElementById('hf5hcq');if(q)q.focus();
  };
  window.hf5hCclose=function(){
    var w=document.getElementById('hf5hcwrap');if(w)w.classList.add('mhide');
    var g=document.getElementById('hf5hcgrid');if(g)g.style.display='';
    var q=document.getElementById('hf5hcq');if(q)q.value='';
  };
  window.hf5hCrender=function(q){
    q=(q||'').toLowerCase();
    var ul=document.getElementById('hf5hclist');if(!ul)return;
    ul.innerHTML='';
    var m=HF5_HSC.filter(function(c){return !q||c[0].toLowerCase().indexOf(q)>-1;});
    if(!m.length){ul.innerHTML='<li class=nomatch>No match. Try another spelling.</li>';return;}
    m.forEach(function(c){
      var st=HF5_HSLOT[c[1]]||['chk','Check'];
      var li=document.createElement('li');
      li.innerHTML='<img class=flag src="https://flagcdn.com/w80/'+c[1]+'.png" width="24" height="17" alt=""><span class=cn2>'+c[0]+'</span><span class="cst2 '+st[0]+'"><span class=cdot2></span>'+st[1]+'</span>';
      li.onclick=function(){ hf5hCclose(); window.hf5pick(c[0],c[1]); };
      ul.appendChild(li);
    });
  };

  window.hf5startCallback=function(btn){
    if(btn.dataset.running)return;

    var name=(document.getElementById('hf5name').value||'').trim();
    var phoneRaw=(document.getElementById('hf5phone').value||'').trim();
    var phoneDigits=hf5NormalizePhone(phoneRaw);
    var okName=name.length>=2, okPhone=hf5PhoneOk(phoneDigits);
    document.getElementById('hf5e_name').style.display=okName?'none':'block';
    document.getElementById('hf5e_phone').style.display=okPhone?'none':'block';
    if(!okName||!okPhone)return;

    btn.dataset.running='1';
    var fullPhone=hf5DialCode()+' '+phoneDigits;
    try{ if(window.postLead) window.postLead(name, fullPhone, state.dest||'', 'case-callback'); }catch(e){}

    var n=60,label=document.getElementById('hf5cbLabel');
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

  window.hf5send=function(){
    var name=(document.getElementById('hf5name').value||'').trim();
    var phoneRaw=(document.getElementById('hf5phone').value||'').trim();
    var phoneDigits=hf5NormalizePhone(phoneRaw);
    var okName=name.length>=2, okPhone=hf5PhoneOk(phoneDigits);
    document.getElementById('hf5e_name').style.display=okName?'none':'block';
    document.getElementById('hf5e_phone').style.display=okPhone?'none':'block';
    if(!okName||!okPhone)return;

    var fullPhone=hf5DialCode()+' '+phoneDigits;
    var intentTag=state.need==='date'?'case-date':(state.need==='application'?'case-application':'case-short');
    try{ if(window.postLead) window.postLead(name, fullPhone, state.dest||'', intentTag); }catch(e){}

    var intro=state.need==='date'
      ? 'Hi Beyond Passports, I need help finding a Schengen appointment date.'
      : (state.need==='application'
        ? 'Hi Beyond Passports, I would like my Schengen visa application done for me.'
        : 'Hi Beyond Passports, I would like help with my Schengen visa.');
    var text=intro
      +'\nName: '+name
      +(state.dest?'\nDestination: '+state.dest:'')
      +'\nNumber: '+fullPhone;
    var enc=encodeURIComponent(text);
    var web=(window.bpWaUrl||String)('https://wa.me/'+WA+'?text='+enc);
    var app='whatsapp://send?phone='+WA+'&text='+enc;
    var isMobile=/Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    document.getElementById('hf5-step-contact').style.display='none';
    if(state.dest){ document.getElementById('hf5sntSummary').innerHTML='<div class=row><span class=k>Destination</span><span class=v>'+state.dest+'</span></div>'; }
    document.getElementById('hf5sntWa').href=web;
    document.getElementById('hf5sent').classList.add('active');
    setSeal('done');

    var went=false;
    function go(){
      if(went)return; went=true;
      if(isMobile){ try{location.href=app;}catch(e){} setTimeout(function(){location.href=web;},1500); }
      else{ window.open(web,'_blank'); }
    }
    var c=3,el=document.getElementById('hf5sntCount');
    var t=setInterval(function(){c--;if(el)el.textContent=c<0?0:c;if(c<=0){clearInterval(t);go();}},1000);
    setTimeout(go,3300);
  };

  // Updates the final CTA label to name the outcome the visitor asked for (same personalisation
  // idea as the Tourloom reference, applied honestly to BP's own copy/offer) - called from
  // hf5pickNeed (intent chosen) and hf5pick (destination chosen/changed).
  function updateCtaLabel(){
    var cta=document.getElementById('hf5cta');
    if(!cta)return;
    if(state.need==='date'){
      cta.textContent=state.dest?('Find my '+state.dest+' appointment date'):'Find me an appointment date';
    } else if(state.need==='application'){
      cta.textContent=state.dest?('Start my '+state.dest+' visa application'):'Start my Schengen visa application';
    } else {
      cta.textContent='Get urgent visa help';
    }
  }

  // No DOMContentLoaded auto-lock here (unlike variant 2/4): even when BP_FLOW_DEST already
  // knows the destination, the doors step still shows first — intent is an orthogonal question
  // to destination, not something a country page should skip. hf5pickNeed reads BP_FLOW_DEST
  // itself once a door is chosen and jumps straight to contact, skipping only the country step.

  // The page's own header CTA and the hero's primary CTA (both static markup OUTSIDE this
  // partial, between them not swapped by the HERO_FORM_V1 markers) still call mOpenAny(),
  // which opens the separate, older shared modal (partials.lp-flow) - a visitor clicking either
  // would completely bypass the dossier form sitting right next to them. Rebind just those two
  // (identified by their existing onclick, not by guessing class names that might change) to
  // scroll to this form instead, and relabel them to match its own CTA language. Scoped to this
  // script only, so it has no effect on any other hero-form variant.
  function hf5RouteTopCtas(){
    var label='Start my Schengen visa application';
    function rebind(a){
      var svg=a.querySelector('svg');
      a.removeAttribute('onclick');
      a.innerHTML=(svg?svg.outerHTML+' ':'')+label;
      a.href='#hf5wrap';
      a.addEventListener('click',function(e){ e.preventDefault(); var el=document.getElementById('hf5wrap'); if(el) el.scrollIntoView({behavior:'smooth',block:'center'}); });
    }
    // Only the above-the-fold pair (header nav CTA + hero's own primary CTA) are rebound — the
    // page has 14 mOpenAny() CTAs in total, the rest (FAQ/refusal sections etc.) legitimately
    // still belong to the general modal and are left untouched.
    var header=document.querySelector('nav a[onclick*="mOpenAny"]');
    if(header) rebind(header);
    var heroCta=document.querySelector('.heroctas a[onclick*="mOpenAny"]');
    if(heroCta) rebind(heroCta);
  }
  document.addEventListener('DOMContentLoaded', hf5RouteTopCtas);
})();
</script>
