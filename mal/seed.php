<?php
defined('ABSPATH') || exit;
$is_local = in_array(wp_parse_url(home_url(), PHP_URL_HOST), ['127.0.0.1', 'localhost'], true);
$is_playground_demo = defined('MAL_PLAYGROUND_DEMO') && MAL_PLAYGROUND_DEMO;
if ((!$is_local && !$is_playground_demo) || get_option('mal_seeded')) return;
update_option('mal_seeded',1);

foreach (['hello-world','sample-page','privacy-policy'] as $slug) {
 $default=get_page_by_path($slug,OBJECT,['page','post']);
 if($default && $default->ID<=3) wp_trash_post($default->ID);
}

function publish_mal($slug,$title,$description,$html,$type='page'){
 $id=wp_insert_post([
  'post_type'=>$type,
  'post_name'=>$slug,
  'post_title'=>$title,
  'post_excerpt'=>$description,
  'post_status'=>'publish',
  'comment_status'=>'closed'
 ],true);
 if(is_wp_error($id))throw new Exception($id->get_error_message());
 $widgets=[];
 foreach(explode('<!--split-->',$html) as $i=>$part){
  $widgets[]=['id'=>substr(md5($slug.$i),0,7),'elType'=>'widget','widgetType'=>'html','settings'=>['html'=>$part],'elements'=>[]];
 }
 $tree=[['id'=>substr(md5($slug),0,7),'elType'=>'container','settings'=>['content_width'=>'full'],'elements'=>$widgets]];
 update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode($tree)));
 update_post_meta($id,'_elementor_edit_mode','builder');
 update_post_meta($id,'_elementor_version',ELEMENTOR_VERSION);
 update_post_meta($id,'_elementor_template_type','wp-'.$type);
 if($slug==='home'){update_option('show_on_front','page');update_option('page_on_front',$id);}
}

function photo_meta_mal($n){
 $meta=[
  0=>['Orange kayak gliding across clear Lake Arin water',1900,1268,'tandem','Tandem kayak approaching Willow Island'],
  1=>['Two yellow paddles resting by the pine forest shore',1267,1900,'alder-trail','Paddles along the wooded shoreline'],
  2=>['Quiet view toward the open horizon from a wooden boat',1434,1900,'sunrise-paddle','Early morning horizon from the eastern shore'],
  3=>['Kayaks lined up at the shore before morning departure',1900,1267,'kayaking-for-beginners','Morning launch setup at Arin Pier'],
  4=>['Paddler gliding through the shaded alder root channel',1267,1900,'alder-trail','Shaded alder canopy along the western channel'],
  5=>['Kayaker pausing in a calm sunlit bay',1900,1268,'tandem','Mid-route pause near Willow Island'],
  7=>['Red kayak paddling across a mirror-calm wooded bay',1520,1900,'kayaking-for-beginners','Sheltered bay on the beginner route'],
  9=>['Silhouette of two guests aboard a boat in evening light',1425,1900,'sunset-boat-tour','Golden hour reflection on the Sunset Boat Tour'],
  13=>['Paddler catching low golden sunrise light on the lake',1900,1267,'sunrise-paddle','First rays across Mist Cove during Sunrise Paddle']
 ];
 return $meta[$n];
}

function photo_mal($n,$sizes='(max-width:720px) 92vw, 45vw',$eager=false){
 [$alt,$w,$h]=photo_meta_mal($n);
 $load=$eager?'eager':'lazy';
 $prio=$eager?" fetchpriority='high'":'';
 $base='/wp-content/plugins/mal/assets/';
 return "<img loading='$load' decoding='async'$prio width='$w' height='$h' src='{$base}{$n}-md.webp' srcset='{$base}{$n}-md.webp 820w, {$base}{$n}.webp {$w}w' sizes='$sizes' data-full='{$base}{$n}.webp' alt='$alt'>";
}

function album_mal($images,$filterable=false){
 $out='<div class="album"'.($filterable?' id="gallery-grid"':'').'>';
 foreach($images as $n){
  [$alt,,,$cat,$cap]=photo_meta_mal($n);
  $attr=$filterable?" data-tour='$cat'":'';
  $out.="<button type='button' class='zoom'$attr data-caption='$cap'>".photo_mal($n,'(max-width:720px) 48vw, 31vw')."<span class='zoom-cap'>$cap</span></button>";
 }
 return $out.'</div>';
}

