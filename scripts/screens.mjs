import {chromium} from 'playwright'
import {mkdir} from 'node:fs/promises'

await mkdir('docs/screenshots',{recursive:true})
const browser=await chromium.launch({channel:process.env.BROWSER||'chrome'})
const pages=[
 ['','home',true],
 ['sunset-boat-tour/','tour',true],
 ['contact/?tour=sunset-boat-tour','form',true],
 ['prices/','prices',false],
 ['events/','events',false],
 ['gallery/','gallery',false],
 ['about/','about',false]
]

try{
 for(const [name,width,height] of [['desktop',1440,900],['mobile',375,812],['tablet',768,1024]]){
  const ctx=await browser.newContext({locale:'en-GB',viewport:{width,height}})
  const page=await ctx.newPage()
  await page.addInitScript(()=>localStorage.setItem('mal-cookie-v1','no'))
  for(const [slug,file,includeTablet] of pages){
   if(name==='tablet'&&!includeTablet)continue
   const response=await page.goto('http://127.0.0.1:9415/'+slug,{waitUntil:'networkidle'})
   if(!response.ok()||!await page.locator('html[lang=en] main h1').count())throw Error(slug+' failed to load')
   await page.waitForTimeout(350)
   if(file==='home'&&(name==='desktop'||name==='mobile')){
    await page.evaluate(()=>document.fonts.ready)
    await page.screenshot({path:'docs/screenshots/home-hero-'+name+'.jpg',animations:'disabled',quality:88})
   }
   await page.evaluate(async()=>{
    await document.fonts.ready
    for(const img of document.images){
     img.loading='eager'
     if(img.src)try{await img.decode()}catch{}
    }
   })
   if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth))throw Error(name+' '+file+' overflow')
   await page.screenshot({path:'docs/screenshots/'+file+'-'+name+'.jpg',animations:'disabled',quality:86,fullPage:true})
  }
  await ctx.close()
 }
}finally{await browser.close()}
console.log('Screenshots updated in docs/screenshots/')
