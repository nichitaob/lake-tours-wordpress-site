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
 $id=wp_insert_post(['post_type'=>$type,'post_name'=>$slug,'post_title'=>$title,'post_excerpt'=>$description,'post_status'=>'publish','comment_status'=>'closed'],true);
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
function photo_mal($n){
 $alt=[0=>'Orange kayak on the lake',1=>'Two yellow paddles by the forest',2=>'View towards the horizon from a boat',3=>'Two kayaks setting out',4=>'Paddler near the shaded shore',5=>'Kayaker taking a break',7=>'Red kayak in a wooded bay',9=>'Boat in the evening light',13=>'Paddler in low sunlight'];
 return "<img loading='lazy' src='/wp-content/plugins/mal/assets/$n.webp' alt='$alt[$n]'>";
}
function album_mal($images){
 $out='<div class="album">';
 foreach($images as $n)$out.='<button type="button" class="zoom">'.photo_mal($n).'</button>';
 return $out.'</div>';
}
$tours=require __DIR__.'/tours.php';
$cards=$rows='';
foreach($tours as $slug=>[$name,$time,$duration,$price,$pics,$story]){
 $info="$time · $duration · €$price per person";
 $cards.="<a class='trip' href='/$slug/'>".photo_mal($pics[0])."<h3>$name ↗</h3>$info</a>";
 $rows.="<tr><td><a href='/$slug/'>$name ↗</a></td><td>$duration</td><td>€$price</td></tr>";
 $src='/wp-content/plugins/mal/assets/'.$pics[0];
 publish_mal($slug,$name,"$name on Lake Arin. Departure at $time · $duration · €$price per person. Explore the route, see photos and request a booking.",
 "<div class='split'><div><h1>$name</h1><b>$info</b><p>$story</p><p>Groups of 1–8. Your guide, life jacket and equipment are included.</p><a class='cta' href='/contact/?tour=$slug'>Request a booking ↗</a></div>".photo_mal($pics[0])."</div><!--split--><h2>Along the way</h2>".album_mal($pics)."<!--split--><h2>Photo slideshow</h2><video controls playsinline preload='none' poster='$src.webp' src='$src.mp4' aria-label='Silent slideshow, $name'></video>");
}
publish_mal('home','Guided boat and kayak tours on Lake Arin','Choose from five guided tours on Lake Arin, from a sunrise paddle to a sunset boat ride. Groups of up to eight, from €13 per person.',
"<section class='hero'><div><h1>Lake Arin,<br><em>at your pace.</em></h1><p>Explore the lake by boat or kayak with a local guide and a group of up to eight.</p><a class='cta' href='#tours'>Explore tours ↓</a></div></section><!--split--><div class='heading' id='tours'><h2>Five ways to see the lake</h2><a href='/prices/'>All prices ↗</a></div><div class='trips'>$cards</div><!--split--><div class='split'>".photo_mal(3)."<div><h2>The pier to yourselves</h2><p>Planning a birthday or a team outing? Pick a time and route with your guide.</p><a class='cta' href='/events/'>Private events ↗</a></div></div>");
function page_mal($slug,$name,$intro,$body,$type='page'){
 publish_mal($slug,$name,$intro,"<article><h1>$name</h1><p>$intro</p>$body</article>",$type);
}
page_mal('prices','Prices and packages','Tour prices are per person in euros (EUR). Each tour includes a guide, a life jacket and a seat in a boat or kayak.',"<table><thead><tr><th>Tour</th><th>Duration</th><th>Price</th></tr></thead>$rows</table><h2>Private group tour</h2><p>Two hours with your own guide for up to eight people. €130 for the whole group.</p><a class='cta' href='/events/'>See package ↗</a>");
page_mal('events','Private events','Spend two hours on Lake Arin with your own guide. The package costs €130 for a group of up to eight.',photo_mal(3).'<h2>Your day on the lake</h2><p>Meet us at your chosen pier. We’ll hand out kayaks, practise together and stop halfway for a group photo. We’ll agree on a start time by email.</p><a class="cta" href="/contact/?tour=private">Request a date ↗</a>');
publish_mal('gallery','Photo gallery','Browse photos of kayaks, boats and quiet moments on the shore. Open any image for a closer look.','<h1>On the water and ashore</h1>'.album_mal([7,4,2,3,5,1,13,0,9]).'<p>Illustrative images from <a href="/wp-content/plugins/mal/assets/credits.txt">Unsplash ↗</a></p>');
page_mal('reviews','Reviews','Google reviews will appear here once a Google Business Profile is connected.','<h2>Example review layout</h2><p>Reviewer name · Star rating · Date posted</p><p>Review text and a link to the original review on Google.</p>');
page_mal('about','About Malivâsla','One lake, five routes and two starting points. We set out from Arin Pier and Reed Pier from May to September.',photo_mal(1).'<h2>Why just eight?</h2><p>In a small group, the guide can paddle alongside anyone trying kayaking for the first time. The slowest kayak sets the pace for everyone.</p>');
page_mal('faq','Frequently asked questions','Find out which tour to choose, what to bring to the pier and what happens after you send a booking request.',
 '<details><summary>Can I join without experience?</summary>Try Kayaking for Beginners. We start with a few exercises by the pier.</details><details><summary>What should I bring?</summary>Water and a change of clothes. We provide life jackets and paddles.</details><details><summary>What if the weather changes?</summary>Your guide will contact you to reschedule.</details><details><summary>Does a request guarantee a place?</summary>Your place is reserved only once you receive confirmation by email.</details>');
page_mal('contact','Request a booking','Choose a tour, date and departure pier. A request does not guarantee a place.','<p>Use a sample email address. Email delivery is disabled.</p>');
page_mal('journal','Lake journal','Two short reads to help you choose a boat or kayak and pack for your first day on the lake.',
 '<h2><a href="/boat-or-kayak/">Boat or kayak? ↗</a></h2><h2><a href="/what-to-pack/">What to pack ↗</a></h2>');
page_mal('boat-or-kayak','Boat or kayak?','For photos of evening reflections, take a boat with a guide at the oars. You’ll have both hands free for your camera.',photo_mal(9).'<h2>Closer to the water</h2><p>In a kayak, the alder roots are at eye level. Start with the 10:00 tour. An hour gives you time to practise turns and reach the clearing on the shore.</p><p>Travelling as a pair? Try a tandem kayak. Agree on a pace before your first stroke.</p><a href="/tandem/">Explore tandem kayaking ↗</a>','post');
page_mal('what-to-pack','What to pack','At the pier, separate what you’ll take on the lake from what you want to keep dry for your return.',photo_mal(3).'<h2>In the kayak</h2><p>Bring a water bottle and a waterproof phone case. Try sealing the case at home and check that you can take photos through it.</p><h2>Back on shore</h2><p>Pack a towel, a T-shirt and a pair of socks in a separate bag. After a sunset tour, you’ll be glad of a warm jumper too.</p>','post');
page_mal('privacy','Privacy','WordPress temporarily stores your email address and trip details when you submit a booking request.',
 '<p>Requests and email notifications are stored locally and cleared when the server restarts. No email is sent.</p><h2>Cookie preferences</h2><p>Your choice stays in this browser until you change it or clear local data. Google Analytics and Google Ads can use cookies to measure visits and booking requests with your permission. Tracking is currently disabled. You can change your choice in the footer.</p>');
flush_rewrite_rules(false);
