# Jaiye Journeys theme — instructions for AI coding agents

Read this before changing anything. It is the current source of truth; where
HANDOVER.md disagrees (it predates the GitHub workflow), this file wins.

This repository is the WordPress theme for https://jaiyejourneys.com — a
luxury group-travel and literary-retreat brand run by Steph (Regina) Jaiyeola.
Classic PHP templates, vanilla JS, plain CSS with custom properties. No build
step, no page builder, no plugins required by the theme.

## How changes go live

- **Pushing to `main` deploys to the live site within about a minute.** The
  WP Pusher plugin on the server pulls this repo into `wp-content/themes/JJ`.
  There is no staging site. Treat every push to `main` as a production deploy.
- The local LocalWP copy is out of date and not used. Don't rely on it.
- Don't upload over SFTP. The `.vscode/sftp.json` paths are stale, and the
  `/wordpress/...` and `old-jaiye-journeys-theme` folders on the server are
  leftovers. Never commit `.vscode/sftp.json` (it holds the server password).

## How the owner wants you to work

1. Create a branch. Never commit straight to `main`.
2. Make the change and test it (see Testing).
3. Show the owner the diff and what you tested, in plain language. The owner
   isn't a developer.
4. Merge to `main` and push **only when the owner says so** ("merge", "push
   live"). Afterwards, check the live pages load and show the change.

## What this site is for

Group trips and reading retreats that Steph hosts herself, and nothing else.
Personal trips, private groups, hotels, flights and corporate travel belong to
The Jaiye Concierge (thejaiyeconcierge.com), so don't describe Steph as a
travel advisor here, and don't mention Fora or hotel perks. Trip sign-up lists
are called "The List", never "waitlist".

## Code vs content

- **Code (this repo):** layout, styles, templates, field definitions.
- **Content (WordPress database, edited in wp-admin):** trip itineraries,
  dates, prices, FAQs, sales status, images. Don't hard-code trip details in
  templates. Read them from the trip's fields so pages and cards can't drift.

## Trips

Trips are a custom post type (`/trips/<slug>/`). `inc/trip-fields.php` is the
single source of truth for every trip field: the admin meta boxes
(`inc/trip-meta.php`), saving and the templates all read its schema. Meta keys
are prefixed `_jj_trip_`.

### Sales Status

Stored in `_jj_trip_status`. **The stored keys don't match the labels**, for
historical reasons. Don't rename them, because saved trips depend on them.

| Label in wp-admin | Stored key   | Trip page shows |
|-------------------|--------------|-----------------|
| Coming soon       | `announced`   | Short page (`inc/trip-coming-soon.php`): hero, facts, "Get on The List" |
| Waitlist          | `coming-soon` | Full trip page with **no prices, payment terms, availability or Book links**; every Book becomes "Get on The List" |
| On sale           | `open`        | Full page with booking |
| Sold out          | `sold-out`    | Full page, Book links removed |

- `jj_trip_status()` applies the optional "Go on sale at" / "Sold out from"
  times, so it's correct to the minute without cron.
- `jj_trip_public_status()` is what visitors see. Use it for the page and for
  every card label so they always agree.
- Pre-sale pages must not expose prices anywhere in the page source (fields,
  `data-` attributes, structured data). Deposit amounts the owner wrote in FAQ
  text are fine.
- Status can be changed per trip, or in Quick Edit / Bulk Edit on the Trips list.

### Booking page and payment plans

`/trips/<slug>/book/` (`single-trip-book.php`, `inc/trip-booking.php`,
`css/booking.css`, `js/booking.js`). Guests pick a departure, a room (the
trip's **Rooms** repeater), travellers, £ or $, and **payment plan** (default)
or **pay in full** (the room's discounted pay-in-full price).

- Payment plan: Checkout takes the trip's deposit per person
  (`deposit_gbp` / `deposit_usd`, £500 / $700) and saves the card
  (`setup_future_usage=off_session`). The balance is split equally over the
  trip's **Payment plan dates** still ahead (after today); the last payment
  takes any odd pence. With no dates ahead, only pay in full is offered.
  There is no "60 days before departure" rule; the dates are per trip.
- **Two instalment options (October 2026):** "Monthly payments" uses
  **Payment plan dates** (`instalment_dates`); "Twice a month" uses the
  optional **Twice-a-month plan dates** (`instalment_dates_twice`, e.g. the
  1st and 15th) and only appears when that list has dates ahead. Same
  deposit and maths (`jj_trip_plan_dates( $id, 'twice' )`, quote payment
  `twice`). The form posts `payment=twice`; from checkout on, both are stored
  as `payment=plan` (one Stripe schedule phase per date, so everything
  downstream is unchanged) plus `plan_kind` = `monthly` / `twice` for
  display. Both lists are editable in Edit Trip and the /manage/ dashboard.
- **Changing a booking's plan (owner only):** the dashboard booking screen
  has "Change payment plan" (`jj_booking_plan_options()`,
  `jj_booking_change_plan()`): to the other plan kind, or "Pay the rest now".
  Payments already made stay; what's still owed (`total - paid`) is split
  over the new plan's dates more than a day ahead. It creates the new Stripe
  schedule first (`jj_booking_schedule()`, numbered on from the payments
  made, same booking_id metadata), then cancels the old one with no invoice
  or proration, and cancels the new one again if that fails. The booking's
  `plan` becomes the paid entries plus the new ones, `plan_kind` updates
  (`now` for paying the rest), and `plan_log` records the change. Not
  allowed while overdue, with no schedule, or within a day of a payment.
  Guests can't change plans themselves (Stripe's customer portal is off).
- On `checkout.session.completed` the webhook (`/wp-json/jj/v1/stripe`,
  signature-checked) records a **Booking** (Trips → Bookings, CPT
  `jj_booking`, meta `_jj_bk_*`) and creates a Stripe subscription schedule:
  one phase per date, yearly price so nothing renews inside a phase,
  `billing_cycle_anchor=phase_start`, no proration, cancels after the last.
  Idempotency keys stop duplicates.
- Failed / authentication-needed invoices mark the booking overdue; Stripe's
  own retry and card-update emails handle the guest. A daily cron emails the
  owner once after 14 days unpaid. Nothing is ever cancelled automatically.
- Currency: `?currency=` or the £ / $ switch, else country.is lookup of the
  visitor IP (US → $, everyone else £). Fixed once paid, since the schedule
  uses the session's currency.
- Keys: Trips → Booking Settings (`jj_stripe_secret_key`,
  `jj_stripe_webhook_secret`) or `JJ_STRIPE_SECRET_KEY` /
  `JJ_STRIPE_WEBHOOK_SECRET` in wp-config.php. **Never put keys in this
  repo; it's public.** The page is off until rooms, key and webhook secret
  are all set. Test mode offers a "Quick test schedule" (payments 5 min apart).
- Amounts are always computed on the server from the trip's fields; the form
  only sends indexes. `js/booking.js` mirrors `jj_booking_quote()`.
- **Places (room inventory):** each room's "Places per chapter" (guests;
  blank = no limit). `jj_trip_places_taken()` counts travellers on bookings
  (current Stripe mode, not binned) per departure and room index (older
  bookings matched by room name / dates label) plus **holds**: places kept
  for 30 minutes (the Checkout Session's expiry) while a guest is on
  Stripe, stored in trip meta `_jj_trip_holds` and released when the
  webhook records the booking. Checkout re-counts under a per-trip lock
  (`jj_trip_lock()`). A full room shows Sold out on the booking page; a
  chapter whose rooms are all full drops out of `jj_trip_bookable_departures()`
  and shows "Chapter N · Sold out" on the trip page. Edit Trip has a
  "Places sold" box. Cancelled bookings free their places once binned.
- Discount codes: the owner makes them in Stripe (Product catalogue →
  Coupons, as a promotion code or a coupon ID). On the **payment plan** the
  code comes off the balance, so the deposit stays the same and every later
  payment is smaller. Codes are plan-only **unless listed in Booking
  Settings → "Codes that also work paying in full"** (`jj_booking_full_codes`;
  BTLREADS10, the old waitlist code, expired October 2026); those also come off the pay-in-full
  price, stacking with its discount. Partner codes stay plan-only. A trip can
  refuse codes: Edit Trip → Booking Page → "Discount codes that don't work on
  this trip" (`blocked_codes`; Marrakesh blocks JAIYEJAIYE10). The booking page checks codes via
  `/wp-json/jj/v1/discount` and checkout checks again. Stripe doesn't count
  redemptions (the discount is built into our amounts), so
  `jj_booking_discount_uses()` counts bookings with the code against any
  redemption limit. A live restricted key needs Coupons and Promotion codes:
  Read.

### Owner dashboard (/manage/)

`inc/manage.php` (routes, data, saving), `manage/*.php` (screens),
`css/manage.css`, `js/manage.js`, `manage/manifest.json` and icons. A
phone-first page behind the WordPress login (editors and admins only,
noindex, never cached) that can be added to the home screen. It doesn't use
the site header or footer, so no tracking loads there.

- **Overview:** bookings needing attention (overdue, plan not set up), money
  booked / received / still to come per currency (live bookings only), places
  sold per chapter and room, latest bookings.
- **Bookings:** filter by trip and status, search name or email, optionally
  include test bookings. A booking shows its plan, Change payment plan, a private note
  (`_jj_bk_note`), Email guest, Open in Stripe, "Set up the payment plan
  again" for plan errors, and Cancel (moves it to the Bin so its places free
  up; refunds and cancelling the plan still happen in Stripe).
- **Trips:** quick edits to status, go-on-sale / sold-out times, From prices,
  deposits, room prices and places, chapter labels and status, payment plan
  dates. Saving only touches those fields and columns, cleaned by type
  through `jj_trip_sanitise_value()`. Everything else stays in wp-admin.
- New routes need a `JJ_TRIP_REWRITE_VERSION` bump (1.2.0 added /manage/,
  1.3.0 added /llms.txt).

### Edit Trip boxes (tidied October 2026)

- **Removed:** Book Now URL, Enquire URL and each departure's Book URL. Trips
  book only through the Stripe booking page (private groups are invoiced),
  so a trip without Rooms has no Book buttons and falls back to Enquire.
  Enquire always goes to the Contact page. Old values stay in the database,
  unused. `jj_trip_migrate_waitlist_links()` copied any Coming soon /
  Waitlist trip's old Book Now URL into **Waitlist link** once (option
  `jj_trip_waitlist_links_moved`).