function lake_map_svg($active='all'){
 $is=fn($slug)=>$active===$slug?' is-active':($active==='all'?'':' is-dim');
 return "<svg class='lake-svg' viewBox='0 0 760 520' role='img' aria-label='Illustrated map of Lake Arin with five guided boat and kayak routes'>
  <defs>
   <linearGradient id='lakeWater' x1='0%' y1='0%' x2='100%' y2='100%'>
    <stop offset='0%' stop-color='#d6e5e0'/>
    <stop offset='55%' stop-color='#c2d8d2'/>
    <stop offset='100%' stop-color='#aecbc4'/>
   </linearGradient>
   <pattern id='waterRipple' width='36' height='18' patternUnits='userSpaceOnUse'>
    <path d='M2 9 Q10 6 18 9 T34 9' fill='none' stroke='#8fb3aa' stroke-width='1' opacity='.35'/>
   </pattern>
  </defs>
  <rect width='760' height='520' rx='18' fill='#ebe6da'/>
  <path d='M58 176 C74 96, 178 58, 294 74 C382 86, 466 54, 578 82 C666 104, 710 176, 696 270 C682 362, 622 436, 512 452 C412 466, 344 428, 248 446 C140 466, 52 396, 46 298 C42 246, 48 214, 58 176 Z' fill='url(#lakeWater)' stroke='#7ba198' stroke-width='2'/>
  <path d='M58 176 C74 96, 178 58, 294 74 C382 86, 466 54, 578 82 C666 104, 710 176, 696 270 C682 362, 622 436, 512 452 C412 466, 344 428, 248 446 C140 466, 52 396, 46 298 C42 246, 48 214, 58 176 Z' fill='url(#waterRipple)'/>
  <path d='M92 192 C108 130, 198 96, 296 108 C382 118, 464 92, 560 114 C632 130, 668 190, 656 266 C644 342, 594 402, 504 416 C416 428, 352 396, 256 410 C168 424, 92 368, 86 286 Z' fill='none' stroke='#ffffff' stroke-width='1.5' stroke-dasharray='5 7' opacity='.55'/>
  <ellipse cx='366' cy='256' rx='46' ry='26' fill='#dde2d2' stroke='#6f8c7c' stroke-width='1.8'/>
  <circle cx='352' cy='252' r='8' fill='#285948' opacity='.8'/><circle cx='368' cy='248' r='10' fill='#1c493a' opacity='.85'/><circle cx='382' cy='257' r='7' fill='#2d614f' opacity='.8'/>
  <text x='366' y='298' text-anchor='middle' font-family='Manrope,sans-serif' font-size='12' font-weight='700' fill='#164740'>Willow Island</text>
  <g fill='#204c41' opacity='.45'>
   <circle cx='120' cy='62' r='10'/><circle cx='138' cy='54' r='13'/><circle cx='158' cy='60' r='9'/>
   <circle cx='594' cy='52' r='11'/><circle cx='616' cy='60' r='14'/><circle cx='638' cy='50' r='9'/>
   <circle cx='116' cy='468' r='12'/><circle cx='140' cy='474' r='9'/><circle cx='584' cy='466' r='11'/>
  </g>
  <g class='map-routes' fill='none' stroke-linecap='round' stroke-linejoin='round'>
   <path class='map-route".$is('kayaking-for-beginners')."' data-route='kayaking-for-beginners' d='M238 82 C194 114, 140 132, 118 184 C104 218, 134 246, 174 222 C206 202, 224 142, 238 82' stroke='#d96330' stroke-width='4.5'/>
   <path class='map-route".$is('alder-trail')."' data-route='alder-trail' d='M238 82 C172 132, 92 214, 92 318 C92 386, 166 426, 232 396 C264 380, 254 270, 238 82' stroke='#0d332d' stroke-width='4' stroke-dasharray='9 7'/>
   <path class='map-route".$is('tandem')."' data-route='tandem' d='M238 82 C264 144, 304 198, 344 234 C382 224, 412 184, 362 140 C318 104, 274 96, 238 82' stroke='#1f6f68' stroke-width='4'/>
   <path class='map-route".$is('sunset-boat-tour')."' data-route='sunset-boat-tour' d='M654 278 C584 268, 514 298, 456 336 C428 354, 464 398, 542 388 C606 378, 636 334, 654 278' stroke='#b8481b' stroke-width='4.5'/>
   <path class='map-route".$is('sunrise-paddle')."' data-route='sunrise-paddle' d='M654 278 C640 206, 598 134, 522 118 C452 104, 414 148, 466 196 C524 248, 592 254, 654 278' stroke='#2c5d78' stroke-width='4' stroke-dasharray='7 6'/>
  </g>
  <g class='map-landmarks' font-family='Manrope,sans-serif' font-size='12' font-weight='700' fill='#0d332d'>
   <text x='114' y='168' opacity='.8'>Sheltered Bay</text>
   <text x='108' y='354' opacity='.8'>Alder Channel</text>
   <text x='192' y='422' opacity='.8'>Pebble Beach</text>
   <text x='518' y='152' opacity='.8'>Mist Cove</text>
   <text x='468' y='366' opacity='.8'>Golden Reed Beds</text>
  </g>
  <g class='map-piers'>
   <circle cx='238' cy='82' r='10' fill='#0d332d' stroke='#f5f2ea' stroke-width='3'/>
   <rect x='254' y='64' width='94' height='26' rx='13' fill='#0d332d'/>
   <text x='301' y='81' text-anchor='middle' font-family='Manrope,sans-serif' font-size='12' font-weight='700' fill='#f5f2ea'>Arin Pier</text>
   <circle cx='654' cy='278' r='10' fill='#b8481b' stroke='#f5f2ea' stroke-width='3'/>
   <rect x='552' y='288' width='94' height='26' rx='13' fill='#b8481b'/>
   <text x='599' y='305' text-anchor='middle' font-family='Manrope,sans-serif' font-size='12' font-weight='700' fill='#ffffff'>Reed Pier</text>
  </g>
  <g transform='translate(686 68)' stroke='#0d332d' stroke-width='1.5' fill='none' opacity='.75'>
   <circle cx='0' cy='0' r='22' fill='#f5f2ea' stroke='#0d332d' stroke-opacity='.25'/>
   <path d='M0 -15 L4 0 L0 15 L-4 0 Z' fill='#0d332d'/>
   <text x='0' y='-26' text-anchor='middle' font-family='Manrope,sans-serif' font-size='11' font-weight='800' fill='#0d332d' stroke='none'>N</text>
  </g>
 </svg>";
}

