/* Odonto em Dia | Refinar com IA no editor: pede a sugestão, mostra lado a lado e só aplica com o clique do usuário. */
(function(){
  'use strict';
  var form=document.getElementById('odx-form');
  if(!form)return;
  var buttons=[].slice.call(form.querySelectorAll('[data-od-ai]'));
  if(!buttons.length)return;
  var csrf=(form.querySelector('input[name="csrf"]')||{}).value||'';
  var docId=(form.querySelector('input[name="id"]')||{}).value||'';

  function el(tag,cls,text){var e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e;}
  function mark(p,text){
    p.textContent='';
    var re=/\[CONFIRMAR:[^\]]*\]/g,last=0,m;
    while((m=re.exec(text))){p.appendChild(document.createTextNode(text.slice(last,m.index)));var k=el('mark','od-gl-confirm',m[0]);p.appendChild(k);last=m.index+m[0].length;}
    p.appendChild(document.createTextNode(text.slice(last)));
  }

  buttons.forEach(function(btn){
    var key=btn.dataset.odAi;
    var field=form.querySelector('[data-odx-field="'+key+'"]');
    if(!field)return;
    var panel=el('div','od-ai-panel');panel.hidden=true;
    var modes=el('div','od-ai-modes');
    [['claro','Mais claro'],['completo','Mais completo'],['rotina','Adaptar à minha rotina']].forEach(function(m,i){
      var b=el('button','od-ai-mode'+(i===0?' is-on':''),m[1]);b.type='button';b.dataset.mode=m[0];
      b.addEventListener('click',function(){[].forEach.call(modes.children,function(x){x.classList.remove('is-on');});b.classList.add('is-on');});
      modes.appendChild(b);
    });
    var go=el('button','od-ai-go','Gerar sugestão');go.type='button';
    var out=el('div','od-ai-out');out.hidden=true;
    var outHead=el('div','od-ai-out-head');outHead.appendChild(el('span',null,'SUGESTÃO DA IA · CONFIRA ANTES DE USAR'));
    var outText=el('p','od-ai-text');
    var actions=el('div','od-ai-actions');
    var apply=el('button','od-ai-apply','Aplicar no campo');apply.type='button';
    var discard=el('button','od-ai-discard','Descartar');discard.type='button';
    actions.appendChild(apply);actions.appendChild(discard);
    out.appendChild(outHead);out.appendChild(outText);out.appendChild(actions);
    var status=el('p','od-ai-status');status.setAttribute('role','status');status.setAttribute('aria-live','polite');
    panel.appendChild(modes);panel.appendChild(go);panel.appendChild(status);panel.appendChild(out);
    btn.insertAdjacentElement('afterend',panel);
    var suggestion='';

    btn.addEventListener('click',function(){panel.hidden=!panel.hidden;btn.classList.toggle('is-open',!panel.hidden);});
    go.addEventListener('click',function(){
      var mode=(modes.querySelector('.is-on')||{}).dataset;mode=mode?mode.mode:'claro';
      var fd=new FormData();fd.append('csrf',csrf);fd.append('act','ai_refine');fd.append('id',docId);fd.append('field',key);fd.append('mode',mode);fd.append('text',field.value||'');
      go.disabled=true;go.classList.add('is-loading');go.textContent='Escrevendo…';status.textContent='';out.hidden=true;
      fetch('?page=editar&id='+encodeURIComponent(docId),{method:'POST',body:fd,credentials:'same-origin',headers:{'Accept':'application/json'}})
        .then(function(r){return r.json().catch(function(){return {ok:false,error:'Resposta inesperada. Seu texto não foi alterado.'};});})
        .then(function(j){
          if(!j||!j.ok){status.textContent=(j&&j.error)||'Não foi possível gerar agora. Seu texto não foi alterado.';return;}
          suggestion=j.text;mark(outText,suggestion);out.hidden=false;
          status.textContent=typeof j.remaining==='number'?('Restam '+j.remaining+' refinamentos hoje.'):'';
        })
        .catch(function(){status.textContent='Sem conexão. Seu texto não foi alterado.';})
        .then(function(){go.disabled=false;go.classList.remove('is-loading');go.textContent='Gerar outra sugestão';});
    });
    apply.addEventListener('click',function(){
      if(!suggestion)return;
      field.value=suggestion;
      field.dispatchEvent(new Event('input',{bubbles:true}));
      var flag=form.querySelector('input[name="ai_refined['+key+']"]');
      if(!flag){flag=el('input');flag.type='hidden';flag.name='ai_refined['+key+']';form.appendChild(flag);}
      flag.value='1';
      var confirm=form.querySelector('[data-odx-confirm="'+key+'"]');
      if(confirm&&confirm.checked){confirm.checked=false;confirm.dispatchEvent(new Event('change',{bubbles:true}));}
      out.hidden=true;status.textContent='Texto aplicado. Confira o campo e salve uma nova versão.';
      field.focus();
    });
    discard.addEventListener('click',function(){out.hidden=true;suggestion='';status.textContent='Sugestão descartada.';});
  });
})();
