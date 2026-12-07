(() => {
 'use strict';
 const root=document.querySelector('#rgh-home');if(!root)return;
 const $=(s,scope=root)=>scope.querySelector(s),$$=(s,scope=root)=>[...scope.querySelectorAll(s)];
 const settings=JSON.parse($('#rgh-runtime').textContent),ui=settings.ui;
 const reduce=matchMedia('(prefers-reduced-motion:reduce)');
 const icon=n=>`<svg class="icon" aria-hidden="true"><use href="#rgh-i-${n}"/></svg>`;
 const escape=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 let items=new Map(),category=settings.category,sort=settings.sort,page=settings.page,requestId=0,controller;
 function collectProducts(){
  items=new Map();$$('.rgh-product-data').forEach(e=>{try{JSON.parse(e.textContent).forEach(p=>items.set(Number(p.id),p));}catch{}});
 }
 collectProducts();
 function track(event,detail={}){window.dataLayer=window.dataLayer||[];window.dataLayer.push({event,...detail});}
 function ecommerceItem(p){return{item_id:p.sku||String(p.id),item_name:p.name,price:Number(p.price),item_list_id:'roun_groun_home'};}
 let toastTimer;
 function toast(text){const e=$('#rgh-toast');e.textContent=text;e.classList.add('is-visible');clearTimeout(toastTimer);toastTimer=setTimeout(()=>e.classList.remove('is-visible'),3500);}
 function trackList(){track('view_item_list',{ecommerce:{currency:settings.currency,item_list_id:'roun_groun_home',item_list_name:'Homepage catalogue',items:[...items.values()].map(ecommerceItem)}});}
 const listObserver=new IntersectionObserver(entries=>{if(entries[0].isIntersecting){trackList();listObserver.disconnect();}},{threshold:.2});
 listObserver.observe($('#rgh-catalogue'));
 async function loadCatalogue(nextCategory=category,nextSort=sort,nextPage=1){
  const id=++requestId;if(controller)controller.abort();controller=new AbortController();
  const panel=$('#rgh-catalogue');panel.setAttribute('aria-busy','true');toast(ui.loading);
  const url=new URL(settings.endpoint,location.href);url.searchParams.set('category',nextCategory);url.searchParams.set('sort',nextSort);url.searchParams.set('page',nextPage);
  try{
   const headers=document.body.classList.contains('logged-in')?{'X-WP-Nonce':settings.restNonce}:{};
   const response=await fetch(url,{credentials:'same-origin',headers,signal:controller.signal});
   if(!response.ok)throw new Error('Catalogue unavailable');const result=await response.json();
   if(id!==requestId)return;if(typeof result.html!=='string')throw new Error('Missing catalogue');
   panel.innerHTML=result.html;category=Number(nextCategory)||0;sort=result.sort||nextSort;page=result.page;
   $$('[data-rgh-category]').forEach(a=>a.setAttribute('aria-current',String(Number(a.dataset.rghCategory)===category)));
   $('#rgh-sort').value=sort;$('.rgh-sort-form input[name="rgh_cat"]').value=category;
   collectProducts();
   // Use the installed wishlist plugin's own events and requests.
   root.dispatchEvent(new CustomEvent('rgh:catalogue-updated',{bubbles:true}));
   track('select_content',{content_type:'product_collection',item_id:String(category),sort});trackList();
   const stateUrl=new URL(settings.baseUrl,location.href);if(category)stateUrl.searchParams.set('rgh_cat',category);if(sort!=='newest')stateUrl.searchParams.set('rgh_sort',sort);if(page>1)stateUrl.searchParams.set('rgh_page',page);stateUrl.hash='gear';
   history.replaceState(null,'',stateUrl);$('#rgh-toast').classList.remove('is-visible');
  }catch(error){if(error.name!=='AbortError'&&id===requestId)toast(ui.load_error);}
  finally{if(id===requestId)panel.removeAttribute('aria-busy');}
 }
 const sortForm=$('.rgh-sort-form');sortForm.addEventListener('submit',event=>{event.preventDefault();loadCatalogue(category,$('#rgh-sort').value,1);});
 $('#rgh-sort').addEventListener('change',()=>loadCatalogue(category,$('#rgh-sort').value,1));

 function quickLook(id){
  const p=items.get(Number(id));if(!p)return;
  $('#quick-content').innerHTML=`<div class="quick-content"><div class="quick-image"><img src="${escape(p.image)}" alt="${escape(p.name)}" width="550" height="660"></div><div class="quick-details"><h2 id="quick-title">${escape(p.name)}</h2><div class="quick-price">${p.price_html}</div><p>${escape(p.description)}</p><ul>${p.facts.map(f=>`<li>${icon('check')}${escape(f)}</li>`).join('')}</ul><a class="button button-wine" href="${escape(p.url)}" data-item-link="${p.id}">${escape(p.stock?ui.view_options:ui.view_details)} ${icon('up-right')}</a><p class="quick-note">${escape(p.stock?ui.quick_note:ui.sold_out)}</p></div></div>`;
  $('#product-dialog').showModal();track('view_item',{ecommerce:{currency:settings.currency,value:Number(p.price),items:[ecommerceItem(p)]},source:'homepage_quick_look'});
 }
 const hero=$('#hero-video'),film=$('#full-film'),filmDialog=$('#film-dialog');let videoInView=false,mediaReady=false;
 function syncFilm(){if(mediaReady&&videoInView&&!document.hidden&&!reduce.matches&&!filmDialog.open)hero.play().catch(()=>{});else hero.pause();}
 function attachHero(){if(mediaReady)return;mediaReady=true;const source=hero.querySelector('source');source.src=source.dataset.src;hero.load();syncFilm();}
 // Poster paints first. Keep the original full film for the dialog, and a
 // lower-bandwidth silent preview for the background. No eager offscreen film.
 function scheduleHero(){if(reduce.matches)return;const start=()=>{if(videoInView&&!document.hidden)attachHero();};if('requestIdleCallback' in window)requestIdleCallback(start,{timeout:2200});else setTimeout(start,700);}
 new IntersectionObserver(e=>{videoInView=e[0].isIntersecting;if(videoInView&&!mediaReady)scheduleHero();syncFilm();},{threshold:.12}).observe(hero);
 document.addEventListener('visibilitychange',syncFilm);
 const strip=$('.play-track');
 function calibrateStrip(){strip.style.animationDuration=Math.max(35,strip.scrollWidth/2/(innerWidth<641?42:50))+'s';}
 document.fonts.ready.then(calibrateStrip);new ResizeObserver(calibrateStrip).observe(strip);
 reduce.addEventListener('change',syncFilm);
 const milestones=new Set();film.addEventListener('timeupdate',()=>{if(!film.duration)return;[25,50,75].forEach(v=>{if(film.currentTime/film.duration>=v/100&&!milestones.has(v)){milestones.add(v);track('video_progress',{video_title:'Roun Groun brand film',video_percent:v});}});});
 film.addEventListener('ended',()=>track('video_complete',{video_title:'Roun Groun brand film'}));
 function openFilm(){if(filmDialog.open)return;hero.pause();if(!film.src)film.src=hero.querySelector('source').dataset.fullSrc;film.currentTime=0;milestones.clear();filmDialog.showModal();film.play().catch(()=>{});track('video_start',{video_title:'Roun Groun brand film'});}
 $$('dialog').forEach(dialog=>{dialog.addEventListener('click',event=>{if(event.target!==dialog)return;const b=dialog.getBoundingClientRect();if(event.clientX<b.left||event.clientX>b.right||event.clientY<b.top||event.clientY>b.bottom)dialog.close();});dialog.addEventListener('close',()=>{if(dialog===filmDialog){film.pause();syncFilm();}});});

 function chooseGround(key,report=true){
  const state=settings.features[key];if(!state)return;const art=$('.ground-art');
  $$('[data-ground]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.ground===key)));
  art.dataset.groundState=key;art.classList.remove('is-moving');void art.offsetWidth;art.classList.add('is-moving');
  $('#ground-product').src=state.image;$('#ground-product').alt=state.name||state.caption;
  $('#ground-caption').innerHTML=`<span class="ground-coordinate">${escape(state.label)} / ${{home:'01',outside:'02',everyday:'03'}[key]}</span><strong>${escape(state.caption)}</strong>`;
  $('#ground-cta').innerHTML=escape(state.cta)+' '+icon('arrow');$('#ground-cta').dataset.filterTarget=String(state.category);$('#ground-cta').href='#gear';
  if(report)track('select_content',{content_type:'animated_product_showcase',item_id:String(state.product_id),setting:key});
 }
 chooseGround('home',false);
 root.addEventListener('click',event=>{
  const close=event.target.closest('[data-rgh-close]');if(close){event.preventDefault();event.stopPropagation();close.closest('dialog').close();}
  const open=event.target.closest('[data-rgh-open]');if(open&&open.dataset.rghOpen==='film-dialog'){event.preventDefault();event.stopPropagation();openFilm();}
  const quick=event.target.closest('[data-quick]');if(quick)quickLook(quick.dataset.quick);
  if(!event.metaKey&&!event.ctrlKey&&!event.shiftKey&&!event.altKey){
   const cat=event.target.closest('[data-rgh-category]');if(cat){event.preventDefault();loadCatalogue(cat.dataset.rghCategory,sort,1);}
   const pager=event.target.closest('[data-rgh-page]');if(pager){event.preventDefault();loadCatalogue(category,sort,Number(pager.dataset.rghPage));$('#gear').scrollIntoView({behavior:reduce.matches?'instant':'smooth',block:'start'});}
   const target=event.target.closest('[data-filter-target]');if(target&&target.getAttribute('href')==='#gear'){event.preventDefault();loadCatalogue(target.dataset.filterTarget,sort,1);$('#gear').scrollIntoView({behavior:reduce.matches?'instant':'smooth',block:'start'});}
  }
  const ground=event.target.closest('[data-ground]');if(ground)chooseGround(ground.dataset.ground);
  const tracked=event.target.closest('[data-track]');if(tracked)track('rgh_cta_click',{cta_id:tracked.dataset.track,destination:tracked.getAttribute('href')||''});
  const productLink=event.target.closest('[data-item-link]');if(productLink){const p=items.get(Number(productLink.dataset.itemLink));if(p)track('select_item',{ecommerce:{currency:settings.currency,item_list_id:'roun_groun_home',items:[ecommerceItem(p)]}});}
 });
 root.addEventListener('rgh:track',event=>track(event.detail.event,event.detail.data||{}));
 $$('.faq-list details').forEach(detail=>detail.addEventListener('toggle',()=>{if(detail.open)track('rgh_faq_open',{question:detail.querySelector('summary').textContent.trim()});}));
 const depths=new Set();let scrollQueued=false;
 function reportDepth(){const rect=root.getBoundingClientRect(),distance=root.offsetHeight-innerHeight;const percentage=distance>0?Math.max(0,Math.min(100,-rect.top/distance*100)):0;[25,50,75,100].forEach(n=>{if(percentage>=n-.8&&!depths.has(n)){depths.add(n);track('rgh_scroll_depth',{percent:n});}});scrollQueued=false;}
 addEventListener('scroll',()=>{if(!scrollQueued){scrollQueued=true;requestAnimationFrame(reportDepth);}},{passive:true});
 if(!reduce.matches){root.classList.add('motion-ready');const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('is-entering');observer.unobserve(e.target);}}),{threshold:.1});$$('[data-reveal]').forEach(e=>observer.observe(e));}
})();

