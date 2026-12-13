<?php
defined('ABSPATH') || exit;

add_action('init',function(){
 if(defined('ABSPATH') && !is_file(ABSPATH.'robots.txt')){
  @file_put_contents(ABSPATH.'robots.txt',"User-agent: *\nAllow: /\nSitemap: ".home_url('/wp-sitemap.xml')."\n");
 }
 register_post_type('mal_request',[
  'label'=>'Booking requests',
  'public'=>false,
  'show_ui'=>true,
  'menu_icon'=>'dashicons-calendar-alt',
  'supports'=>['title','editor']
 ]);
 remove_action('wp_head','print_emoji_detection_script',7);
 remove_action('wp_print_styles','print_emoji_styles');
 remove_action('wp_head','wp_oembed_add_discovery_links');
 remove_action('wp_head','rsd_link');
 remove_action('wp_head','wlwmanifest_link');
});

add_action('template_redirect',function(){
 $path=wp_parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
 $map=json_decode(file_get_contents(__DIR__.'/redirects.json'),true);
 if(isset($map[$path])){
  wp_safe_redirect(home_url($map[$path]),301);
  exit;
 }
 if($path==='/robots.txt'){
  status_header(200);
  header('Content-Type: text/plain; charset=utf-8');
  echo "User-agent: *\nAllow: /\nSitemap: ".home_url('/wp-sitemap.xml')."\n";
  exit;
 }
 if($path==='/wp-sitemap.xml'){
  status_header(200);
  header('Content-Type: application/xml; charset=utf-8');
  echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
  foreach(get_posts(['post_type'=>['page','post'],'numberposts'=>-1,'meta_key'=>'_elementor_edit_mode']) as $page)
   echo '<url><loc>'.esc_xml(get_permalink($page)).'</loc></url>';
  echo '</urlset>';
  exit;
 }
 if(is_page('contact') && $_SERVER['REQUEST_METHOD']==='POST')mal_submit();
 if($_SERVER['REQUEST_METHOD']==='GET' && empty($_GET) && !is_user_logged_in() && !is_admin() && !is_page('contact') && is_singular(['page','post'])){
  $ver=filemtime(__FILE__).'-'.filemtime(__DIR__.'/site.css').'-'.filemtime(__DIR__.'/layout.php');
  $ckey='mal_pc_'.md5($path.'|'.$ver);
  $cached=get_transient($ckey);
  if(is_string($cached) && strlen($cached)>1000){
   status_header(200);
   header('Content-Type: text/html; charset=utf-8');
   echo $cached;
   exit;
  }
  ob_start(function($html)use($ckey){
   if(strlen($html)>1000 && strpos($html,'</html>')!==false)set_transient($ckey,$html,300);
   return $html;
  });
 }
},0);

add_filter('template_include',function($path){
 return is_singular(['page','post']) && get_post_meta(get_queried_object_id(),'_elementor_edit_mode',true) ? __DIR__.'/layout.php' : $path;
},99);

add_filter('pre_get_document_title',function($title){
 return is_singular()?esc_html(get_the_title(get_queried_object_id()).' | Malivâsla'):$title;
});

add_action('wp_head',function(){
 $assets=plugins_url('assets/',__FILE__);
 echo '<link rel="preload" href="'.esc_url($assets.'brygada-1918-latin-wght-normal.woff2').'" as="font" type="font/woff2" crossorigin>'."\n";
 echo '<link rel="preload" href="'.esc_url($assets.'manrope-latin-wght-normal.woff2').'" as="font" type="font/woff2" crossorigin>'."\n";
 if(is_front_page()){
  echo '<link rel="preload" as="image" imagesrcset="'.esc_url($assets.'hero-mobile.webp').' 680w, '.esc_url($assets.'hero-desktop.webp').' 1440w" imagesizes="100vw" fetchpriority="high">'."\n";
 }
 $css=file_get_contents(__DIR__.'/site.css');
 if($css!==false){
  $css=str_replace('url(assets/','url('.esc_url($assets),$css);
  echo '<style id="mal-inline-css">'.$css."</style>\n";
 }
},2);