- "Get on The List" = Waitlist link, else the Enquiry form URL, else Contact.
- **Dates & Payment Terms** (box key `booking`): payment terms note and
  departures. **Booking Page** (`booking_page`): deposits, payment plan
  dates, rooms.
- A sticky **"Jump to"** bar tops Edit Trip (`jj_trip_jump_menu()` on
  `edit_form_top`, built from the schema): a link per box plus Retreat
  dates, Payment dates, Twice-a-month dates, Rooms, Day by day and FAQs
  (repeaters carry `id="jj-field-<key>"`). `assets/admin/trip-meta.js`
  opens a folded box before jumping and highlights the target.

### Links page (link in bio, /links/)

`links.php` ("Links" template, a WordPress page with slug `links`),
`js/links.js`, `js/signup-form.js`, styles in `global.css` section 18.
Standalone: no menu or full footer, but wp_head / wp_footer and the cookie
banner run. Order: logo, Steph, tagline, See the Trips,
Upcoming Trips as a sideways carousel of trip cards read from the trips by
slug (`$jj_links_trips`; moves every 4.5s and loops, stops on swipe / dot /
pause, waits on hover or focus, never moves with reduced motion), quick
links matching the old Flodesk page (`$jj_links_buttons`; an empty address
hides a link), email sign-up, social icons. The sign-up is built in, not
a Klaviyo embed: on submit it posts to Klaviyo's client API (no script, no
cookies) and subscribes to **Jaiye Journeys Master List** (TYKHn2), which
triggers the "JJ: General welcome" flow.

