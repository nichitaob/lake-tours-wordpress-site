const one = selector => document.querySelector(selector)
const all = selector => [...document.querySelectorAll(selector)]

/* Mobile navigation */
const menuBtn = one('#menu')
const nav = one('#nav')
if (menuBtn && nav) {
 menuBtn.onclick = e => e.currentTarget.setAttribute('aria-expanded', nav.classList.toggle('open'))
 nav.onclick = () => {
  nav.classList.remove('open')
  menuBtn.setAttribute('aria-expanded', 'false')
 }
}

/* Sticky header tone on home */
const mast = one('#mast')
if (mast && document.body.classList.contains('mal-home')) {
 const syncMast = () => mast.classList.toggle('is-scrolled', window.scrollY > 48)
 syncMast()
 window.addEventListener('scroll', syncMast, { passive: true })
}

/* Image lightbox viewer */
const dialog = one('#viewer')
if (dialog) {
 dialog.onclick = e => { if (e.target === dialog || e.target.tagName === 'BUTTON') dialog.close() }
 all('.zoom').forEach(button => {
  button.onclick = () => {
   const img = button.querySelector('img')
   const viewerImg = one('#viewer img')
   const viewerCap = one('#viewer figcaption')
   viewerImg.src = img.dataset.full || img.src
   viewerImg.alt = img.alt
   if (viewerCap) viewerCap.textContent = button.dataset.caption || img.alt
   dialog.showModal()
  }
 })
}

/* Consent-gated Google Analytics & Ads measurement */
const ga='G-XXXXXXXXXX', ads='AW-XXXXXXXXXX', label='REPLACE_ME'
const key='mal-cookie-v1'
const consent=one('#consent')
function tracking(){
 if(localStorage.getItem(key)!=='yes'||ga.includes('XXXXXXXX'))return
 window.dataLayer=window.dataLayer||[]
 window.gtag=function(){window.dataLayer.push(arguments)}
 const script=document.createElement('script')
 script.async=true
 script.src='https://www.googletagmanager.com/gtag/js?id='+ga
 document.head.append(script)
 window.gtag('js',new Date())
 window.gtag('config',ga)
 if(!ads.includes('XXXXXXXX'))window.gtag('config',ads)
}
if (consent) {
 consent.hidden=!!localStorage.getItem(key)
 const prefsBtn = one('#prefs')
 if (prefsBtn) prefsBtn.onclick=()=>{
  consent.hidden=false
  consent.querySelector('button').focus()
 }
 consent.onclick=e=>{
  const choice=e.target.dataset.decision
  if(!choice)return
  localStorage.setItem(key,choice)
  consent.hidden=true
  if(choice==='yes'&&!window.gtag)tracking()
  if(choice==='no'&&window.gtag)location.reload()
 }
}
tracking()

/* Live booking summary + AJAX request form */
const form=one('#request')
if(form){
 let prices={}
 try{ prices=JSON.parse(form.dataset.prices||'{}') }catch{}
 const tourSel=form.querySelector('[name=tour]')
 const countInp=form.querySelector('[name=count]')
 const pierSel=form.querySelector('[name=pier]')
 const sumPrice=one('#summary-price')
 const sumMeta=one('#summary-meta')
 const updateSummary=()=>{
  const info=prices[tourSel.value]
  const n=Math.max(1,Math.min(8,parseInt(countInp.value,10)||1))
  if(!info){
   if(sumPrice)sumPrice.textContent='Select a tour'
   if(sumMeta)sumMeta.textContent='All kayaks, vests & guide included · Pay at the pier'
   return
  }
  const total=info.flat?info.price:info.price*n
  if(sumPrice)sumPrice.textContent='€'+total
  if(sumMeta)sumMeta.textContent=info.flat
   ? 'Flat private rate · up to 8 guests · '+info.duration
   : n+(n===1?' guest':' guests')+' × €'+info.price+' · '+info.duration+' · '+pierSel.value
 }
 tourSel.addEventListener('change',()=>{
  const info=prices[tourSel.value]
  if(info&&info.pier&&!pierSel.dataset.touched)pierSel.value=info.pier
  updateSummary()
 })
 pierSel.addEventListener('change',()=>{pierSel.dataset.touched='1';updateSummary()})
 countInp.addEventListener('input',updateSummary)
 updateSummary()

 form.onsubmit=async e=>{
  e.preventDefault()
  const button=form.querySelector('button'), output=form.querySelector('output')
  button.disabled=true
  output.textContent='Sending…'
  try{
   const res=await fetch(form.action,{method:'POST',body:new FormData(form)})
   const {success,data}=await res.json()
   if(!success){output.textContent=data;return}
   output.textContent='Request #'+data.number+' received.'+(data.demo?' No email was sent.':'')
   form.reset()
   updateSummary()
   if(localStorage.getItem(key)==='yes'&&window.gtag){
    window.gtag('event','generate_lead')
    if(!ads.includes('XXXXXXXX')&&label!=='REPLACE_ME')window.gtag('event','conversion',{send_to:ads+'/'+label,transaction_id:String(data.number)})
   }
  }catch{output.textContent='We could not verify your request. Check your connection.'}
  finally{button.disabled=false}
 }
}