add_action('wp_enqueue_scripts',function(){
 if(is_admin() || isset($_GET['elementor-preview']))return;
 global $wp_styles, $wp_scripts;
 foreach(['wp-block-library','wp-block-library-theme','classic-theme-styles','global-styles','hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer','elementor-frontend','elementor-icons','e-animations'] as $h){
  wp_dequeue_style($h);
 }
 if($wp_styles && is_array($wp_styles->queue)){
  foreach($wp_styles->queue as $h){
   if(str_starts_with($h,'elementor-') || str_starts_with($h,'e-'))wp_dequeue_style($h);
  }
 }
 foreach(['jquery','jquery-core','jquery-migrate','elementor-frontend','elementor-frontend-modules','elementor-waypoints','elementor-webpack-runtime','elementor-pro-frontend'] as $h){
  wp_dequeue_script($h);
 }
 if($wp_scripts && is_array($wp_scripts->queue)){
  foreach($wp_scripts->queue as $h){
   if(str_starts_with($h,'elementor-') || str_starts_with($h,'e-'))wp_dequeue_script($h);
  }
 }

 $use_motion=!is_page('privacy');
 $deps=[];
 if($use_motion){
  $v=plugins_url('assets/vendor/',__FILE__);
  wp_enqueue_script('mal-gsap',$v.'gsap.min.js',[],'3.13.0',['in_footer'=>true,'strategy'=>'defer']);
  wp_enqueue_script('mal-scrolltrigger',$v.'ScrollTrigger.min.js',['mal-gsap'],'3.13.0',['in_footer'=>true,'strategy'=>'defer']);
  wp_enqueue_script('mal-lenis',$v.'lenis.min.js',[],'1.3.4',['in_footer'=>true,'strategy'=>'defer']);
  $deps=['mal-gsap','mal-scrolltrigger','mal-lenis'];
 }
 wp_enqueue_script('mal',plugins_url('site.js',__FILE__),$deps,filemtime(__DIR__.'/site.js'),['in_footer'=>true,'strategy'=>'defer']);
},999);

add_action('wp_print_styles',function(){
 if(is_admin() || isset($_GET['elementor-preview']))return;
 global $wp_styles;
 if($wp_styles && is_array($wp_styles->queue)){
  foreach($wp_styles->queue as $h){
   if($h!=='mal' && (str_starts_with($h,'elementor') || str_starts_with($h,'e-') || str_starts_with($h,'hello-elementor') || str_starts_with($h,'widget-')))wp_dequeue_style($h);
  }
 }
},999);

add_filter('style_loader_tag',function($tag,$handle,$href){
 if(!is_admin() && !isset($_GET['elementor-preview']) && (str_contains($href,'/elementor/') || str_contains($href,'hello-elementor')))return '';
 return $tag;
},999,3);

add_action('wp_print_footer_scripts',function(){
 if(is_admin() || isset($_GET['elementor-preview']))return;
 global $wp_scripts;
 if($wp_scripts && is_array($wp_scripts->queue)){
  foreach($wp_scripts->queue as $h){
   if(!str_starts_with($h,'mal') && (str_starts_with($h,'elementor') || str_starts_with($h,'e-') || str_starts_with($h,'jquery')))wp_dequeue_script($h);
  }
 }
},1);

function mal_choices(){
 return array_map(fn($t)=>$t[0],require __DIR__.'/tours.php')+['private'=>'Private event'];
}

function mal_prices_json(){
 $tours=require __DIR__.'/tours.php';
 $out=[];
 foreach($tours as $slug=>$t){
  $out[$slug]=['name'=>$t[0],'price'=>$t[3],'flat'=>false,'pier'=>$t[6]['pier'],'slots'=>$t[6]['slots'],'duration'=>$t[2]];
 }
 $out['private']=['name'=>'Private event','price'=>130,'flat'=>true,'pier'=>'Arin Pier','slots'=>['09:30','12:30','16:00','18:00'],'duration'=>'2 hrs'];
 return wp_json_encode($out);
}

function mal_submit(){
 $post=wp_unslash($_POST);
 $get=fn($field)=>isset($post[$field]) && is_string($post[$field])?trim($post[$field]):'';
 $date=$get('date');
 $when=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
 $tour=$get('tour');
 $pier=$get('pier');
 $email=$get('email');
 $slot=$get('time');
 $notes=$get('notes');
 $count=filter_var($get('count'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>8]]);
 $choices=mal_choices();
 if(!wp_verify_nonce($get('nonce'),'mal_request') || $get('company') || !isset($choices[$tour]) ||
    !in_array($pier,['Arin Pier','Reed Pier'],true) || !$when || $when->format('Y-m-d')!==$date ||
    $date<=wp_date('Y-m-d') || !in_array((int)$when->format('m'),range(5,9)) || !$count || !is_email($email)){
  wp_send_json_error('Check your email and group size. Choose a future date between May and September.',422);
 }
 $body="Tour: $choices[$tour]\nDate: $date\nGuests: $count\nDeparture pier: $pier\nEmail: $email";
 if($slot!=='')$body.="\nPreferred time: $slot";
 if($notes!=='')$body.="\nNotes: ".substr($notes,0,400);
 $id=wp_insert_post(['post_type'=>'mal_request','post_status'=>'private','post_title'=>"$date · $choices[$tour]",'post_content'=>$body],true);
 if(is_wp_error($id))wp_send_json_error('We could not save your request.',500);
 $demo=!defined('MAL_RECIPIENT');
 if($demo)add_filter('pre_wp_mail',function($result,$mail)use($id){
  return (bool)update_post_meta($id,'_demo_mail',$mail);
 },10,2);
 $sent=wp_mail($demo?'bookings@example.invalid':MAL_RECIPIENT,'Booking request #'.$id,$body);
 if(!$sent)wp_send_json_error('Your request was saved, but the notification failed. Please contact the team.',503);
 wp_send_json_success(['number'=>$id,'demo'=>$demo]);
}
