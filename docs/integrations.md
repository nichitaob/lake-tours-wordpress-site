# Staging handoff

The demo runs in a disposable Playground instance. The blueprint requests no indexing and rebuilds its database each time. For a real migration, take a backup and use a separate access-controlled staging host. Inventory content, search landing pages and media first. Replace the sample URL list and the exact path map, including any trailing slash variants. Preserve unchanged paths. Review titles, excerpts, canonicals and sitemap URLs on the target host before enabling indexing. The test expects 17 published URLs. Update its fixture count with the inventory. The seed is for a fresh Playground instance.

## Requests

The form writes a private entry under Booking requests before calling wp_mail. With MAL_RECIPIENT undefined the pre_wp_mail hook captures the envelope in _demo_mail on that entry. On staging, define MAL_RECIPIENT in wp-config.php with an approved test inbox and configure authenticated mail delivery. Verify receipt, failure handling and retention before launch. The form requests a date and does not allocate inventory.

## Google reviews

The reviews page contains an empty state. For a real location obtain the operator's Place ID, enable Places API (New) in a billed project and restrict a server-side key. From WordPress request [Place Details](https://developers.google.com/maps/documentation/places/web-service/place-details) for that ID with a field mask of reviews,rating,userRatingCount,googleMapsUri. Render returned reviews with escaped text, attribution and links following the [display and storage rules](https://developers.google.com/maps/documentation/places/web-service/policies). Keep a link to the business profile when the API has no results or fails. Never ship the key to the browser.

## Measurement

In mal/site.js replace the ga, ads and label constants with the property's measurement ID, Ads destination and conversion label. A saved opt-in loads the Google tag. Successful submissions emit generate_lead and a direct Ads conversion with the request number. Avoid counting an imported GA4 lead a second time. Check the refusal, acceptance and withdrawal flows on staging and review the privacy copy before launch. The browser test intercepts the tag and inspects queued events locally.