/* Tour page instant price estimator */
all('[data-estimator]').forEach(box=>{
 const slug=box.dataset.slug
 const unit=parseInt(box.dataset.price,10)||0
 const pier=box.dataset.pier||'Arin Pier'
 const dateInp=box.querySelector('[data-est-date]')
 const timeSel=box.querySelector('[data-est-time]')
 const countInp=box.querySelector('[data-est-count]')
 const totalEl=box.querySelector('[data-est-total]')
 const breakEl=box.querySelector('[data-est-breakdown]')
 const goLink=box.querySelector('[data-est-go]')
 const sync=()=>{
  const n=Math.max(1,Math.min(8,parseInt(countInp.value,10)||1))
  totalEl.textContent='€'+(n*unit)
  breakEl.textContent=n+(n===1?' guest':' guests')+' × €'+unit+' · pay at '+pier
  const p=new URLSearchParams({tour:slug,count:String(n),pier})
  if(dateInp.value)p.set('date',dateInp.value)
  if(timeSel.value)p.set('time',timeSel.value)
  goLink.href='/contact/?'+p.toString()
 }
 [dateInp,timeSel,countInp].forEach(el=>el&&el.addEventListener('input',sync))
 sync()
})

/* Private events quote builder */
all('[data-private-quote]').forEach(box=>{
 const dateInp=box.querySelector('[data-pq-date]')
 const pierSel=box.querySelector('[data-pq-pier]')
 const countInp=box.querySelector('[data-pq-count]')
 const goLink=box.querySelector('[data-pq-go]')
 const sync=()=>{
  const n=Math.max(1,Math.min(8,parseInt(countInp.value,10)||1))
  const p=new URLSearchParams({tour:'private',count:String(n),pier:pierSel.value})
  if(dateInp.value)p.set('date',dateInp.value)
  goLink.href='/contact/?'+p.toString()
 }
 [dateInp,pierSel,countInp].forEach(el=>el&&el.addEventListener('input',sync))
 sync()
})

/* Gallery tour filter */
const filterBtns=all('.filter-pill')
if(filterBtns.length){
 const items=all('#gallery-grid .zoom')
 filterBtns.forEach(btn=>{
  btn.onclick=()=>{
   const f=btn.dataset.filter
   filterBtns.forEach(b=>{
    const active=b===btn
    b.classList.toggle('is-active',active)
    b.setAttribute('aria-pressed',String(active))
   })
   items.forEach(item=>{
    const show=f==='all'||item.dataset.tour===f
    item.classList.toggle('is-hidden',!show)
   })
  }
 })
}

/* Illustrated Lake Map interactive switcher */
const mapSection=one('#lake-map')
let setActiveRoute=null
if(mapSection){
 const btns=all('#lake-map [data-route-btn]')
 const paths=all('#lake-map .map-route')
 setActiveRoute=slug=>{
  btns.forEach(b=>{
   const on=b.dataset.routeBtn===slug
   b.classList.toggle('is-active',on)
   b.setAttribute('aria-pressed',String(on))
  })
  paths.forEach(p=>{
   const on=p.dataset.route===slug
   p.classList.toggle('is-active',on)
   p.classList.toggle('is-dim',!on)
  })
 }
 btns.forEach(b=>{ b.onclick=()=>setActiveRoute(b.dataset.routeBtn) })
}