$tours=require __DIR__.'/tours.php';
$cards=$rows=$map_cards='';
$idx=0;
foreach($tours as $slug=>[$name,$time,$duration,$price,$pics,$story,$d]){
 $idx++;
 $cards.="<a class='trip' href='/$slug/' data-reveal>
  <div class='trip-media'>".photo_mal($pics[0],$idx<=2?'(max-width:720px) 92vw, 46vw':'(max-width:720px) 92vw, 30vw')."<span class='badge'>{$d['difficulty']}</span></div>
  <div class='trip-body'>
   <div class='trip-meta'><span>$time · $duration · {$d['pier']}</span><strong>€$price / person</strong></div>
   <h3>$name ↗</h3>
   <p>{$d['tagline']}</p>
  </div>
 </a>";

 $rows.="<tr><td><a href='/$slug/'>$name ↗</a></td><td>{$d['difficulty']}</td><td>$time</td><td>$duration</td><td><strong>€$price</strong> / person</td></tr>";

 $active_cls=$idx===1?' is-active':'';
 $map_cards.="<button type='button' class='route-step$active_cls' data-route-btn='$slug' aria-pressed='".($idx===1?'true':'false')."'>
  <span class='route-num'>0$idx</span>
  <span class='route-info'>
   <strong>$name</strong>
   <small>$time · $duration · {$d['distance']} · {$d['pier']} · €$price</small>
   <span class='route-desc'>{$d['tagline']}</span>
  </span>
 </button>";

 $inc_li=implode('',array_map(fn($x)=>"<li>$x</li>",$d['included']));
 $bring_li=implode('',array_map(fn($x)=>"<li>$x</li>",$d['bring']));
 $slot_pills=implode('',array_map(fn($s)=>"<span class='slot-pill'>$s</span>",$d['slots']));
 $slot_opts=implode('',array_map(fn($s)=>"<option value='$s'>$s</option>",$d['slots']));
 $stops_html='';
 foreach($d['stops'] as $si=>[$st_time,$st_title,$st_desc]){
  $stops_html.="<li class='stop-item'><span class='stop-time'>$st_time</span><div><strong>$st_title</strong><p>$st_desc</p></div></li>";
 }

 $related='';
 $rc=0;
 foreach($tours as $rslug=>[$rname,$rtime,$rdur,$rprice,$rpics,$rstory,$rd]){
  if($rslug===$slug || $rc>=3)continue;
  $rc++;
  $related.="<a class='trip trip-compact' href='/$rslug/'><div class='trip-media'>".photo_mal($rpics[0],'(max-width:720px) 92vw, 30vw')."<span class='badge'>{$rd['difficulty']}</span></div><div class='trip-body'><div class='trip-meta'><span>$rtime · $rdur</span><strong>€$rprice</strong></div><h3>$rname ↗</h3></div></a>";
 }

 $src='/wp-content/plugins/mal/assets/'.$pics[0];
 $min_date=date('Y-m-d',strtotime('+1 day'));

 publish_mal($slug,$name,"$name on Lake Arin. Departure at $time · $duration · €$price per person. Explore the route, included gear, weather policy and book online.",
  "<section class='section tour-hero'><div class='container'>
   <nav class='crumbs' aria-label='Breadcrumb'><a href='/'>Home</a><span>/</span><a href='/#tours'>Tours</a><span>/</span><span aria-current='page'>$name</span></nav>
   <div class='split tour-split'>
    <div class='tour-intro'>
     <div class='badge-row'><span class='badge'>{$d['difficulty']}</span><span class='badge badge-soft'>{$d['pier']}</span></div>
     <h1>$name</h1>
     <p class='lead'>$story</p>
     <dl class='spec-grid'>
      <div><dt>Departure</dt><dd>$time</dd></div>
      <div><dt>Duration</dt><dd>$duration</dd></div>
      <div><dt>Distance</dt><dd>{$d['distance']}</dd></div>
      <div><dt>Price</dt><dd><strong>€$price</strong> / person</dd></div>
      <div><dt>Minimum age</dt><dd>{$d['min_age']}</dd></div>
      <div><dt>Group size</dt><dd>1–8 guests</dd></div>
     </dl>
     <div class='cta-row'>
      <a class='cta' href='/contact/?tour=$slug'>Request a booking ↗</a>
      <a class='btn-ghost' href='#estimate'>Calculate total ↓</a>
     </div>
    </div>
    <div class='tour-hero-media'>".photo_mal($pics[0],'(max-width:960px) 92vw, 46vw',true)."</div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt'><div class='container'>
   <div class='route-detail-grid'>
    <div>
     <span class='eyebrow'>The Route · {$d['distance']}</span>
     <h2>How the trip unfolds</h2>
     <p class='muted-copy'>Craft: <strong>{$d['craft']}</strong>. Every departure begins with a calm shore briefing and moves at the pace of the group.</p>
     <ol class='stop-list'>$stops_html</ol>
    </div>
    <div class='map-frame'>".lake_map_svg($slug)."</div>
   </div>
  </div></section><!--split-->
  <section class='section'><div class='container'>
   <div class='check-grid'>
    <div class='check-card'>
     <span class='eyebrow'>Included in €$price</span>
     <h2>What we provide</h2>
     <ul class='check-list'>$inc_li</ul>
    </div>
    <div class='check-card'>
     <span class='eyebrow'>Your day bag</span>
     <h2>What to bring</h2>
     <ul class='check-list check-list-soft'>$bring_li</ul>
    </div>
    <div class='check-card check-card-dark'>
     <span class='eyebrow eyebrow-light'>Slots &amp; Weather</span>
     <h2>Available times &amp; rain policy</h2>
     <div class='slot-row'>$slot_pills</div>
     <p>{$d['weather']}</p>
     <a class='inline-link-light' href='/about/#safety'>Read our full safety briefing ↗</a>
    </div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt' id='estimate'><div class='container'>
   <div class='estimator-card' data-estimator data-slug='$slug' data-price='$price' data-pier='{$d['pier']}'>
    <div>
     <span class='eyebrow'>Instant Estimate</span>
     <h2>Plan your $name booking</h2>
     <p class='muted-copy'>Choose your date, slot and group size to see the exact total before sending your booking request.</p>
    </div>
    <div class='estimator-controls'>
     <label>Preferred date<input type='date' data-est-date min='$min_date'></label>
     <label>Departure time<select data-est-time>$slot_opts</select></label>
     <label>Guests (1–8)<input type='number' data-est-count min='1' max='8' value='2'></label>
     <div class='estimator-total'>
      <span>Estimated total</span>
      <strong data-est-total>€".($price*2)."</strong>
      <small data-est-breakdown>2 guests × €$price · pay at {$d['pier']}</small>
     </div>
     <a class='cta' data-est-go href='/contact/?tour=$slug&amp;count=2&amp;pier=".rawurlencode($d['pier'])."'>Continue to booking request ↗</a>
    </div>
   </div>
  </div></section><!--split-->
  <section class='section'><div class='container'>
   <div class='section-head'><div><span class='eyebrow'>On Lake Arin</span><h2>Along the way</h2></div><a class='text-link' href='/gallery/'>Full gallery ↗</a></div>
   ".album_mal($pics)."
  </div></section><!--split-->
  <section class='section section-alt'><div class='container'>
   <div class='section-head'><div><span class='eyebrow'>Route Preview</span><h2>Photo slideshow</h2></div><span class='muted-copy'>Silent lake sequence · {$d['pier']}</span></div>
   <div class='video-shell'><video controls playsinline preload='none' poster='$src.webp' src='$src.mp4' aria-label='Silent slideshow, $name'></video></div>
  </div></section><!--split-->
  <section class='section'><div class='container'>
   <div class='section-head'><div><span class='eyebrow'>More Routes</span><h2>Other ways to paddle Lake Arin</h2></div><a class='text-link' href='/prices/'>Compare all prices ↗</a></div>
   <div class='trips trips-three'>$related</div>
  </div></section>"
 );
}

$sunrise=$tours['sunrise-paddle'];

