<?php defined('ABSPATH') || exit; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="mast">
<a href="/" class="brand"><svg viewBox="0 0 52 40" width="50" aria-hidden="true"><circle cx="26" cy="13" r="10" fill="#ef723e"/><path d="M2 20Q8 16 14 20T26 20T38 20T50 20M2 27Q8 23 14 27T26 27T38 27T50 27M8 34Q14 30 20 34T32 34T44 34" fill="none" stroke="currentColor" stroke-width="3"/></svg>Malivâsla</a>
<nav id="nav"><a href="/#tours">Tours</a><a href="/prices/">Prices</a><a href="/events/">Events</a><a href="/gallery/">Gallery</a><a href="/about/">About</a></nav>
<a class="cta dark" href="/contact/">Book ↗</a><button id="menu" aria-expanded="false" aria-controls="nav" aria-label="Menu"><svg width="24" height="18" aria-hidden="true"><path d="M1 2H23M1 9H23M1 16H23" stroke="currentColor" stroke-width="2"/></svg></button>
</header>
<main><?php while(have_posts()){the_post();the_content();} ?>
<?php if(is_page('contact')): ?>
<form id="request" method="post">
<input type="hidden" name="nonce" value="<?=esc_attr(wp_create_nonce('mal_request'))?>">
<input hidden name="company" autocomplete="off">
<label>Tour<select required name="tour"><option value="">Choose a tour</option>
<?php foreach(mal_choices() as $key=>$name): ?><option value="<?=$key?>" <?php selected($_GET['tour']??'',$key); ?>><?=$name?></option><?php endforeach; ?></select></label>
<label>Date (May–September)<input name="date" type="date" required min="<?=current_datetime()->modify('+1 day')->format('Y-m-d')?>"></label>
<label>Guests (1–8)<input type="number" name="count" min="1" max="8" value="2" required></label>
<label>Departure pier<select required name="pier"><option>Arin Pier</option><option>Reed Pier</option></select></label>
<label>Email<input name="email" type="email" required placeholder="group@example.com"></label>
<button class="cta">Send request ↗</button><output aria-live="polite"></output>
</form><?php endif; ?></main>
<footer><div><a class="brand" href="/">Malivâsla</a><p>Lake Arin · May–September</p><small><a href="/wp-content/plugins/mal/assets/credits.txt">Photos: Unsplash</a></small></div>
<div><a href="/journal/">Journal</a><a href="/reviews/">Reviews</a><a href="/faq/">FAQ</a></div>
<div><a href="/contact/">Contact</a><a href="/privacy/">Privacy</a><button id="prefs">Cookie preferences</button></div></footer>
<aside hidden id="consent">Allow Google cookies for analytics and advertising? <a href="/privacy/">Details</a> <button data-decision="yes">Accept</button><button data-decision="no">Decline</button></aside>
<dialog id="viewer"><button aria-label="Close">×</button><img alt=""></dialog>
<?php wp_footer(); ?></body></html>
