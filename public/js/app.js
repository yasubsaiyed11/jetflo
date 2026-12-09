document.addEventListener('click',e=>{
  document.querySelectorAll('.dd').forEach(d=>{if(!d.contains(e.target))d.classList.remove('open')});
  const t=e.target.closest('[data-toggle]');if(t){const el=t.dataset.toggle==='dd'?t.closest('.dd'):document.querySelector(t.dataset.toggle);el.classList.toggle(t.dataset.toggle==='dd'?'open':'open')}
  const a=e.target.closest('[data-add]');if(a){cart.add(JSON.parse(a.dataset.add));a.textContent='Added ✓';setTimeout(()=>a.textContent='Add to cart',1200)}
});
const cart={get(){try{return JSON.parse(localStorage.getItem('cart')||'[]')}catch(e){return[]}},
 save(c){localStorage.setItem('cart',JSON.stringify(c));cart.badge()},
 add(p){const c=cart.get(),i=c.find(x=>x.slug===p.slug);i?i.qty+=p.qty||1:c.push({...p,qty:p.qty||1});cart.save(c)},
 set(slug,d){let c=cart.get();c.forEach(x=>{if(x.slug===slug)x.qty=Math.max(1,x.qty+d)});cart.save(c);cart.render()},
 del(slug){cart.save(cart.get().filter(x=>x.slug!==slug));cart.render()},
 total(){return cart.get().reduce((s,x)=>s+x.price*x.qty,0)},
 badge(){const n=cart.get().reduce((s,x)=>s+x.qty,0);document.querySelectorAll('.cart-n').forEach(b=>{b.textContent=n;b.style.display=n?'grid':'none'})},
 render(){const el=document.getElementById('cart-items');if(!el)return;const c=cart.get();
  el.innerHTML=c.length?c.map(x=>`<tr><td><b>${x.name}</b></td><td>₹${x.price.toLocaleString('en-IN')}</td><td><div class="qty"><button onclick="cart.set('${x.slug}',-1)">−</button><span>${x.qty}</span><button onclick="cart.set('${x.slug}',1)">+</button></div></td><td>₹${(x.price*x.qty).toLocaleString('en-IN')}</td><td><button class="btn ghost sm" onclick="cart.del('${x.slug}')">Remove</button></td></tr>`).join(''):'<tr><td colspan="5" class="center mute" style="padding:40px">Your cart is empty. <a href="/products">Browse products</a></td></tr>';
  document.querySelectorAll('.cart-total').forEach(t=>t.textContent='₹'+cart.total().toLocaleString('en-IN'))}};
document.addEventListener('DOMContentLoaded',()=>{cart.badge();cart.render();
 const co=document.getElementById('co-lines');if(co){co.innerHTML=cart.get().map(x=>`<div style="display:flex;justify-content:space-between;padding:6px 0"><span>${x.name} × ${x.qty}</span><b>₹${(x.price*x.qty).toLocaleString('en-IN')}</b></div>`).join('')||'<p class="mute">Cart is empty.</p>';document.querySelectorAll('.cart-total').forEach(t=>t.textContent='₹'+cart.total().toLocaleString('en-IN'))}
 document.querySelectorAll('input[name=pay]').forEach(r=>r.addEventListener('change',()=>{document.querySelectorAll('[data-pp]').forEach(p=>p.style.display=p.dataset.pp===r.value?'block':'none')}));
 setTimeout(()=>document.querySelector('.toast')?.remove(),4000)});