publish_mal('home','Guided boat and kayak tours on Lake Arin','Choose from five guided tours on Lake Arin, from a sunrise paddle to a sunset boat ride. Groups of up to eight, from €13 per person.',
 "<section class='hero'>
   <div class='hero-media'>
    <picture>
     <source media='(max-width: 720px)' srcset='/wp-content/plugins/mal/assets/hero-mobile.webp' width='680' height='906'>
     <img class='hero-poster' src='/wp-content/plugins/mal/assets/hero-desktop.webp' width='1440' height='864' alt='Red kayak gliding across mirror-calm water on Lake Arin' fetchpriority='high' decoding='async'>
    </picture>
    <video class='hero-video' autoplay muted loop playsinline preload='none' data-loop='/wp-content/plugins/mal/assets/hero-loop.mp4' aria-hidden='true'></video>
    <div class='hero-scrim'></div>
   </div>
   <div class='container hero-content'>
    <span class='hero-eyebrow'>Lake Arin · May – September · Arin Pier &amp; Reed Pier</span>
    <h1 class='hero-title'>Quiet mornings<br><em>on Lake Arin.</em></h1>
    <p class='hero-lead'>Guided kayak and wooden boat tours for small groups of up to eight. Calm sheltered routes, local guides and all equipment included.</p>
    <div class='cta-row'>
     <a class='cta' href='/contact/'>Book a tour ↗</a>
     <a class='cta ghost-light' href='#tours'>Explore 5 routes ↓</a>
    </div>
   </div>
   <div class='hero-strip'>
    <div class='container hero-facts'>
     <div><strong>Max 8 guests</strong><span>Small calm groups</span></div>
     <div><strong>From €13 / person</strong><span>All gear included</span></div>
     <div><strong>Beginner ready</strong><span>15-min pier briefing</span></div>
     <div><strong>2 quiet piers</strong><span>Arin &amp; Reed launches</span></div>
    </div>
   </div>
  </section><!--split-->
  <section class='section section-alt' id='featured'><div class='container'>
   <div class='spotlight-grid'>
    <div class='spotlight-media' data-parallax>".photo_mal(13,'(max-width:960px) 92vw, 48vw')."<span class='badge badge-accent'>Tour of the day</span></div>
    <div class='spotlight-body' data-reveal>
     <span class='eyebrow'>Featured Departure · 06:00</span>
     <h2>Sunrise Paddle across Mist Cove</h2>
     <p class='lead'>{$sunrise[5]}</p>
     <dl class='mini-specs'>
      <div><dt>Duration</dt><dd>{$sunrise[2]}</dd></div>
      <div><dt>Difficulty</dt><dd>{$sunrise[6]['difficulty']}</dd></div>
      <div><dt>Pier</dt><dd>{$sunrise[6]['pier']}</dd></div>
      <div><dt>Price</dt><dd><strong>€{$sunrise[3]}</strong> / person</dd></div>
     </dl>
     <div class='cta-row'>
      <a class='cta' href='/contact/?tour=sunrise-paddle'>Reserve Sunrise Paddle ↗</a>
      <a class='text-link' href='/sunrise-paddle/'>Full itinerary ↗</a>
     </div>
    </div>
   </div>
  </div></section><!--split-->
  <section class='section' id='tours'><div class='container'>
   <div class='section-head heading'>
    <div><span class='eyebrow'>Five Guided Routes</span><h2>Five ways to see the lake</h2></div>
    <a class='text-link' href='/prices/'>Compare all prices ↗</a>
   </div>
   <div class='trips'>$cards</div>
  </div></section><!--split-->
  <section class='section section-dark' id='why-us'><div class='container'>
   <div class='why-head'>
    <div>
     <span class='eyebrow eyebrow-light'>Why paddle with Malivâsla</span>
     <h2>Unrushed adventure,<br>built for beginners too.</h2>
    </div>
    <p class='dark-lead'>Whether it is your first time holding a double paddle or your fiftieth dawn on the water, every departure follows the slowest boat — never a stopwatch.</p>
   </div>
   <div class='pillar-grid'>
    <article class='pillar-card' data-reveal>
     <span class='pillar-num'>01</span>
     <h3>Safety &amp; shore coaching</h3>
     <p>Every kayak tour starts with a calm 15-minute briefing in knee-deep water. Guides carry marine first-aid kits, tow lines and monitor wind gusts before launch.</p>
    </article>
    <article class='pillar-card' data-reveal>
     <span class='pillar-num'>02</span>
     <h3>Every piece of gear included</h3>
     <p>Fitted EN ISO 12402 buoyancy aids, lightweight paddles, 10 L waterproof dry bags and blankets on evening boats are waiting for you at the pier.</p>
    </article>
    <article class='pillar-card' data-reveal>
     <span class='pillar-num'>03</span>
     <h3>Local guides who know every cove</h3>
     <p>Andrei, Mara and Radu know where herons nest, which alder bend stays glassy in a south breeze, and where to land for hot wild-thyme tea.</p>
    </article>
   </div>
   <div class='stat-strip'>
    <div><strong>8 max</strong><span>Guests per guide</span></div>
    <div><strong>15 min</strong><span>Pre-launch briefing</span></div>
    <div><strong>5 routes</strong><span>1 hr to 2 hr 30 min</span></div>
    <div><strong>€0 fee</strong><span>Weather rescheduling</span></div>
   </div>
  </div></section><!--split-->
  <section class='section map-story' id='lake-map'><div class='container'>
   <div class='section-head'>
    <div><span class='eyebrow'>Illustrated Lake Map</span><h2>Follow all five routes on Lake Arin</h2></div>
    <p class='muted-copy'>Scroll or select a route to trace its shoreline path, distance and launch pier.</p>
   </div>
   <div class='map-story-grid'>
    <div class='map-canvas'>".lake_map_svg('kayaking-for-beginners')."</div>
    <div class='route-steps' role='group' aria-label='Lake Arin routes'>$map_cards</div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt' id='season'><div class='container'>
   <div class='section-head'>
    <div><span class='eyebrow'>Season &amp; Conditions</span><h2>Best months, light &amp; weather policy</h2></div>
    <a class='text-link' href='/about/#safety'>Safety &amp; gear guide ↗</a>
   </div>
   <div class='season-grid'>
    <article class='season-card' data-reveal>
     <span class='season-tag'>May – June</span>
     <h3>Misty mornings &amp; nesting birds</h3>
     <p>Cool air over warming water creates glass-still dawns. Alder roots are lush green and migratory herons fish along the western shore.</p>
     <small>Water 16–20 °C · Calmest before 11:00</small>
    </article>
    <article class='season-card' data-reveal>
     <span class='season-tag'>July – August</span>
     <h3>Warm coves &amp; long golden evenings</h3>
     <p>Long daylight lets the 18:30 Sunset Boat Tour linger mid-lake until 20:00. Pebble beach pauses are warm enough for wading and swimming.</p>
     <small>Water 21–24 °C · Ideal for families &amp; tandem</small>
    </article>
    <article class='season-card' data-reveal>
     <span class='season-tag'>September</span>
     <h3>Amber reeds &amp; uncrowded bays</h3>
     <p>Soft low sun lights up the eastern reed beds all afternoon. Bring a wool jumper for post-paddle tea on the shore.</p>
     <small>Water 18–20 °C · Crisp photography light</small>
    </article>
   </div>
   <div class='weather-banner'>
    <div><strong>Fair-weather guarantee:</strong> If winds exceed 20 km/h or storms approach Lake Arin, we notify you at least 2 hours ahead and reschedule at no cost.</div>
    <a class='text-link' href='/faq/'>Weather FAQ ↗</a>
   </div>
  </div></section><!--split-->
  <section class='section' id='reviews-preview'><div class='container'>
   <div class='section-head'>
    <div><span class='eyebrow'>Google Reviews Integration</span><h2>Verified guest reviews</h2></div>
    <a class='text-link' href='/reviews/'>Review layout details ↗</a>
   </div>
   <p class='muted-copy' style='max-width:66ch;margin-bottom:28px'>Once connected to a live Google Business Profile, real guest reviews load automatically below via the server-side Places API. These cards show the live integration structure without invented testimonials.</p>
   <div class='review-wire-grid'>
    <div class='review-wire'><span class='wire-tag'>Google Business Profile slot 01</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Verified guest</strong><p>Live review excerpt, posting date and direct attribution link to Google Maps appear here.</p></div>
    <div class='review-wire'><span class='wire-tag'>Google Business Profile slot 02</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Verified guest</strong><p>Live review excerpt, posting date and direct attribution link to Google Maps appear here.</p></div>
    <div class='review-wire'><span class='wire-tag'>Google Business Profile slot 03</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Verified guest</strong><p>Live review excerpt, posting date and direct attribution link to Google Maps appear here.</p></div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt' id='home-gallery'><div class='container'>
   <div class='section-head'>
    <div><span class='eyebrow'>From Both Piers</span><h2>Moments on Lake Arin</h2></div>
    <a class='text-link' href='/gallery/'>Browse all photos by tour ↗</a>
   </div>
   ".album_mal([7,4,9,3,0,13])."
  </div></section><!--split-->
  <section class='section'><div class='container'>
   <div class='split private-split'>
    <div class='split-media' data-parallax>".photo_mal(3,'(max-width:960px) 92vw, 46vw')."</div>
    <div data-reveal>
     <span class='eyebrow'>Private Charters · €130 Flat</span>
     <h2>The pier to yourselves</h2>
     <p class='lead'>Planning a birthday morning, family reunion or a small team outing? Reserve a guide and up to eight seats for two unhurried hours on your chosen route.</p>
     <ul class='check-list'>
      <li>Flat €130 rate for the entire group (1–8 guests)</li>
      <li>Custom start time from Arin Pier or Reed Pier</li>
      <li>Choice of single kayaks, tandems or our wooden rowing boat</li>
     </ul>
     <div class='cta-row'><a class='cta' href='/events/'>Explore private events ↗</a></div>
    </div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt' id='home-faq'><div class='container'>
   <div class='faq-layout'>
    <div>
     <span class='eyebrow'>Quick Answers</span>
     <h2>Common questions before you launch</h2>
     <p class='muted-copy'>Everything first-time paddlers ask before stepping onto Arin Pier.</p>
     <a class='text-link' href='/faq/'>See all 10 questions ↗</a>
    </div>
    <div class='faq-list'>
     <details open><summary>Can I join without any kayaking experience?</summary><p>Yes. Start with Kayaking for Beginners (10:00) or Tandem Kayaking (15:00). We begin with a 15-minute coaching session in calm shallow water beside Arin Pier.</p></details>
     <details><summary>Do I need to know how to swim?</summary><p>Comfort around water helps, and fitted buoyancy aids are worn by everyone. Non-swimmers are very welcome on our stable wooden Sunset Boat Tour where your guide rows.</p></details>
     <details><summary>What happens if rain or wind is forecast?</summary><p>Light summer rain runs normally with dry bags. If winds top 20 km/h or lightning is forecast, your guide reaches out at least 2 hours early to reschedule free of charge.</p></details>
     <details><summary>What is included in the ticket price?</summary><p>Your local guide, kayak or boat seat, paddle, fitted life jacket, 10 L waterproof dry bag, and shore briefing. Sunrise and Alder Trail also include tea or shore snacks.</p></details>
     <details><summary>How fast is booking confirmed?</summary><p>Submitting the booking form logs a reference number immediately. Our lake desk confirms pier availability and weather notes by email.</p></details>
    </div>
   </div>
  </div></section><!--split-->
  <section class='section newsletter-band' id='newsletter'><div class='container'>
   <div class='newsletter-box'>
    <div>
     <span class='eyebrow eyebrow-light'>Lake Arin Dispatch</span>
     <h2>Seasonal water notes &amp; early dawn dates</h2>
     <p>One quiet note per month between April and September: opening dates, water temperatures and extra full-moon paddles. Zero clutter.</p>
    </div>
    <form class='newsletter-form' id='newsletter-form' novalidate>
     <label class='sr-only' for='nl-email'>Email address</label>
     <input id='nl-email' type='email' required placeholder='you@example.com' autocomplete='email'>
     <button type='submit' class='cta'>Join dispatch ↗</button>
     <output aria-live='polite' class='nl-output'></output>
    </form>
   </div>
  </div></section>"
);

