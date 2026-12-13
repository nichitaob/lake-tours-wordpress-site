import assert from 'node:assert/strict'
import {readFileSync} from 'node:fs'
import {chromium} from 'playwright'
const base='http://127.0.0.1:9415'
const map=JSON.parse(readFileSync('mal/redirects.json'))
const old=readFileSync('seo/old-urls.txt','utf8').trim().split(/\s+/)
const get=path=>fetch(new URL(path,base),{redirect:'manual'})
const xml=await (await get('/wp-sitemap.xml')).text()
const paths=[...xml.matchAll(/<loc>(.*?)<\/loc>/g)].map(m=>new URL(m[1]).pathname)
assert.deepEqual(paths.sort(),['/','/about/','/alder-trail/','/boat-or-kayak/','/contact/','/events/','/faq/','/gallery/','/journal/','/kayaking-for-beginners/','/prices/','/privacy/','/reviews/','/sunrise-paddle/','/sunset-boat-tour/','/tandem/','/what-to-pack/'].sort())
assert.deepEqual(old.sort(),Object.keys(map).sort())
const titles=new Set(), descriptions=new Set(), links=new Set(), pages={}
async function batch(items,check){
 for(let i=0;i<items.length;i+=3)await Promise.all(items.slice(i,i+3).map(check))
}
await batch(paths,async path=>{
 const response=await get(path)
 assert.equal(response.status,200,path)
 const html=pages[path]=await response.text()
 assert.match(html,/<html lang="en">/,path)
 assert.match(html,/Photos: Unsplash/,path)
 assert.doesNotMatch(html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi,'').replaceAll('Malivâsla',''),/\b(?:lei|MDL|demo|demonstration|demonstrativ)\b|[ăâîșț]/i,path+' language')
 assert.match(html,/elementor-widget-html/,path)
 assert.match(html,/wp-theme-hello-elementor/,path)
 const title=html.match(/<title>([^<]+)<\/title>/g)||[]
 const meta=html.match(/<meta name="description" content="[^"]+"/g)||[]
 assert.equal(title.length,1,path+' title')
 assert.equal(meta.length,1,path+' meta')
 titles.add(title[0]);descriptions.add(meta[0])
 for(const [,href] of html.matchAll(/<a\s[^>]*?href=['"]([^'"]+)/gi)){
  const url=new URL(href,base+path)
  if(url.origin===base)links.add(url.pathname+url.hash)
 }
})
assert.equal(titles.size,17);assert.equal(descriptions.size,17)
for(const href of links){
 const [path,id]=href.split('#')
 if(!pages[path])assert.equal((await get(path)).status,200,href)
 if(id)assert.ok(pages[path].replaceAll("'",'"').includes('id="'+id+'"'),href)
}
console.log(paths.length,'pages with unique metadata,',links.size,'internal links')
await batch(old,async path=>{
 const res=await get(path)
 assert.equal(res.status,301,path)
 assert.equal(new URL(res.headers.get('location'),base).href,base+map[path])
 assert.ok(pages[map[path]],path)
 console.log(path,301,map[path],200)
})
assert.match(pages['/reviews/'],/Example review layout/)
for(const price of [13,15,18,20,23,130])assert.ok(pages['/prices/'].includes('€'+price+'<')||pages['/prices/'].includes('€'+price+' '))
const videos=Object.values(pages).map(html=>html.match(/<video[^>]+src='([^']+)'/)).filter(Boolean)
assert.equal(videos.length,5)
for(const [,src] of videos){
 const res=await get(src)
 assert.equal(res.status,200,src)
 assert.ok((await res.arrayBuffer()).byteLength>50000)
}
const date=(new Date().getFullYear()+1)+'-06-10'
const data={nonce:pages['/contact/'].match(/name="nonce" value="([^"]+)"/)[1],tour:'sunset-boat-tour',date,count:'3',pier:'Arin Pier',email:'demo@example.com'}
for(const invalid of [{count:9},{tour:'bad'},{pier:'bad'},{date:'2000-06-10'},{date:date.replace('-06-','-12-')},{email:'bad'},{nonce:'bad'},{company:'trap'}]){
 const response=await fetch(base+'/contact/',{method:'POST',body:new URLSearchParams({...data,...invalid})})
 assert.equal(response.status,422,JSON.stringify(invalid))
}
console.log('5 videos, 8 invalid submissions rejected')
const browser=await chromium.launch({channel:process.env.BROWSER||'chrome'})
try{
 const page=await browser.newPage({viewport:{width:390,height:844}})
 let tags=0
 await page.route('**/*',async route=>{
  const url=new URL(route.request().url())
  if(url.hostname==='www.googletagmanager.com'){tags++;return route.fulfill({body:'',contentType:'application/javascript'})}
  if(url.origin!==base)return route.abort()
  if(url.pathname.endsWith('/mal/site.js')){
   const js=readFileSync('mal/site.js','utf8').replaceAll('-XXXXXXXXXX','-TEST123').replace("label='REPLACE_ME'","label='test'")
   return route.fulfill({body:js,contentType:'application/javascript'})
  }
  await route.continue()
 })
 await page.goto(base+'/sunset-boat-tour/')
 await page.click('[data-decision=no]')
 await page.click('#menu')
 assert.ok(await page.isVisible('#nav'))
 await page.click('#menu')
 await page.locator('.zoom').first().click()
 assert.ok(await page.isVisible('dialog'))
 await page.keyboard.press('Escape')
 await page.locator('video').evaluate(v=>v.play())
 await page.click('.split .cta')
 await page.waitForSelector('#request')
 assert.equal(await page.inputValue('[name=tour]'),'sunset-boat-tour')
 assert.equal(tags,0)
 await page.click('#prefs')
 await page.click('[data-decision=yes]')
 await page.waitForFunction(()=>window.dataLayer?.length===3)
 await page.fill('[name=date]',date)
 await page.fill('[name=email]',data.email)
 await page.click('#request button')
 await page.getByText(/Request #\d+ received\. No email was sent\./).waitFor({timeout:10000})
 assert.equal(tags,1)
 assert.deepEqual(await page.evaluate(()=>window.dataLayer.filter(a=>a[0]==='event').map(a=>a[1])),['generate_lead','conversion'])
 await page.click('#prefs')
 await Promise.all([page.waitForEvent('load'),page.click('[data-decision=no]')])
 assert.equal(tags,1)
 console.log('Menu, gallery, video playback, request, simulated email, consent and mocked conversions passed')
}finally{await browser.close()}