/* Newsletter dispatch signup */
const nlForm=one('#newsletter-form')
if(nlForm){
 nlForm.onsubmit=e=>{
  e.preventDefault()
  const inp=nlForm.querySelector('input[type=email]')
  const out=nlForm.querySelector('output')
  if(!inp.value||!inp.checkValidity()){
   out.textContent='Please enter a valid email address.'
   inp.focus()
   return
  }
  out.textContent='Saved locally for seasonal lake notes — no external mailing list is connected yet.'
  nlForm.reset()
 }
}

/* Progressive silent hero video loop (desktop auto; mobile on interaction, respects reduced-motion & SaveData) */
const heroVideo=one('.hero-video')
if(heroVideo && matchMedia('(prefers-reduced-motion: no-preference)').matches && !(navigator.connection&&navigator.connection.saveData)){
 const activateVideo=()=>{
  if(heroVideo.src)return
  heroVideo.src=heroVideo.dataset.loop
  heroVideo.addEventListener('canplay',()=>{
   heroVideo.classList.add('is-ready')
   heroVideo.play().catch(()=>{})
  },{once:true})
 }
 if(window.innerWidth>=768){
  if(document.readyState==='complete')setTimeout(activateVideo,250)
  else window.addEventListener('load',()=>setTimeout(activateVideo,250),{once:true})
 }else{
  ['pointerdown','scroll','touchstart'].forEach(ev=>window.addEventListener(ev,activateVideo,{once:true,passive:true}))
 }
}

/* GSAP + ScrollTrigger + Lenis motion layer */
if(window.gsap && window.ScrollTrigger){
 gsap.registerPlugin(ScrollTrigger)
 const mm=gsap.matchMedia()
 mm.add('(prefers-reduced-motion: no-preference)',()=>{
  let lenis=null
  let rafFn=null
  if(window.Lenis && window.innerWidth>=960){
   lenis=new Lenis({duration:1.05,smoothWheel:true,wheelMultiplier:.95})
   lenis.on('scroll',ScrollTrigger.update)
   rafFn=time=>lenis.raf(time*1000)
   gsap.ticker.add(rafFn)
   gsap.ticker.lagSmoothing(0)
  }

  /* Hero editorial entrance (never hides LCP image) */
  const heroEls=all('.hero-eyebrow, .hero-title, .hero-lead, .hero-content .cta-row')
  if(heroEls.length){
   gsap.from(heroEls,{y:22,opacity:0,duration:.7,stagger:.09,ease:'power2.out',clearProps:'transform,opacity'})
  }

  /* Scroll-triggered cards & editorial reveals */
  const reveals=all('[data-reveal]')
  if(reveals.length){
   ScrollTrigger.batch(reveals,{
    start:'top 88%',
    once:true,
    onEnter:batch=>gsap.fromTo(batch,{y:26,opacity:0},{y:0,opacity:1,duration:.65,stagger:.08,ease:'power2.out',clearProps:'transform,opacity'})
   })
  }

  if(window.innerWidth>=960){
   /* Single purposeful pinned sequence: Lake Arin 5-route map pinned beside route steps */
   if(mapSection && setActiveRoute){
    const routeOrder=all('#lake-map [data-route-btn]').map(b=>b.dataset.routeBtn)
    const stepsEl=one('#lake-map .route-steps')
    const canvasEl=one('#lake-map .map-canvas')
    if(stepsEl && canvasEl){
     ScrollTrigger.create({
      trigger:stepsEl,
      start:'top 116px',
      end:'bottom 82%',
      pin:canvasEl,
      pinSpacing:false,
      onUpdate:self=>{
       const idx=Math.min(routeOrder.length-1,Math.floor(self.progress*routeOrder.length))
       setActiveRoute(routeOrder[idx])
      }
     })
    }
   }
  }

  return ()=>{
   if(rafFn)gsap.ticker.remove(rafFn)
   if(lenis)lenis.destroy()
  }
 })
 mm.add('(min-width: 960px) and (prefers-reduced-motion: no-preference)',()=>{
  all('[data-parallax] img').forEach(img=>{
   // Keep 6% on each side of the crop for the 5% travel.
   gsap.fromTo(img,{scale:1.12,yPercent:-5},{
    scale:1.12,yPercent:5,ease:'none',
    scrollTrigger:{trigger:img.parentElement,start:'top bottom',end:'bottom top',scrub:true}
   })
  })
 })
}