function page_mal($slug,$name,$intro,$body,$type='page'){
 publish_mal($slug,$name,$intro,"<section class='section inner-head'><div class='container'><article class='prose'><h1>$name</h1><p class='lead'>$intro</p>$body</article></div></section>",$type);
}

publish_mal('prices','Prices and packages','Tour prices are per person in euros (EUR). Each tour includes a guide, a life jacket and a seat in a boat or kayak.',
 "<section class='section inner-head'><div class='container'>
   <span class='eyebrow'>Transparent EUR Rates · May – September</span>
   <h1>Prices and packages</h1>
   <p class='lead' style='max-width:64ch'>Every guided tour price is per person in euros and includes your local guide, fitted buoyancy aid, paddle, dry bag and shore briefing. Pay at the pier after confirmation.</p>
   <div class='table-wrap'>
    <table class='price-table'>
     <thead><tr><th>Tour</th><th>Difficulty</th><th>Departure</th><th>Duration</th><th>Price</th></tr></thead>
     <tbody>$rows</tbody>
    </table>
   </div>
   <div class='package-grid'>
    <div class='package-card dark-card'>
     <span class='eyebrow eyebrow-light'>Best for groups of 5–8</span>
     <h2>Private group tour</h2>
     <div class='big-price'>€130 <span>flat rate · up to 8 guests</span></div>
     <p>Two private hours on Lake Arin with your own dedicated guide. Choose single kayaks, tandems or our wooden boat and set a departure time that suits your day.</p>
     <a class='cta' href='/events/'>See private package ↗</a>
    </div>
    <div class='package-card'>
     <span class='eyebrow'>Included on every booking</span>
     <h2>No hidden gear fees</h2>
     <ul class='check-list'>
      <li>Stable single, tandem kayak or cushioned wooden boat seat</li>
      <li>Fitted EN ISO 12402 buoyancy aid (adult &amp; child sizes)</li>
      <li>10 L waterproof dry bag for phones, cameras &amp; layers</li>
      <li>15-minute shore safety &amp; paddle stroke briefing</li>
      <li>Free rescheduling if winds exceed 20 km/h</li>
     </ul>
     <a class='cta dark' href='/contact/'>Request a booking ↗</a>
    </div>
   </div>
  </div></section>"
);