### Cards and listings

- Homepage "Upcoming Trips" = trips ticked **Show on homepage**, soonest first.
- Our Journeys = all published trips, sorted by first departure date.
- Between the Lines chapter cards = published retreats (`brand` = `btl`).
- Trip pages with Rooms show a **Rooms** section (`inc/trip-sections/rooms.php`)
  after What's Included: photo, description, price per person (plan and pay in
  full, £ / $) and availability per chapter (Available, "Only N places left"
  at 3 or fewer, Sold out). No Book button per room; the owner wants guests
  to book through Book Now. Waitlist shows the rooms with no prices or
  availability.
- Every card uses `jj_trip_status_tag()` and the call to action "Step inside".
  Every trip page ends with the "Other journeys" button.

### Client Love page (/client-love/, January 2027)

`client-love.php`, `inc/client-love.php` (the reviews, and adding the page
once), `css/client-love.css`. Photos go in `assets/images/love/`, named as in
the reviews list; a review with no photo shows as words only. Keep clients'
own words and spelling, and say "with Remote Year" on trips from those days. Trips Steph hosts go
here; reviews for trips she arranged for someone else go on The Jaiye
Concierge's own `/client-love/`. The two pages link to each other.

### Search and AI readability (October 2026)

- `inc/seo.php`: the Between the Lines FAQ copy (`jj_btl_faqs()`, used by
  the page, its FAQPage JSON-LD and llms.txt; it has no prices or dates, by the owner's
  choice, so it never needs updating when they change; don't add any), structured data added to **Rank Math's**
  graph through `rank_math/json_ld` (FAQPage on the BTL page; one Event per
  chapter on the Marrakesh and Sintra trip pages only, listed by slug in
  `JJ_EVENT_TRIP_SLUGS`, with an Offer only while On sale), the alt-text
  fallback for Media Library images, and `/llms.txt` (served only while Rank
  Math's own llms.txt module is off). Never print a second JSON-LD block
  beside Rank Math's.
- The Journal (blog): `home.php`, `archive.php`, `index.php`, `single.php`,
  `inc/journal.php`, `inc/journal-list.php`, `inc/journal-cta.php`,
  `css/journal.css`. Posts page = /journal/ (Settings → Reading). Posts in
  the **Reading Retreats** category (`reading-retreats`) end with the BTL
  call to action; others with Contact. "Journal" joins the menus before
  Contact once a Posts page is set.
- BTL trip pages show "A six-day reading retreat in …" under the title
  (`jj_trip_retreat_line()`, from Duration and Destination) and link back to
  the Between the Lines page. `#btl-waitlist` on the BTL page opens the
  waitlist pop-up, like `?waitlist=btl`.

## House style and wording

- **Marrakesh** is spelled with an S, everywhere. (Slugs and image file names
  like `btl-marrakech` stay as they are, so links don't break.)
- Between the Lines retreats: a **volume** is a residency (a destination) and
  a **chapter** is one retreat week (one departure row). Volumes are numbered
  by their first chapter's date, e.g. "Volume 1: Marrakesh"; chapters are
  numbered within their volume. Volume names: Marrakesh = "Scents and Sounds",
  Sintra = "Mists and Mysteries".
- The waitlist is called **The List** ("Get on The List").
  **BTL waitlist form** (`inc/btl-waitlist.php`, `inc/btl-waitlist-form.php`,
  `js/btl-waitlist.js`, `css/btl-waitlist.css`): a native pop-up on the
  Between the Lines page and BTL Retreat template, opened by links with
  `data-btl-waitlist` and by `?waitlist=btl` (the owner's link in bio;
  `join=thelist` belongs to a Klaviyo pop-up). On submit it posts to
  Klaviyo's public client API (`client/subscriptions` first, for email
  consent on list **Sq3GFK**, whose members the segment "The List: all"
  (SgrdDi) holds, and that segment triggers the BTL welcome flow, then
  `client/profiles` for names and properties; a failed second step only
  logs). Logged-in editors see Klaviyo's reason under any error with the public company ID. No Klaviyo
  script, no cookies, so it works without cookie consent. Answers are saved
  under the names and values the earlier sign-ups use (owner's choice):
  `Retreat Interest` = "Volume 1: Marrakech, Morocco" / "Volume 2: Sintra,
  Portugal" / "Both 2027 residencies"; `How did you hear about us` (ticked
  options joined with ", ", TikTok saved as "Tiktok"); `Part of book club`
  Yes / No; Country and Whereabouts in Klaviyo's location country / city;
  new questions as `Book club name` and `Referred by`. Don't rename them. Failures show the Tally backup link `https://tally.so/r/Gxq2JL`.
  Trip pages' own Get on The List buttons are separate (Waitlist link).
- The owner dictates messages with Wispr Flow, so spellings in their requests
  can be transcription errors. Ask when a name looks off.

## Design tokens

Defined in `global.css` `:root`. Use the variables, not hex values.
Fonts: **Bodoni Moda** (`--font-heading`) and **Jost** (`--font-body`).
Colours: cream `#f5e9db`, forest `#093923`, salmon/coral `#e48168`, sage
`#b1bb9e`, deep green `#081f1c`. Mobile-first, and every change must work at
390px wide with no horizontal scroll.

## Testing

There's no WordPress test environment. At minimum:

- `php -l` every PHP file you touch.
- For template changes, render the template with WordPress functions stubbed
  and sample data (e.g. `jj_trip_seed_definitions()` in `inc/trip-seed.php`),
  then compare the output with `main` to confirm only the intended parts
  changed. Test every Sales Status the change could affect.
- Check layout in a headless browser at desktop width and at 390px.
- After deploying, load the live pages and check for PHP errors and the change.

## Redirects

Permanent (301) redirects for old addresses live in `jaiye_redirects()` in
`functions.php`: one line per old path => new path. Matching ignores case,
a missing trailing slash, and keeps any query string (UTM tags).

## Rewrites

If you change the trip post type's slug or rewrite settings, bump
`JJ_TRIP_REWRITE_VERSION` in `inc/trip-cpt.php`. Deploys don't reactivate the
theme, so this is what flushes the rewrite rules.

## Where things stand (updated 21 October 2026)

A record of what's done, so a new session doesn't redo or undo it. Keep it
current when something here changes.

### Stripe bookings: live

- **Live mode since 20–21 October 2026.** Booking Settings holds a live
  restricted key (`rk_live_`) and the live webhook's signing secret. The
  sandbox was used for testing first and still has its own keys, webhook
  and JAIYEJAIYE10 code.
- **Restricted key permissions** (if a payment plan fails to set up, check
  these first): Write on Checkout Sessions, Customers, Products, Prices,
  Subscriptions; Read on PaymentIntents, Invoices, Coupons, Promotion codes.
- **Live webhook:** `https://jaiyejourneys.com/wp-json/jj/v1/stripe`, snapshot
  payload, the 5 events in Booking Settings. Its auto-generated name in
  Stripe ("sophisticated-sensation") doesn't matter.
- **Stripe account settings the owner chose** (Settings → Billing →
  Subscriptions and emails): Smart Retries, 8 tries in 2 weeks; if all
  retries fail, *leave the subscription overdue* (never cancel, so a plan's
  later instalments aren't lost); emails on failed card payments and
  expiring cards; card updates via a *Stripe-hosted page*; upcoming-renewal
  and trial emails off; customer subscription-management link off (guests
  mustn't cancel their own plan). Receipts on for successful payments and
  refunds. Invoice reminders and one-off invoice retries don't apply.
- **Stripe holds each instalment as a draft invoice for about an hour**
  before charging. That's normal, not a fault.
- **Refunds are manual in Stripe** (refund the payment, and for a payment
  plan also cancel the subscription), then the owner updates the booking in
  Trips → Bookings by hand. See "Next up".
- **JAIYEJAIYE10** (10% off, payment plan only) exists in live Stripe as a
  promotion code.

### Features built and live (October 2026)

- Booking page with deposit + payment plan or pay in full, £ / $, Stripe
  Checkout, webhook, Bookings in wp-admin, owner emails.
- Discount codes (payment plan only, off the balance). See the booking
  section above.
- Prices with pence: room prices, deposits and the From price use the
  `money` field type (`jj_money_clean()`, `jj_money_minor()`,
  `jj_money_display()` in `inc/trip-fields.php`). Booking code works in
  minor units from the saved price onwards.
- Confirmation page: "You're all booked, {name}!" with a one-off confetti
  burst in brand colours (`js/booking.js`; skipped for reduced motion). The
  owner tried and removed a hand-drawn underline under the name; don't
  bring it back.
- Trip Dates card (BTL): one chapter shows **Book Now**; several chapters
  each get **Book Chapter N** and no general Book Now; a departure with
  Status *Sold out* shows a deep green **Chapter N · Sold out** block
  instead of its button. The pill beside the dates is the departure's
  *Availability label* (free text the owner types), not the status.
- Trip section menu (Overview, Chapters…) sticks under the fixed header on
  every screen; on phones it's a swipeable strip that follows the current
  section. The phone bottom bar's Contents list is hidden as redundant.
- Homepage services: an accordion on phones (`js/services.js`); tablet and
  desktop unchanged.
- Room inventory ("Places per chapter"), with holds during payment and a
  "Places sold" box in Edit Trip. See the booking section above.
- Trip page **From price in $** for US visitors: optional `price_from_usd`
  field. `js/trip.js` picks £ or $ from the browser's time zone (US zones →
  $; `?currency=` overrides) and adds `currency=` to the page's booking links
  so the booking page matches. With no $ From price, the £ price shows with
  an approximate $ note, as before. Hidden on Waitlist like every price.

### Working with the owner

- Steph isn't a developer and often works from the claude.ai app, sharing
  screenshots. Explain in plain language, step by step, and say exactly
  which screen and button to use.
- Write in **UK English** and **don't use em dashes**.
- Show changes and what was tested, and push to `main` only when the owner
  says "push live". After deploying, ask the owner to check the live page,
  and to press **Update theme** in WP Pusher if it hasn't refreshed.
- Never ask for, or accept, Stripe secret keys or webhook secrets in chat.
  They go straight into Trips → Booking Settings.

## Next up (agreed with the owner, 20 October 2026)

Not built yet. Remove each item from this list once it's live.

1. **Meta pixel, in code (no plugin).** The owner will supply the Pixel ID
   (a public number, fine to commit like `JAIYE_GA4_ID` in `functions.php`)
   and possibly a `facebook-domain-verification` meta tag. Events:
   `PageView` on every page; `ViewContent` on trip pages; `InitiateCheckout`
   when the booking form is submitted; `Purchase` on the booking
   confirmation (`value` = amount paid today, `currency` = the session's).
   Load it only when tracking is allowed, the same way as GA4.
2. **Country-based cookie consent.** Today one opt-in banner shows to
   everyone, and GA4 only loads on "Accept", so declines and ignored banners
   go untracked worldwide. Plan: UK, EU/EEA and Switzerland keep the opt-in
   banner; the US and elsewhere get tracking by default with a footer
   "Cookie settings" opt-out, and Global Privacy Control is honoured. Reuse
   the visitor-country lookup the booking page already does for £ / $. The
   owner is checking the US opt-out approach with whoever reviews the
   privacy policy before this goes live.
3. **Google Consent Mode v2** for GA4, so declined visits send cookieless
   signals.
4. **Cookie banner wording** should mention advertising, not just "to make
   your visit smoother". The Privacy Policy (a WordPress page, content)
   needs Meta adding; tell the owner rather than editing it.
5. **Later, optional:** Meta Conversions API (send `Purchase` from the Stripe
   webhook, respecting the same consent rules), and having the site mark
   bookings Refunded / Cancelled when Stripe reports a refund or a cancelled
   plan (today the owner updates Trips → Bookings by hand).
