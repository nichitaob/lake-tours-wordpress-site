const one = selector => document.querySelector(selector)
one('#menu').onclick = e => e.currentTarget.setAttribute('aria-expanded',one('#nav').classList.toggle('open'))
one('#nav').onclick = () => {
 one('#nav').classList.remove('open')
 one('#menu').setAttribute('aria-expanded','false')
}
const dialog = one('#viewer')
dialog.onclick = () => dialog.close()
document.querySelectorAll('.zoom').forEach(button => button.onclick = () => {
 const img = button.querySelector('img')
 one('#viewer img').src = img.src
 one('#viewer img').alt = img.alt
 dialog.showModal()
})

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
document.body.prepend(consent)
consent.hidden=!!localStorage.getItem(key)
one('#prefs').onclick=()=>{
 document.body.append(consent)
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
tracking()
const form=one('#request')
if(form)form.onsubmit=async e=>{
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
  if(localStorage.getItem(key)==='yes'&&window.gtag){
   window.gtag('event','generate_lead')
   if(!ads.includes('XXXXXXXX')&&label!=='REPLACE_ME')window.gtag('event','conversion',{send_to:ads+'/'+label,transaction_id:String(data.number)})
  }
 }catch{output.textContent='We could not verify your request. Check your connection.'}
 finally{button.disabled=false}
}

if ('IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
 const reveal = new IntersectionObserver(entries => {
  for (const entry of entries) {
   if (!entry.isIntersecting) continue
   entry.target.classList.add('in-view')
   reveal.unobserve(entry.target)
  }
 })
 document.querySelectorAll('.heading > *, .trip, .split > *').forEach(el=>reveal.observe(el))
}