publish_mal('events','Private events','Spend two hours on Lake Arin with your own guide. The package costs €130 for a group of up to eight.',
 "<section class='section inner-head'><div class='container'>
   <div class='split'>
    <div>
     <span class='eyebrow'>Private Charters · €130 Flat</span>
     <h1>Private events on Lake Arin</h1>
     <p class='lead'>Reserve a pier launch exclusively for your family, birthday group or small team. Two unhurried hours with your own guide for up to eight people at €130 total.</p>
     <ul class='check-list'>
      <li>Pick any departure between 06:00 and 18:30</li>
      <li>Mix single kayaks, tandems or the wooden rowing boat</li>
      <li>Mid-route shore stop for group photos, coffee or cake</li>
     </ul>
     <div class='cta-row'><a class='cta' href='/contact/?tour=private'>Request a private date ↗</a></div>
    </div>
    <div class='tour-hero-media'>".photo_mal(3,'(max-width:960px) 92vw, 46vw',true)."</div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt'><div class='container'>
   <div class='section-head'><div><span class='eyebrow'>Occasions</span><h2>Three ways groups use the lake</h2></div></div>
   <div class='season-grid'>
    <article class='season-card'><h3>Team offsites</h3><p>Swap meeting rooms for two quiet hours in tandems or single kayaks. Everyone finishes together at Willow Island for cold drinks.</p></article>
    <article class='season-card'><h3>Birthdays &amp; family mornings</h3><p>Multi-generation friendly: grandparents ride comfortably in the wooden boat while kids and parents paddle alongside.</p></article>
    <article class='season-card'><h3>Dawn photo charters</h3><p>Early 05:45 launch from Reed Pier timed for misty golden light, heron sightings and unhurried camera stops.</p></article>
   </div>
  </div></section><!--split-->
  <section class='section'><div class='container'>
   <div class='estimator-card' data-private-quote>
    <div>
     <span class='eyebrow'>Quick Quote Builder</span>
     <h2>Build your private charter request</h2>
     <p class='muted-copy'>Choose your preferred date, pier and group size. We prefill the booking request form so you can submit in seconds.</p>
    </div>
    <div class='estimator-controls'>
     <label>Preferred date<input type='date' data-pq-date min='".date('Y-m-d',strtotime('+1 day'))."'></label>
     <label>Departure pier<select data-pq-pier><option value='Arin Pier'>Arin Pier (North shore)</option><option value='Reed Pier'>Reed Pier (East bay)</option></select></label>
     <label>Guests (1–8)<input type='number' data-pq-count min='1' max='8' value='6'></label>
     <div class='estimator-total'><span>Flat charter rate</span><strong>€130</strong><small>Up to 8 guests · 2 hours · guide &amp; gear included</small></div>
     <a class='cta' data-pq-go href='/contact/?tour=private&amp;count=6'>Continue to quote request ↗</a>
    </div>
   </div>
  </div></section>"
);

publish_mal('gallery','Photo gallery','Browse photos of kayaks, boats and quiet moments on the shore. Filter by route and open any image for a closer look.',
 "<section class='section inner-head'><div class='container'>
   <span class='eyebrow'>Lake Arin Archive</span>
   <h1>On the water and ashore</h1>
   <p class='lead' style='max-width:60ch'>Filter scenes by tour route or tap any photograph to open it full screen. Illustrative lake photography credited on <a href='/wp-content/plugins/mal/assets/credits.txt' style='text-decoration:underline'>Unsplash ↗</a>.</p>
   <div class='filter-bar' role='group' aria-label='Filter gallery by tour'>
    <button type='button' class='filter-pill is-active' data-filter='all' aria-pressed='true'>All routes (9)</button>
    <button type='button' class='filter-pill' data-filter='kayaking-for-beginners' aria-pressed='false'>Beginners</button>
    <button type='button' class='filter-pill' data-filter='alder-trail' aria-pressed='false'>Alder Trail</button>
    <button type='button' class='filter-pill' data-filter='sunset-boat-tour' aria-pressed='false'>Sunset Boat</button>
    <button type='button' class='filter-pill' data-filter='tandem' aria-pressed='false'>Tandem</button>
    <button type='button' class='filter-pill' data-filter='sunrise-paddle' aria-pressed='false'>Sunrise</button>
   </div>
   ".album_mal([7,4,2,3,5,1,13,0,9],true)."
  </div></section>"
);

publish_mal('reviews','Reviews','Google reviews will appear here once a Google Business Profile is connected.',
 "<section class='section inner-head'><div class='container'>
   <span class='eyebrow'>Google Business Profile</span>
   <h1>Guest reviews</h1>
   <p class='lead' style='max-width:64ch'>Malivâsla does not publish unverified or invented testimonials. Once connected to a live Google Business Profile via Places API, authentic guest ratings and comments render directly below.</p>
   <div class='review-box-head'>
    <h2>Example review layout</h2>
    <span class='badge badge-soft'>Awaiting live Place ID</span>
   </div>
   <div class='review-wire-grid'>
    <article class='review-wire'><span class='wire-tag'>Slot 01 · Google Attribution</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Star rating · Date posted</strong><p>Review text and a link to the original review on Google.</p></article>
    <article class='review-wire'><span class='wire-tag'>Slot 02 · Google Attribution</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Star rating · Date posted</strong><p>Verified guest notes about the guide, water pace and launch pier.</p></article>
    <article class='review-wire'><span class='wire-tag'>Slot 03 · Google Attribution</span><div class='wire-stars' aria-hidden='true'>★★★★★</div><strong>Reviewer name · Star rating · Date posted</strong><p>Direct link back to the operator listing on Google Maps.</p></article>
   </div>
   <div class='weather-banner' style='margin-top:40px'>
    <div><strong>Ready to paddle Lake Arin yourself?</strong> Choose a morning or sunset departure and meet our guides at Arin Pier.</div>
    <a class='cta' href='/contact/'>Book a tour ↗</a>
   </div>
  </div></section>"
);

publish_mal('about','About Malivâsla','One lake, five routes and two starting points. Meet the guides and read our safety and equipment standards.',
 "<section class='section inner-head'><div class='container'>
   <div class='split'>
    <div>
     <span class='eyebrow'>Our Story · Lake Arin</span>
     <h1>Small groups,<br><em>unhurried water.</em></h1>
     <p class='lead'>Malivâsla runs five guided routes from Arin Pier and Reed Pier between May and September. We cap every outing at eight guests so your guide can paddle beside anyone holding a double blade for the first time.</p>
     <p>We keep launch times staggered across the day — quiet dawn mist at 06:00, sheltered beginner loops at 10:00, shaded midday channels and silent wooden-boat sunsets at 18:30.</p>
     <a class='cta' href='/contact/'>Book with our guides ↗</a>
    </div>
    <div class='tour-hero-media'>".photo_mal(1,'(max-width:960px) 92vw, 46vw',true)."</div>
   </div>
  </div></section><!--split-->
  <section class='section section-alt' id='guides'><div class='container'>
   <div class='section-head'><div><span class='eyebrow'>The Crew</span><h2>Meet your local guides</h2></div></div>
   <div class='season-grid'>
    <article class='season-card'>
     <span class='season-tag'>Lead Guide · 9 seasons</span>
     <h3>Andrei</h3>
     <p>Flatwater kayaking instructor and wooden boat builder. Leads Sunrise Paddle and the Alder Trail with an encyclopedic eye for lakeside birds.</p>
     <small>Certified flatwater rescue &amp; first aid</small>
    </article>
    <article class='season-card'>
     <span class='season-tag'>Beginner Coach · 6 seasons</span>
     <h3>Mara</h3>
     <p>Specialises in nervous first-timers and family tandem outings. Her 15-minute shore coaching gets complete beginners turning cleanly within minutes.</p>
     <small>Certified outdoor first aid &amp; youth coach</small>
    </article>
    <article class='season-card'>
     <span class='season-tag'>Boat Oarsman · 7 seasons</span>
     <h3>Radu</h3>
     <p>Steers our hand-built evening rowing boat on the Sunset Boat Tour, timing every mid-lake drift for golden light over the reed beds.</p>
     <small>Lake navigation &amp; water safety certified</small>
    </article>
   </div>
  </div></section><!--split-->
  <section class='section section-dark' id='safety'><div class='container'>
   <div class='why-head'>
    <div><span class='eyebrow eyebrow-light'>Safety &amp; Equipment</span><h2>How we keep every launch calm and safe</h2></div>
    <p class='dark-lead'>Lake Arin is sheltered and free of motorised jet traffic, and we add clear equipment, briefing and wind rules before a single paddle touches the water.</p>
   </div>
   <div class='pillar-grid'>
    <article class='pillar-card'>
     <span class='pillar-num'>01</span>
     <h3>Certified buoyancy &amp; stable craft</h3>
     <p>Every guest wears an EN ISO 12402 buoyancy aid fitted at the pier. Wide sit-on-top kayaks for beginners and a high-freeboard wooden boat for evening rides resist tipping.</p>
    </article>
    <article class='pillar-card'>
     <span class='pillar-num'>02</span>
     <h3>15-minute shore &amp; pier briefing</h3>
     <p>Before leaving the bay we practise grip width, forward stroke, sweep turns, stopping and calm re-entry signals. No group departs until everyone feels relaxed.</p>
    </article>
    <article class='pillar-card'>
     <span class='pillar-num'>03</span>
     <h3>Wind ceiling &amp; rescue kit</h3>
     <p>We cancel or reschedule free of charge above 20 km/h winds or when lightning is within 25 km. Every guide carries a tow line, throw bag, whistle and waterproof first-aid kit.</p>
    </article>
   </div>
  </div></section><!--split-->
  <section class='section section-alt'><div class='container'>
   <div class='weather-banner' style='margin-top:0'>
    <div><strong>Ready to step onto Lake Arin?</strong> Pick a guided morning or sunset departure and meet Andrei, Mara or Radu at the pier.</div>
    <a class='cta' href='/contact/'>Book a tour ↗</a>
   </div>
  </div></section>"
);

