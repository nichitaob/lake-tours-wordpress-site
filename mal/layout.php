<?php defined('ABSPATH') || exit; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(is_front_page() ? 'mal-home' : 'mal-inner'); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to main content</a>
<header class="mast" id="mast">
 <div class="mast-inner">
  <a href="/" class="brand"><svg viewBox="0 0 48 36" width="42" height="32" aria-hidden="true"><circle cx="24" cy="11" r="8.5" fill="#f4905c"/><path d="M3 19Q9 15 15 19T27 19T39 19T45 19M3 25Q9 21 15 25T27 25T39 25T45 25M9 31Q15 27 21 31T33 31T39 31" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg><span>Malivâsla</span></a>
  <nav id="nav" aria-label="Primary">
   <a href="/#tours">Tours</a>
   <a href="/prices/">Prices</a>
   <a href="/events/">Events</a>
   <a href="/gallery/">Gallery</a>
   <a href="/about/#safety">Safety</a>
   <a href="/about/">About</a>
   <a href="/journal/">Journal</a>
  </nav>
  <div class="mast-actions">
   <a class="cta dark" href="/contact/">Book a tour ↗</a>
   <button id="menu" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu"><svg width="24" height="18" viewBox="0 0 24 18" aria-hidden="true"><path d="M1 2H23M1 9H23M1 16H23" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
  </div>
 </div>
</header>
<main id="content"><?php while(have_posts()){the_post();the_content();} ?>
<?php if(is_page('contact')):
 $sel_tour = isset($_GET['tour']) && is_string($_GET['tour']) ? sanitize_text_field(wp_unslash($_GET['tour'])) : '';
 $sel_date = isset($_GET['date']) && is_string($_GET['date']) ? sanitize_text_field(wp_unslash($_GET['date'])) : '';
 $sel_count = isset($_GET['count']) ? max(1, min(8, (int)$_GET['count'])) : 2;
 $all_tours = require __DIR__.'/tours.php';
 $default_pier = isset($all_tours[$sel_tour][6]['pier']) ? $all_tours[$sel_tour][6]['pier'] : 'Arin Pier';
 $sel_pier = isset($_GET['pier']) && in_array($_GET['pier'], ['Arin Pier','Reed Pier'], true) ? $_GET['pier'] : $default_pier;
 $sel_time = isset($_GET['time']) && is_string($_GET['time']) ? sanitize_text_field(wp_unslash($_GET['time'])) : '';
?>
<section class="section booking-workspace" id="booking-form">
 <div class="container">
  <div class="booking-grid">
   <div class="booking-card">
    <span class="eyebrow">Step 1 of 1 · Under a minute</span>
    <h2>Reserve your date on Lake Arin</h2>
    <p class="muted-copy">Pick a route, date, group size and pier. Your guide confirms availability by email — no upfront payment is taken online.</p>
    <form id="request" method="post" data-prices='<?=esc_attr(mal_prices_json())?>'>
     <input type="hidden" name="nonce" value="<?=esc_attr(wp_create_nonce('mal_request'))?>">
     <input hidden name="company" autocomplete="off">
     <label class="field-full">Tour or private charter
      <select required name="tour">
       <option value="">Choose a tour</option>
       <?php foreach(mal_choices() as $key=>$name): ?><option value="<?=esc_attr($key)?>" <?php selected($sel_tour,$key); ?>><?=esc_html($name)?></option><?php endforeach; ?>
      </select>
     </label>
     <label>Date (May–September)
      <input name="date" type="date" required value="<?=esc_attr($sel_date)?>" min="<?=esc_attr(current_datetime()->modify('+1 day')->format('Y-m-d'))?>">
     </label>
     <label>Preferred departure
      <select name="time" data-initial="<?=esc_attr($sel_time)?>">
       <option value="">First available slot</option>
       <option value="06:00" <?php selected($sel_time,'06:00'); ?>>06:00 · Sunrise</option>
       <option value="10:00" <?php selected($sel_time,'10:00'); ?>>10:00 · Morning</option>
       <option value="12:30" <?php selected($sel_time,'12:30'); ?>>12:30 · Midday</option>
       <option value="15:00" <?php selected($sel_time,'15:00'); ?>>15:00 · Afternoon</option>
       <option value="18:30" <?php selected($sel_time,'18:30'); ?>>18:30 · Sunset</option>
      </select>
     </label>
     <label>Guests (1–8)
      <input type="number" name="count" min="1" max="8" value="<?=esc_attr((string)$sel_count)?>" required>
     </label>
     <label>Departure pier
      <select required name="pier">
       <option value="Arin Pier" <?php selected($sel_pier,'Arin Pier'); ?>>Arin Pier (North shore)</option>
       <option value="Reed Pier" <?php selected($sel_pier,'Reed Pier'); ?>>Reed Pier (East bay)</option>
      </select>
     </label>
     <label class="field-full">Email address
      <input name="email" type="email" required placeholder="group@example.com" autocomplete="email">
     </label>
     <label class="field-full">Optional notes (experience, children ages, occasion)
      <input name="notes" type="text" maxlength="300" placeholder="e.g. First-time paddlers, 2 kids aged 9 and 11">
     </label>
     <div class="live-summary" id="live-summary" aria-live="polite">
      <div><span class="summary-label">Estimated total</span><strong class="summary-price" id="summary-price">Select a tour</strong></div>
      <span class="summary-meta" id="summary-meta">All kayaks, vests &amp; guide included · Pay at the pier</span>
     </div>
     <button class="cta field-full" type="submit">Send booking request ↗</button>
     <output aria-live="polite" class="form-output"></output>
    </form>
   </div>
   <aside class="booking-aside">
    <div class="aside-card dark-card">
     <span class="eyebrow eyebrow-light">What happens next</span>
     <h3>Three calm steps to the water</h3>
     <ol class="step-list">
      <li><strong>Instant reference number</strong> — Your request is logged directly with our lake desk.</li>
      <li><strong>Guide confirmation</strong> — We check boat availability and weather outlook, then confirm your slot by email.</li>
      <li><strong>Meet 15 minutes early</strong> — Arrive at Arin Pier or Reed Pier for life-jacket fitting and paddle briefing.</li>
     </ol>
    </div>
    <div class="aside-card">
     <span class="eyebrow">Piers &amp; Parking</span>
     <h3>Getting to Lake Arin</h3>
     <dl class="pier-list">
      <div><dt>Arin Pier (North Shore)</dt><dd>Free gravel parking 60 m from launch. Starting point for Beginners, Alder Trail and Tandem Kayaking.</dd></div>
      <div><dt>Reed Pier (East Bay)</dt><dd>Shaded lakeside pull-in 30 m from the wooden dock. Starting point for Sunrise Paddle and Sunset Boat Tour.</dd></div>
      <div><dt>Season &amp; Desk Hours</dt><dd>Daily, 1 May – 30 September · 05:30 to 20:30.</dd></div>
     </dl>
    </div>
   </aside>
  </div>
 </div>
