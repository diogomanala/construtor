(()=>{'use strict';const c=window.odMetaConfig;if(!c||!c.ticket)return;
let fired=false,serverQueued=false;
const request=async action=>{const body=new URLSearchParams({ticket:c.ticket,action});const r=await fetch('/rdc/?page=meta-measurement',{method:'POST',body,credentials:'same-origin',keepalive:true});if(!r.ok)throw Error('measurement');return r.json()};
const queue=async()=>{if(serverQueued)return;try{const r=await request('events');serverQueued=r.ok===true}catch(e){setTimeout(()=>{if(!serverQueued)request('events').then(r=>serverQueued=r.ok===true).catch(()=>{})},1500)}};
function track(){if(fired)return;fired=true;
if(!window.fbq){const n=window.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!window._fbq)window._fbq=n;n.push=n;n.loaded=true;n.version='2.0';n.queue=[];const s=document.createElement('script');s.async=true;s.src='https://connect.facebook.net/en_US/fbevents.js';document.head.appendChild(s)}
fbq('init',c.pixel);
for(const [name,id] of Object.entries(c.events)){const data=name==='PageView'?{}:{value:67,currency:'BRL',content_type:'product',content_ids:['kit-rdc']};fbq('track',name,data,{eventID:id})}
if(c.purchase)fbq('track','Purchase',{value:c.purchase.value,currency:'BRL',content_type:'product',content_ids:['kit-rdc']},{eventID:c.purchase.id});
setTimeout(queue,700);window.addEventListener('pagehide',queue,{once:true});
}
track();
})();