publish_mal('faq','Frequently asked questions','Find out which tour to choose, what to bring to the pier and what happens after you send a booking request.',
 "<section class='section inner-head'><div class='container'>
   <span class='eyebrow'>Help &amp; Practicalities</span>
   <h1>Frequently asked questions</h1>
   <p class='lead' style='max-width:62ch'>Clear answers about choosing the right route, packing for the lake, children ages, weather changes and booking requests.</p>
   <div class='faq-groups'>
    <div>
     <h2>Choosing a tour</h2>
     <div class='faq-list'>
      <details open><summary>Can I join without experience?</summary><p>Yes. Try Kayaking for Beginners (10:00, €13) or Tandem Kayaking (15:00, €15). We start with simple balance and turning exercises beside Arin Pier.</p></details>
      <details><summary>Which tour works best with children?</summary><p>Children aged 4+ can join the Sunset Boat Tour with zero paddling required. Ages 6+ can share a tandem kayak with an adult, and ages 8+ can try a single beginner kayak.</p></details>
      <details><summary>How fit do I need to be?</summary><p>Moderate everyday walking fitness is plenty. We keep a relaxed conversational pace and include a shore rest on every route over 90 minutes.</p></details>
     </div>
    </div>
    <div>
     <h2>Gear &amp; safety</h2>
     <div class='faq-list'>
      <details><summary>What should I bring?</summary><p>A refillable water bottle, quick-dry clothes, sun protection and a towel plus spare T-shirt to leave dry at the pier. We provide life jackets, paddles and 10 L dry bags.</p></details>
      <details><summary>Can I bring my phone or camera?</summary><p>Yes. Each kayak gets a 10 L waterproof dry bag, and our Sunset Boat carries a padded dry box. For taking photos from a kayak, add a waterproof pouch on a lanyard.</p></details>
      <details><summary>Will I get wet?</summary><p>Expect light paddle drips on your knees and forearms in a kayak. On the wooden Sunset Boat Tour you stay completely dry.</p></details>
     </div>
    </div>
    <div>
     <h2>Booking &amp; weather</h2>
     <div class='faq-list'>
      <details><summary>Does a request guarantee a place?</summary><p>Your place is reserved once our guide confirms availability by email. Submitting the form gives you an immediate reference number and no online payment is taken.</p></details>
      <details><summary>What if the weather changes?</summary><p>Light rain runs normally. If winds exceed 20 km/h or storms approach, your guide contacts you at least 2 hours before departure to reschedule at zero cost.</p></details>
      <details><summary>Where do we park at Lake Arin?</summary><p>Both Arin Pier and Reed Pier have free lakeside gravel parking 30–60 metres from the launch dock. Directions are listed on our Contact page.</p></details>
      <details><summary>Can we book a private group?</summary><p>Yes — €130 flat for up to eight guests for two private hours with your own guide. Choose Private event on the booking form.</p></details>
     </div>
    </div>
   </div>
  </div></section>"
);

publish_mal('contact','Request a booking','Choose a tour, date and departure pier on Lake Arin. Directions, parking and booking form below.',
 "<section class='section inner-head contact-intro'><div class='container'>
   <span class='eyebrow'>Book in Under a Minute · May – September</span>
   <h1>Request a booking</h1>
   <p class='lead' style='max-width:64ch'>Pick your route, date, group size and pier below. Requests are logged locally for review — use a sample email address such as <strong>group@example.com</strong>, as external email delivery is turned off in this environment.</p>
  </div></section>"
);

publish_mal('journal','Lake journal','Two practical guides to help you choose between a wooden boat or kayak and pack cleanly for your first day on Lake Arin.',
 "<section class='section inner-head'><div class='container'>
   <span class='eyebrow'>Field Notes · Lake Arin</span>
   <h1>Lake journal</h1>
   <p class='lead' style='max-width:62ch'>Practical advice from our guides on choosing the right craft, reading morning lake light and packing light for two hours on the water.</p>
   <div class='journal-grid'>
    <a class='journal-card' href='/boat-or-kayak/'>
     <div class='journal-media'>".photo_mal(9,'(max-width:720px) 92vw, 45vw')."</div>
     <div class='journal-body'>
      <span class='eyebrow'>Craft Guide · 4 min read</span>
      <h2>Boat or kayak? ↗</h2>
      <p>How to decide between sitting eye-level with the alder roots in a single kayak, paddling together in a tandem, or keeping both hands free for evening photos in our wooden boat.</p>
     </div>
    </a>
    <a class='journal-card' href='/what-to-pack/'>
     <div class='journal-media'>".photo_mal(3,'(max-width:720px) 92vw, 45vw')."</div>
     <div class='journal-body'>
      <span class='eyebrow'>Packing List · 3 min read</span>
      <h2>What to pack ↗</h2>
      <p>The two-bag rule our guides use at Arin Pier: exactly what goes into your 10 L waterproof dry bag and what waits warm and dry in your car after sunset.</p>
     </div>
    </a>
   </div>
  </div></section>"
);