</section>
<?php endif; ?></main>
<footer class="mal-footer">
 <div class="container footer-grid">
  <div class="footer-brand">
   <a class="brand" href="/"><svg viewBox="0 0 48 36" width="38" height="29" aria-hidden="true"><circle cx="24" cy="11" r="8.5" fill="#f4905c"/><path d="M3 19Q9 15 15 19T27 19T39 19T45 19M3 25Q9 21 15 25T27 25T39 25T45 25M9 31Q15 27 21 31T33 31T39 31" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg><span>Malivâsla</span></a>
   <p>Small-group kayak and wooden boat tours on Lake Arin, May through September. Maximum eight guests per guide.</p>
   <p class="footer-meta">Arin Pier &amp; Reed Pier · Lake Arin</p>
  </div>
  <div class="footer-col">
   <h3>Guided Tours</h3>
   <a href="/kayaking-for-beginners/">Kayaking for Beginners</a>
   <a href="/alder-trail/">The Alder Trail</a>
   <a href="/sunset-boat-tour/">Sunset Boat Tour</a>
   <a href="/tandem/">Tandem Kayaking</a>
   <a href="/sunrise-paddle/">Sunrise Paddle</a>
  </div>
  <div class="footer-col">
   <h3>Explore</h3>
   <a href="/prices/">Prices &amp; packages</a>
   <a href="/events/">Private events</a>
   <a href="/gallery/">Photo gallery</a>
   <a href="/about/#safety">Safety &amp; gear</a>
   <a href="/about/">About &amp; guides</a>
   <a href="/journal/">Lake journal</a>
  </div>
  <div class="footer-col">
   <h3>Plan &amp; Info</h3>
   <a href="/contact/">Request a booking</a>
   <a href="/reviews/">Reviews</a>
   <a href="/faq/">FAQ</a>
   <a href="/privacy/">Privacy &amp; cookies</a>
   <button id="prefs" type="button">Cookie preferences</button>
  </div>
 </div>
 <div class="container footer-bottom">
  <span>© Malivâsla · Lake Arin · May–September</span>
  <small><a href="/wp-content/plugins/mal/assets/credits.txt">Photos: Unsplash</a></small>
 </div>
</footer>
<aside hidden id="consent" role="region" aria-label="Cookie preferences">
 <div class="consent-inner">
  <p>Allow optional Google cookies for analytics and booking measurement? <a href="/privacy/">Privacy details</a></p>
  <div class="consent-actions">
   <button type="button" data-decision="yes" class="cta">Accept</button>
   <button type="button" data-decision="no" class="cta ghost-light">Decline</button>
  </div>
 </div>
</aside>
<dialog id="viewer" aria-label="Image preview">
 <button type="button" aria-label="Close">×</button>
 <figure><img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt=""><figcaption></figcaption></figure>
</dialog>
<?php wp_footer(); ?></body></html>
