(()=>{'use strict';
const C=window.odDiag;if(!C)return;
const $=s=>document.querySelector(s);
const answers={};let idx=0;let steps=[];
const ARC=326.7;
const track=(name,data,opts)=>{try{if(window.fbq)opts?fbq('track',name,data||{},opts):fbq('trackCustom',name,data||{})}catch(e){}};
function show(name){document.querySelectorAll('.dg-screen').forEach(s=>s.classList.toggle('is-active',s.dataset.screen===name));window.scrollTo({top:0,behavior:'smooth'})}
function applies(q){if(!q.when)return true;return Object.entries(q.when).every(([k,v])=>answers[k]===v)}
function buildSteps(){
  steps=[...C.profile.map(p=>({...p,kind:'profile'})),...C.questions.filter(applies).map(q=>({...q,kind:'q'}))];
}
function render(){
  buildSteps();const s=steps[idx];const total=steps.length;
  $('[data-bar]').style.width=Math.round(idx*100/total)+'%';
  $('[data-count]').textContent=(idx+1)+' de '+total;
  $('[data-kicker]').textContent=s.kind==='profile'?'Sobre a sua clínica':'Documentos e rotinas';
  $('[data-question]').textContent=(s.q2&&answers.p_consult==='2')?s.q2:s.q;
  const box=$('[data-options]');box.innerHTML='';
  const opts=s.kind==='profile'?s.opts:C.answers;
  for(const [val,label] of Object.entries(opts)){
    const b=document.createElement('button');b.type='button';b.className='dg-opt';b.setAttribute('role','radio');
    b.setAttribute('aria-checked',answers[s.id]===val?'true':'false');b.textContent=label;
    b.addEventListener('click',()=>choose(s.id,val,b));box.appendChild(b);
  }
  $('[data-back]').hidden=idx===0;
}
let busy=false;
function choose(id,val,btn){
  if(busy)return;busy=true;answers[id]=val;
  document.querySelectorAll('.dg-opt').forEach(o=>o.setAttribute('aria-checked',o===btn?'true':'false'));
  setTimeout(()=>{busy=false;buildSteps();
    // Remove respostas de perguntas que deixaram de se aplicar após mudar o perfil.
    for(const q of C.questions)if(!applies(q))delete answers[q.id];
    if(idx<steps.length-1){idx++;render()}else finish();
  },220);
}
function score(){
  let max=0,got=0,pend=0;
  for(const q of C.questions){if(!applies(q))continue;const a=answers[q.id];max+=q.w*2;got+=q.w*(a==='sim'?2:a==='parcial'?1:0);if(a!=='sim')pend++}
  return {score:max?Math.round(got*100/max):0,pend};
}
function band(s){return s>=80?'bom':s>=50?'atencao':'alto'}
function paint(arcSel,numSel,bandSel,value){
  const b=band(value);const el=$(bandSel);el.textContent=C.labels[b][0];el.className='dg-band '+b;
  const arc=$(arcSel);const num=$(numSel);
  requestAnimationFrame(()=>{arc.style.strokeDashoffset=String(ARC*(1-value/100))});
  const t0=performance.now();const tick=t=>{const p=Math.min(1,(t-t0)/1000);num.textContent=String(Math.round(value*p));if(p<1)requestAnimationFrame(tick)};requestAnimationFrame(tick);
}
function finish(){
  const r=score();show('gate');
  paint('[data-arc]','[data-score]','[data-band]',r.score);
  $('[data-pendsum]').textContent=r.pend===0?'Você respondeu Sim em todos os itens avaliados.':'Encontramos '+r.pend+(r.pend===1?' pendência':' pendências')+' na sua clínica. Veja quais são e o artigo da RDC de cada uma.';
  track('DiagnosticoConcluido',{score:r.score});
}
$('[data-start]').addEventListener('click',()=>{idx=0;render();show('quiz');track('DiagnosticoIniciado')});
$('[data-back]').addEventListener('click',()=>{if(idx>0){idx--;render()}});

const form=$('[data-form]');const err=$('[data-error]');
const digits=v=>v.replace(/\D/g,'');
form.phone.addEventListener('input',()=>{let d=digits(form.phone.value);if(d.length>11&&d.startsWith('55'))d=d.slice(2);d=d.slice(0,11);
  form.phone.value=d.length>6?'('+d.slice(0,2)+') '+d.slice(2,d.length-4)+'-'+d.slice(-4):d.length>2?'('+d.slice(0,2)+') '+d.slice(2):d});
function fail(msg,field){err.textContent=msg;form.querySelectorAll('input').forEach(i=>i.removeAttribute('aria-invalid'));if(field&&form[field]){form[field].setAttribute('aria-invalid','true');form[field].focus()}}
form.addEventListener('submit',async e=>{
  e.preventDefault();err.textContent='';
  const name=form.name.value.trim(),email=form.email.value.trim();let p=digits(form.phone.value);if(p.length>=12&&p.startsWith('55'))p=p.slice(2);
  if(name.length<2)return fail('Informe seu nome.','name');
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email))return fail('Confira o e-mail. É nele que você recebe o resultado.','email');
  if(!/^[1-9][0-9][2-9][0-9]{7,8}$/.test(p))return fail('Informe o WhatsApp com DDD.','phone');
  const btn=$('[data-submit]');btn.disabled=true;btn.textContent='Gerando seu resultado...';
  const rnd=new Uint8Array(16);crypto.getRandomValues(rnd);const eventId='od_lead_'+[...rnd].map(b=>b.toString(16).padStart(2,'0')).join('');
  const body=new URLSearchParams({act:'diag_lead',csrf:C.csrf,answers:JSON.stringify(answers),name,email,phone:p,website:form.website.value,event_id:eventId});
  try{
    const res=await fetch('/rdc/',{method:'POST',body,credentials:'same-origin',headers:{'Accept':'application/json'}});
    let data={};try{data=await res.json()}catch(x){}
    if(!res.ok||!data.ok){btn.disabled=false;btn.textContent='Ver meu resultado completo';return fail(data.error||(res.status===403?'Sua sessão expirou. Recarregue a página e responda de novo.':'Não foi possível gerar o resultado. Tente de novo.'),data.field)}
    if(data.lead_event)track('Lead',{content_name:'diagnostico-rdc',content_category:'lead_magnet'},{eventID:data.lead_event});
    if(data.result)result(data.result,data.mail,email);
  }catch(x){btn.disabled=false;btn.textContent='Ver meu resultado completo';fail('Falha de conexão. Confira sua internet e tente de novo.')}
});
function result(r,mail,email){
  show('result');paint('[data-arc2]','[data-score2]','[data-band2]',r.score);
  $('[data-title2]').textContent='Sua nota: '+r.score+' de 100';$('[data-desc2]').textContent=r.desc;
  $('[data-mailnote]').textContent=mail?'Enviamos uma cópia para '+email+'. Se não encontrar, veja a caixa de spam ou promoções.':'';
  const list=$('[data-list]');list.innerHTML='';
  $('[data-listtitle]').textContent=r.pending.length?'Suas pendências, da mais importante para a menos':'Nenhuma pendência nas respostas';
  if(!r.pending.length){const li=document.createElement('li');li.className='dg-allgood';li.textContent='Você respondeu Sim em todos os itens avaliados. Mantenha os registros atualizados e revise a documentação com o RT periodicamente.';list.appendChild(li)}
  for(const p of r.pending){
    const li=document.createElement('li');li.className='dg-item '+(p.answer==='Em parte'?'parcial':p.answer==='Não sei'?'naosei':'nao');
    const head=document.createElement('div');head.className='dg-item-head';
    const h=document.createElement('h4');h.textContent=p.title;const tag=document.createElement('span');tag.className='dg-tag';tag.textContent='Sua resposta: '+p.answer;
    head.append(h,tag);const ref=document.createElement('span');ref.className='dg-ref';ref.textContent='RDC 1.002/2025, '+p.ref;
    const t=document.createElement('p');t.textContent=p.text;li.append(head,ref,t);
    if(p.kit){const k=document.createElement('span');k.className='dg-kit';k.textContent='No kit Odonto em Dia: '+p.kit;li.appendChild(k)}
    list.appendChild(li);
  }
  if(r.checkout)$('[data-checkout]').href=r.checkout;
}
})();
