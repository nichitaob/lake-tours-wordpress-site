import {chromium} from 'playwright'
import {mkdir} from 'node:fs/promises'
await mkdir('docs/screenshots',{recursive:true})
const browser=await chromium.launch({channel:process.env.BROWSER||'chrome'})
try{
 for(const [name,width,height] of [['desktop',1440,960],['mobile',390,844],['tablet',820,1000]]){
  const page=await browser.newPage({locale:'en-GB',viewport:{width,height}})
  for(const [slug,file] of [['','home'],['kayaking-for-beginners/','tour'],['contact/?tour=kayaking-for-beginners','form']]){
   const response=await page.goto('http://127.0.0.1:9415/'+slug)
   if(!response.ok()||!await page.locator('html[lang=en] main h1').count())throw Error(slug+' failed to load')
   if(!slug)await page.locator('[data-decision=no]').click()
   await page.evaluate(async()=>{await document.fonts.ready;await Promise.all([...document.images].map(img=>{img.loading='eager';return img.src?img.decode():null}))})
   if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth))throw Error(name+file+' overflow')
   await page.screenshot({path:'docs/screenshots/'+file+'-'+name+'.jpg',animations:'disabled',quality:88,fullPage:true})
  }
  await page.close()
 }
}finally{await browser.close()}
