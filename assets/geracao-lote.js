/* Odonto em Dia | Geração em lote: contador de consultórios e animação do resultado. */
(function(){
  'use strict';
  document.querySelectorAll('[data-gl-step]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var input=btn.parentElement.querySelector('input');
      var v=(parseInt(input.value,10)||1)+parseInt(btn.dataset.glStep,10);
      input.value=String(Math.max(1,Math.min(200,v)));
    });
  });

  var root=document.querySelector('[data-gl-animate]');
  if(!root)return;
  var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var cards=[].slice.call(root.querySelectorAll('[data-gl-card]'));
  var counters=[].slice.call(root.querySelectorAll('[data-gl-count]'));
  var bar=root.querySelector('[data-gl-bar]');
  var barWrap=bar&&bar.parentElement;
  var title=root.querySelector('[data-gl-title]');
  var sub=root.querySelector('[data-gl-sub]');
  var next=root.querySelector('[data-gl-next]');
  var skip=root.querySelector('[data-gl-skip]');
  if(reduce||!cards.length){if(skip)skip.hidden=true;return;}

  var finalHtml=cards.map(function(c){return c.querySelector('[data-gl-text]').innerHTML;});
  var finalState=cards.map(function(c){return c.querySelector('[data-gl-state]').textContent;});
  var perCard=cards.map(function(c){var f=c.querySelector('.od-gl-card-foot');var n=parseInt(f.textContent,10)||0;var w=f.querySelector('.od-gl-pill-warn');return [n,w?parseInt(w.textContent,10)||0:0];});
  var totals=counters.map(function(el){return parseInt(el.dataset.glCount,10)||0;});
  var done=0,fields=0,confirm=0,stopped=false,timer=null;
  var float=document.createElement('div');float.className='od-gl-float';float.setAttribute('aria-hidden','true');document.body.appendChild(float);

  function setCounters(){
    if(counters[0])counters[0].textContent=String(done);
    if(counters[1])counters[1].textContent=String(fields);
    if(counters[2])counters[2].textContent=String(confirm);
    var pct=Math.round(done/cards.length*100);
    if(bar)bar.style.width=pct+'%';
    if(barWrap)barWrap.setAttribute('aria-valuenow',String(done));
    float.innerHTML='<i style="width:'+pct+'%"></i><b>'+done+' de '+cards.length+' documentos</b><span>'+fields+' campos · '+confirm+' a confirmar</span>';
  }
  function reset(){
    cards.forEach(function(c){c.classList.remove('is-done','is-writing','just-done');c.classList.add('is-queued');c.querySelector('[data-gl-state]').textContent='Na fila';c.querySelector('[data-gl-text]').textContent='';});
    done=0;fields=0;confirm=0;setCounters();
    if(title)title.textContent='Escrevendo seus documentos…';
    if(sub)sub.textContent='Usando as respostas e o cadastro da clínica.';
    if(next)next.hidden=true;
  }
  function finish(){
    stopped=true;clearTimeout(timer);
    cards.forEach(function(c,i){c.classList.remove('is-queued','is-writing');c.classList.add('is-done');c.querySelector('[data-gl-text]').innerHTML=finalHtml[i];c.querySelector('[data-gl-state]').textContent=finalState[i];});
    done=cards.length;fields=totals[1]||0;confirm=totals[2]||0;setCounters();
    if(title)title.textContent=title.dataset.done||title.textContent;
    if(sub)sub.textContent='Os campos foram escritos com base nas suas respostas. Confira cada documento e leve ao RT.';
    if(next){next.hidden=false;}
    if(skip)skip.hidden=true;
    float.classList.add('is-done');setTimeout(function(){float.remove();},600);
  }
  function typeCard(i){
    if(stopped)return;
    if(i>=cards.length){finish();if(next)next.scrollIntoView({behavior:'smooth',block:'nearest'});return;}
    var c=cards[i],p=c.querySelector('[data-gl-text]');
    var text=c.dataset.glSample||'';
    c.classList.remove('is-queued');c.classList.add('is-writing');
    c.querySelector('[data-gl-state]').textContent='Escrevendo…';
    var r=c.getBoundingClientRect();
    if(r.top<0||r.bottom>window.innerHeight)c.scrollIntoView({behavior:'smooth',block:'center'});
    var max=Math.min(text.length,150),pos=0,step=Math.max(3,Math.ceil(max/22));
    (function tick(){
      if(stopped)return;
      pos+=step;p.textContent=text.slice(0,Math.min(pos,max));
      if(pos<max){timer=setTimeout(tick,22);return;}
      p.innerHTML=finalHtml[i];
      c.classList.remove('is-writing');c.classList.add('is-done','just-done');
      c.querySelector('[data-gl-state]').textContent=finalState[i];
      done++;fields+=perCard[i][0];confirm+=perCard[i][1];setCounters();
      timer=setTimeout(function(){typeCard(i+1);},90);
    })();
  }
  if(skip)skip.addEventListener('click',finish);
  reset();
  timer=setTimeout(function(){typeCard(0);},700);
})();
