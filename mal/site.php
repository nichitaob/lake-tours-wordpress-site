<?php
defined('ABSPATH') || exit;
add_action('init',function(){
 register_post_type('mal_request',['label'=>'Booking requests','public'=>false,'show_ui'=>true,'supports'=>['title','editor']]);
});
add_action('template_redirect',function(){
 $path=wp_parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
 $map=json_decode(file_get_contents(__DIR__.'/redirects.json'),true);
 if(isset($map[$path])){
  wp_safe_redirect(home_url($map[$path]),301);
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
},0);
add_filter('template_include',function($path){
 return is_singular(['page','post']) && get_post_meta(get_queried_object_id(),'_elementor_edit_mode',true) ? __DIR__.'/layout.php' : $path;
},99);
add_filter('pre_get_document_title',function($title){
 return is_singular()?esc_html(get_the_title(get_queried_object_id()).' | Malivâsla'):$title;
});

add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('mal',plugins_url('site.css',__FILE__),[],filemtime(__DIR__.'/site.css'));
 wp_enqueue_script('mal',plugins_url('site.js',__FILE__),[],filemtime(__DIR__.'/site.js'),true);
},999);
function mal_choices(){
 return array_map(fn($t)=>$t[0],require __DIR__.'/tours.php')+['private'=>'Private event'];
}
function mal_submit(){
 $post=wp_unslash($_POST);
 $get=fn($field)=>isset($post[$field]) && is_string($post[$field])?trim($post[$field]):'';
 $date=$get('date');
 $when=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
 $tour=$get('tour');
 $pier=$get('pier');
 $email=$get('email');
 $count=filter_var($get('count'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>8]]);
 $choices=mal_choices();
 if(!wp_verify_nonce($get('nonce'),'mal_request') || $get('company') || !isset($choices[$tour]) ||
    !in_array($pier,['Arin Pier','Reed Pier'],true) || !$when || $when->format('Y-m-d')!==$date ||
    $date<=wp_date('Y-m-d') || !in_array((int)$when->format('m'),range(5,9)) || !$count || !is_email($email)){
  wp_send_json_error('Check your email and group size. Choose a future date between May and September.',422);
 }
 $body="Tour: $choices[$tour]\nDate: $date\nGuests: $count\nDeparture pier: $pier\nEmail: $email";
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