publish_mal('boat-or-kayak','Boat or kayak?','For photos of evening reflections, take a wooden boat with a guide at the oars. For eye-level exploration of quiet coves, pick a single or tandem kayak.',
 "<section class='section inner-head'><div class='container'><article class='prose'>
   <nav class='crumbs' aria-label='Breadcrumb'><a href='/'>Home</a><span>/</span><a href='/journal/'>Journal</a><span>/</span><span aria-current='page'>Boat or kayak?</span></nav>
   <span class='eyebrow'>Craft Guide · 4 min read</span>
   <h1>Boat or kayak?</h1>
   <p class='lead'>The best way to see Lake Arin depends on whether you want to feel every stroke in quiet coves or sit back with both hands free for evening light.</p>
   <div class='prose-media'>".photo_mal(9,'(max-width:900px) 92vw, 820px',true)."</div>
   <h2>When a wooden boat wins</h2>
   <p>If you are travelling with young children, older relatives, or a heavy telephoto lens, choose the <a href='/sunset-boat-tour/'>Sunset Boat Tour</a>. Your guide handles the oars from Reed Pier while up to eight guests relax on cushioned benches with wool blankets and herbal tea.</p>
   <p>Because you sit slightly higher above the waterline and never drip paddle spray onto your lap, you can photograph golden reflections across the reed beds without worrying about balancing a dry bag.</p>
   <h2>Closer to the water in a kayak</h2>
   <p>In a kayak, the alder roots and lily pads sit right at eye level. You hear water ripple directly under the hull and slip into narrow bays no larger craft can enter.</p>
   <ul>
    <li><strong>First time paddling?</strong> Start with <a href='/kayaking-for-beginners/'>Kayaking for Beginners</a> at 10:00 — one unhurried hour in the sheltered northern bay.</li>
    <li><strong>Paddling as a pair?</strong> Try <a href='/tandem/'>Tandem Kayaking</a> at 15:00. The front seat sets a steady cadence while the rear paddler steers toward Willow Island.</li>
    <li><strong>Chasing quiet dawn light?</strong> Book the <a href='/sunrise-paddle/'>Sunrise Paddle</a> at 06:00 for glass-still water and hot tea on the eastern shore.</li>
   </ul>
   <div class='table-wrap'>
    <table class='price-table'>
     <thead><tr><th>Craft</th><th>Best for</th><th>Effort</th><th>Dryness</th></tr></thead>
     <tbody>
      <tr><td>Wooden rowing boat</td><td>Photos, families, zero effort</td><td>None (guide rows)</td><td>Completely dry</td></tr>
      <tr><td>Single beginner kayak</td><td>First-timers &amp; solo calm</td><td>Light</td><td>Light paddle drips</td></tr>
      <tr><td>Tandem kayak</td><td>Couples &amp; parent + child</td><td>Light–Shared</td><td>Light paddle drips</td></tr>
     </tbody>
    </table>
   </div>
   <div class='cta-row' style='margin-top:32px'><a class='cta' href='/contact/'>Book your route ↗</a><a class='text-link' href='/tandem/'>Explore tandem kayaking ↗</a></div>
  </article></div></section>",'post'
);

publish_mal('what-to-pack','What to pack','At the pier, separate what you take on Lake Arin from what stays warm and dry ashore. A simple two-bag packing checklist from our guides.',
 "<section class='section inner-head'><div class='container'><article class='prose'>
   <nav class='crumbs' aria-label='Breadcrumb'><a href='/'>Home</a><span>/</span><a href='/journal/'>Journal</a><span>/</span><span aria-current='page'>What to pack</span></nav>
   <span class='eyebrow'>Packing Checklist · 3 min read</span>
   <h1>What to pack for Lake Arin</h1>
   <p class='lead'>Good packing makes the difference between fidgeting at the pier and stepping straight into calm water. Our guides swear by a simple two-bag split.</p>
   <div class='prose-media'>".photo_mal(3,'(max-width:900px) 92vw, 820px',true)."</div>
   <h2>Bag 1 · In your 10 L dry bag (provided by us)</h2>
   <p>Keep only essentials inside the kayak so your legs stay comfortable and nothing rolls underfoot:</p>
   <ul>
    <li><strong>Water bottle (0.5–1 L):</strong> Lake breezes hide how fast sun dehydrates you.</li>
    <li><strong>Waterproof phone pouch on a lanyard:</strong> Test the seal at home with a tissue inside and check that your camera lens clears the plastic.</li>
    <li><strong>Sunscreen, lip balm &amp; sunglasses strap:</strong> Water reflects UV from below as well as above.</li>
    <li><strong>Light wind shell:</strong> Essential for the 06:00 <a href='/sunrise-paddle/'>Sunrise Paddle</a> or breezy September afternoons.</li>
   </ul>
   <h2>Bag 2 · Waiting dry back on shore</h2>
   <p>Leave a small tote in your car or in our locked pier shed so stepping off the water feels effortless:</p>
   <ul>
    <li>A compact microfibre towel for hands and ankles</li>
    <li>Dry T-shirt and clean pair of socks</li>
    <li>A warm wool jumper or fleece after the <a href='/sunset-boat-tour/'>Sunset Boat Tour</a></li>
   </ul>
   <h2>What you can leave at home</h2>
   <p>We provide fitted life jackets in adult and children sizes, lightweight paddles, waterproof dry bags, and shore snacks or tea on longer routes. Avoid heavy cotton jeans or loose flip-flops — water sandals or old trainers work best at the launch ramp.</p>
   <div class='cta-row' style='margin-top:32px'><a class='cta' href='/contact/'>Request a booking ↗</a><a class='text-link' href='/about/#safety'>See included safety gear ↗</a></div>
  </article></div></section>",'post'
);

publish_mal('privacy','Privacy','WordPress temporarily stores your email address and trip details when you submit a booking request. Learn how cookie consent controls optional Google measurement.',
 "<section class='section inner-head'><div class='container'><article class='prose'>
   <span class='eyebrow'>Data &amp; Cookies</span>
   <h1>Privacy &amp; cookie policy</h1>
   <p class='lead'>We collect only the trip details needed to respond to your booking request, and we never load Google Analytics or Ads tags until you explicitly accept optional cookies.</p>
   <h2>Booking requests</h2>
   <p>When you submit the booking request form on <a href='/contact/'>/contact/</a>, WordPress stores your chosen tour, date, guest count, departure pier, email address and optional notes privately under Booking requests. Requests and local email notifications are cleared when the local instance restarts, and no external email is sent.</p>
   <h2>Cookie preferences &amp; analytics</h2>
   <p>Your consent choice is saved only in this browser until you change it or clear site data. If you select <strong>Accept</strong>, Google Analytics and Google Ads tags can measure visits and booking-request conversions. If you select <strong>Decline</strong> — or before you make any choice — zero third-party measurement scripts load.</p>
   <p>You can update or withdraw consent at any time using the <strong>Cookie preferences</strong> button in the footer below.</p>
  </article></div></section>"
);

@file_put_contents(ABSPATH.'robots.txt',"User-agent: *\nAllow: /\nSitemap: ".home_url('/wp-sitemap.xml')."\n");
flush_rewrite_rules(false);
