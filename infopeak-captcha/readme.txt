=== InfoPeak Captcha ===
Contributors: infopeak
Tags: captcha, spam, privacy, gdpr, login protection
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.8.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

EU-hosted, cookie-free CAPTCHA with nothing to solve. Rejected attempts are free. Protects login, comments, Contact Form 7, WPForms and WooCommerce.

== Description ==

InfoPeak Captcha stops bots without bothering your visitors and without sending their data to the US.

Instead of tracking visitors or making them click traffic lights, it uses **proof-of-work**: the visitor's browser solves a small computational challenge in the background, the moment they start filling in a form. Bots pay a CPU cost that makes mass abuse expensive; humans wait a fraction of a second and never see a puzzle.

**Why site owners choose it**

* **Hosted in the EU.** The service is hosted entirely in the EU. No personal data leaves the EU, no US transfer, no CLOUD Act exposure.
* **No cookies, no tracking.** Nothing to declare in your cookie banner for the captcha.
* **Nothing to solve.** No image grids, no distorted text, nothing to click. Fully accessible by design.
* **Rejected attempts are free.** Only verifications that get through count toward your monthly quota. Bots that are stopped and fake or reused tokens never count.
* **Set up in two minutes.** Paste a sitekey and a secret, and the forms of the plugins you use are protected automatically.
* **Free plan.** 10,000 verifications per month at no cost.

**What this plugin protects**

* Login form
* Registration form
* Lost-password form
* Comment form (with an option to skip logged-in users)
* Contact Form 7 forms
* WPForms forms
* Jetpack Forms (the contact form built into Jetpack)
* Gravity Forms forms (turned on form by form)
* Fluent Forms forms (regular forms in Fluent Forms Free)
* Formidable Forms forms (Formidable Forms Lite)
* Forminator forms (not polls or quizzes)
* Ninja Forms forms (add the InfoPeak Captcha field to a form)
* MailPoet subscription forms (every display type)
* Mailchimp for WordPress sign-up forms
* WooCommerce checkout (classic checkout and the Checkout block)
* WooCommerce My Account login, registration and lost password, and the login form at checkout

Each can be toggled individually on the settings page. The widget is added to your forms automatically, so there is nothing to edit in Contact Form 7, WPForms, Jetpack Forms, Fluent Forms, Formidable Forms, Forminator, MailPoet, Mailchimp for WordPress or WooCommerce. In Gravity Forms you choose which forms to protect, under Form Settings, and in Ninja Forms you add the InfoPeak Captcha field to the forms you want protected.

**Setup takes two minutes**

1. Install and activate the plugin, then open Settings → InfoPeak Captcha.
2. Click "Create a free account" and create a key for your website. Your sitekey and secret are shown right away.
3. Paste them into the settings page and save. The widget appears on your forms and verification happens automatically.

You can try the plugin first with the public test credentials `ipk_test_sitekey` / `ipk_test_secret` - they work on any domain and never count against a quota.

**For agencies**

Building websites for clients? With the [InfoPeak partner programme](https://partner.infopeak.io/en/) you create a Captcha account for each client, see every client's usage in one console, get the usage alerts for your clients' sites and receive one invoice for all of them, at partner prices.

Learn more about InfoPeak Captcha at [infopeak.io/products/captcha](https://infopeak.io/products/captcha).

== External services ==

This plugin relies on the InfoPeak Captcha service to do its job. The service is operated by InfoPeak and hosted entirely in the EU.

It is used for two things:

1. **Loading the captcha widget.** The script `https://captcha.infopeak.io/infopeak-captcha.js` is loaded in the visitor's browser on the pages where a protected form appears. The browser then requests a challenge and submits the solved proof of work. This sends the site's public sitekey and the computed solution. No cookies are set and no visitor is tracked.
2. **Verifying submissions.** When a protected form is submitted, your server sends the captcha token together with your sitekey and secret to `https://captcha.infopeak.io/api/v1/pow/siteverify` and receives back whether the token is valid. Nothing about the visitor is included.

No personal data about your visitors is stored by the service. See the [privacy policy](https://infopeak.io/privacy) and the [terms of service](https://infopeak.io/terms).

The settings page also links to infopeak.io to create an account, sign in and read about the partner programme. These links include the admin's language and a `utm_source=wordpress_plugin` tag, so we can see that the visit came from the plugin. Nothing is sent unless the admin clicks a link.

== Installation ==

1. Install and activate the plugin.
2. Go to Settings → InfoPeak Captcha.
3. Click "Create a free account" (or "sign in" if you already have one) and create a key for your website.
4. Enter your sitekey and secret and choose which forms to protect. Done.

== Frequently Asked Questions ==

= Do my visitors have to solve puzzles? =

No. The captcha solves itself in the background while the visitor fills in the form. There is nothing to click and nothing to solve.

= What do my visitors actually see? =

A small box above the submit button showing the verification status, and a "Protected by InfoPeak" line underneath. It ticks itself off while the visitor is filling in the form. They never have to touch it.

= Is it GDPR-compliant? =

The service is hosted entirely in the EU, sets no cookies and does not track visitors. There is no data transfer to the US.

= How is it different from reCAPTCHA or Cloudflare Turnstile? =

reCAPTCHA is run by Google and Turnstile by Cloudflare, both US companies. InfoPeak Captcha is run by InfoPeak, a European company, and the service is hosted entirely in the EU. It sets no cookies, shows visitors nothing to solve, and only verifications that get through count toward your quota.

If you switch from another captcha plugin, deactivate it first, so your visitors are not checked twice.

= What counts as a verification? =

A verification is counted when your server confirms a valid token, which happens when a protected form is sent. Bots that are stopped, fake or reused tokens and visitors who never send the form do not count.

= Can I use one account for several websites? =

Yes. Create a key for each website in your InfoPeak Captcha account. Each key only works on the domains you allow for it, and the monthly verifications are counted for the whole account, across all your websites.

= I build websites for clients. How do I manage them? =

Join the [InfoPeak partner programme](https://partner.infopeak.io/en/). You create a Captcha account for each client and get its sitekey and secret in the partner console. Your clients do not need an InfoPeak login. You see every client's usage in one place, the usage alerts for their sites are sent to you, and you receive one invoice for all your clients, at partner prices.

= Does it work with Contact Form 7, WPForms, Jetpack Forms and WooCommerce? =

Yes. Turn them on under Settings → InfoPeak Captcha and the widget appears in every form, in front of the submit button. In Contact Form 7 you can also place it yourself with the `[infopeak_captcha]` tag. After each submission the widget fetches a fresh token by itself, so a visitor who corrects a mistake and sends again is not stopped.

For WooCommerce the plugin protects both the classic checkout (the `[woocommerce_checkout]` shortcode) and the Checkout block. In the Checkout block the widget appears above Place order, and the token is checked before WooCommerce stores the customer's details, creates the order or takes payment. Express payments through WooPayments or Stripe (Apple Pay, Google Pay, Link) can start on the cart or a product page, where there is no widget, so they are left to the wallet.

The login, registration and lost password forms on the WooCommerce My Account page, and the login form at checkout, are protected too. They follow the Login form, Registration form and Lost password form settings. An account created while placing an order is checked once, together with the order.

= Does it work with Gravity Forms? =

Yes. Open the form, go to Form Settings and turn on "Protect this form with InfoPeak Captcha". Forms you do not turn it on for are left exactly as they are, so you can move one form at a time. The widget appears in front of the submit button (on the last page of a multi-page form), and the token is checked in Gravity Forms' own validation, before the entry is saved and before any notification is sent. It works with normal and AJAX submissions and with file uploads.

If a form is in another language than the page it is on, choose the captcha language in the same place. The widget and the captcha's error messages then use that language, for example English on a Danish site.

Moving from the reCAPTCHA Add-On: turn InfoPeak on for the form, send a test entry, then turn off "Enable reCAPTCHA for this form" under the form's reCAPTCHA settings. To go back, turn reCAPTCHA on again and InfoPeak off. The reCAPTCHA Add-On keeps loading Google's script on every page of the site while it is active, also on pages whose forms no longer use it, so deactivate it once all your forms have moved.

Submissions made with GFAPI::submit_form() to a protected form also need a valid token.

= Does it work with Fluent Forms? =

Yes, the regular forms of Fluent Forms Free. When Fluent Forms is active, the widget appears in every regular form, in front of the submit button. It is on by default; to leave your Fluent Forms forms as they are, untick Fluent Forms under Settings → InfoPeak Captcha and save. The token is checked in Fluent Forms' own validation, before the entry is saved and before any email notification is sent, and a visitor who corrects a mistake can send again without reloading the page. The used token is not stored with the entry.

Conversational forms are not protected: they have no submit button the widget can stand in front of, so they are left as they are.

= Does it work with Formidable Forms? =

Yes, the forms of Formidable Forms Lite, with or without AJAX submit. When Formidable Forms is active, the widget appears in every form, in front of the submit button. It is on by default; to leave your Formidable forms as they are, untick Formidable Forms under Settings → InfoPeak Captcha and save. The token is checked in Formidable's own validation, before the entry is saved and before any email or other form action runs, and a visitor who corrects a mistake can send again without reloading the page. The captcha's message is shown with the form's other errors at the top of the form.

InfoPeak works next to Formidable's own Captcha field (reCAPTCHA, hCaptcha or Turnstile). If a form has that field, both checks run; remove the field if you only want InfoPeak. If your version of Formidable offers InfoPeak Captcha as its own captcha type and you choose it, forms with a Captcha field are left to Formidable, so the captcha is never shown or checked twice; forms without a Captcha field are still protected by this plugin.

= Does it work with Forminator? =

Yes, Forminator's forms (the free version), including forms with several pages, where the widget appears on the last page next to the submit button. When Forminator is active, the widget appears in every form. It is on by default; to leave your Forminator forms as they are, untick Forminator under Settings → InfoPeak Captcha and save. The token is checked in Forminator's own check of the submission, before it is saved and before any email is sent, and a visitor who corrects a mistake can send again without reloading the page. Polls and quizzes are not protected.

InfoPeak works next to Forminator's own CAPTCHA field (reCAPTCHA, hCaptcha or Turnstile). If a form has that field, both checks run; remove the field if you only want InfoPeak. "Save and continue later" drafts are saved without a check, as they are not sent on.

= Does it work with Ninja Forms? =

Yes, Ninja Forms (the free version). Add the InfoPeak Captcha field to each form you want protected, in the form builder, the same way as Ninja Forms' own reCAPTCHA field. Forms without the field are left as they are. The token is checked in Ninja Forms' own validation, before the submission is stored or any email is sent, the message appears under the field, and a visitor who corrects a mistake can send again without reloading the page.

= Does it work with MailPoet? =

Yes, every MailPoet subscription form: shortcode, block, widget, below posts and pages, pop-up, slide-in and fixed bar. When MailPoet is active, the widget appears in front of the subscribe button. It is on by default; to leave your MailPoet forms as they are, untick MailPoet under Settings → InfoPeak Captcha and save. The token is checked before the subscriber is saved and before any confirmation email is sent, and a refused attempt does not count towards MailPoet's own limit on sign-ups from one address.

MailPoet's own CAPTCHA keeps working next to InfoPeak, so visitors who are not logged in would see both. To use only InfoPeak, set the CAPTCHA to Disabled under MailPoet → Settings → Advanced.

= Does it work with Mailchimp for WordPress? =

Yes. When Mailchimp for WordPress is active, the widget is added to every sign-up form automatically. It is on by default; to leave your sign-up forms as they are, untick Mailchimp for WordPress under Settings → InfoPeak Captcha and save. If your version of Mailchimp for WordPress has its own InfoPeak Captcha setting and you turned it on, those forms are left to it, so the captcha is never shown or checked twice.

= Does it work with caching plugins? =

Yes. The widget is plain JavaScript loaded from captcha.infopeak.io and works on fully cached pages.

= What happens if the captcha service is unreachable? =

Verification fails closed: the protected form submission is rejected with an error message asking the visitor to try again.

= Does it support my language? =

The widget ships in 16 languages (English, German, French, Spanish, Italian, Dutch, Portuguese, Polish, Danish, Swedish, Norwegian, Finnish, Estonian, Czech, Romanian, Ukrainian) and picks the right one automatically from your site's language.

= Is there a free plan? =

Yes - 10,000 verifications per month, free forever. Paid plans start at 100,000 per month.

== Screenshots ==

1. The settings page: sitekey, secret, the forms to protect, and a link to create a free account.
2. A Contact Form 7 form. The widget verifies itself while the visitor writes, with nothing to click.
3. The classic WooCommerce checkout, protected in front of the order button.
4. Your InfoPeak Captcha account: the verifications that count this month, next to all challenges solved.
5. Each website gets its own key. Copy the sitekey and secret into the plugin.
6. The widget on the login form - verified automatically, no interaction needed.

== Changelog ==

= 1.8.1 =
* Formidable Forms: ready for Formidable's own InfoPeak Captcha option. A form that uses it (InfoPeak Captcha chosen as Formidable's captcha type, and a Captcha field on the form) is left to Formidable, with no second widget and no second check. All other Formidable forms keep this plugin's protection.
* A Formidable form where you placed the InfoPeak widget yourself no longer gets a second one.

= 1.8.0 =
* Fix: with WooCommerce active and "Lost password form" turned on, WooCommerce's own lost password form refused every request, so customers could not reset their password in the shop. It now has the widget and works.
* Fix: an administrator can send a password reset link from the Users screen again. Before, the lost password check refused it.
* New: protects the WooCommerce My Account login, registration and lost password forms, and the login form at checkout. They follow the Login form, Registration form and Lost password form settings. An account created while placing an order is checked once, together with the order.
* New: protects Mailchimp for WordPress sign-up forms. On by default; untick Mailchimp for WordPress under Settings → InfoPeak Captcha to turn it off. Forms that use Mailchimp for WordPress' own InfoPeak Captcha setting are left to it.
* If you use a page cache, clear it after updating. A page cached before the update has no widget, so its Mailchimp for WordPress form would be refused until the page is cached again.
* Tested with WordPress 7.1.5 and PHP 8.3: WooCommerce 11.3.1 (My Account forms, checkout login and creating an account at checkout, classic and Checkout block) and Mailchimp for WordPress 4.15.0 (shortcode and block, two forms on one page, a page served from a page cache, phone-sized screens).

= 1.7.0 =
* New: protects Ninja Forms with an InfoPeak Captcha field. Add the field to the forms you want protected in the form builder; forms without it are left as they are. The token is checked in Ninja Forms' own validation, before the submission is stored or any email is sent.
* New: protects MailPoet subscription forms of every kind: shortcode, block, widget, below posts and pages, pop-up, slide-in and fixed bar. The token is checked before the subscriber is saved and before any confirmation email. On by default; untick MailPoet under Settings → InfoPeak Captcha to turn it off. MailPoet's own CAPTCHA keeps working beside it; set it to Disabled under MailPoet → Settings → Advanced if you only want InfoPeak.
* New: protects the WooCommerce Checkout block, for guests and logged-in customers. The widget appears above Place order, and the token is checked before WooCommerce stores the customer's details, creates the order or takes payment. Express payments through WooPayments or Stripe are left to the wallet. The classic checkout is unchanged.
* If you use a page cache, clear it after updating. A page cached before the update has no widget, so its MailPoet form would be refused until the page is cached again.
* Tested with WordPress 7.1.5 and PHP 8.3: Ninja Forms 3.16.1, MailPoet 5.45.2 and WooCommerce 11.3.1 (Checkout block and classic checkout, paying by cheque and cash on delivery), including two forms on one page, a page served from a page cache and phone-sized screens. Express payments (Apple Pay, Google Pay, Link) were not tested.

= 1.6.0 =
* New: protects Forminator forms (the free version). The widget is added in front of the submit button, on the last page of a form with several pages, and the token is checked in Forminator's own check of the submission, before it is saved and before any email is sent. A visitor who corrects a mistake can send again without reloading the page. Polls and quizzes are not protected.
* Updating from 1.5.0 with Forminator active: the protection is on straight away for all your existing Forminator forms, as soon as your sitekey and secret are set. Nothing in the forms themselves is changed. If a form already has Forminator's own CAPTCHA field, both checks run; remove that field if you only want InfoPeak.
* To turn it off: Settings → InfoPeak Captcha, untick Forminator under Form plugins and save.
* If you use a page cache, clear it after updating. A page cached before the update has no widget, so its Forminator form would be refused until the page is cached again.
* Tested with Forminator 1.58.6: one-page and two-page forms, two forms on one page, a form that also has Forminator's Turnstile field, a page served from a page cache, and phone-sized screens.

= 1.5.0 =
* New: protects Formidable Forms Lite. The widget is added in front of the submit button of every form, and the token is checked in Formidable's own validation, before the entry is saved and before any email or other form action runs. It works with normal and AJAX submissions, and a visitor who corrects a mistake can send again without reloading the page.
* Updating from 1.4.0 with Formidable Forms active: the protection is on straight away for all your existing Formidable forms, as soon as your sitekey and secret are set. Nothing in the forms themselves is changed. If a form already has Formidable's own Captcha field, both checks run; remove that field if you only want InfoPeak.
* To turn it off: Settings → InfoPeak Captcha, untick Formidable Forms under Form plugins and save.
* If you use a page cache, clear it after updating. A page cached before the update has no widget, so its Formidable form would be refused until the page is cached again.
* Tested with Formidable Forms 7.1.1 (Lite): normal and AJAX submissions, a form shown again after it was sent, two forms on one page, a page served from a page cache, and phone-sized screens. Formidable Forms Pro (multi-page forms, editing entries) was not tested.

= 1.4.0 =
* New: protects the regular forms of Fluent Forms Free. The widget is added in front of the submit button, and the token is checked in Fluent Forms' own validation, before the entry is saved and before any email is sent. A visitor who corrects a mistake can send again without reloading the page. The used token is not stored with the entry.
* Updating from 1.3.0 with Fluent Forms active: the protection is on straight away for all your existing regular Fluent Forms forms, as soon as your sitekey and secret are set. Nothing in the forms themselves is changed. Conversational forms are left as they are. If a form already uses Fluent Forms' own reCAPTCHA, hCaptcha or Turnstile field, both checks run; remove that field from the form if you only want InfoPeak.
* To turn it off: Settings → InfoPeak Captcha, untick Fluent Forms under Form plugins and save.
* If you use a page cache, clear it after updating. A page cached before the update has no widget, so its Fluent Forms form would be refused until the page is cached again.
* Tested with Fluent Forms 6.2.17 (free): AJAX submissions, two forms on one page, a page served from a page cache, and phone-sized screens. Multi-step forms (Fluent Forms Pro) were not tested.
* Gravity Forms: tested again with Gravity Forms 3.2.3.1 on WordPress 7.1.5 and PHP 8.4: normal and AJAX submissions, multi-page forms with file uploads, GFAPI::submit_form() and a form in another language than the site.
* Fix: a Gravity Forms form set to Danish on a site in another language now shows the captcha's error messages in Danish. Before, they were in English, because WordPress could not read the plugin's Danish translation file this way.
* Under the hood: each form plugin's support now lives in its own file and is only loaded when that form plugin is active. Nothing changes on your forms.

= 1.3.0 =
* New: protects Gravity Forms. Turn it on form by form under Form Settings, InfoPeak Captcha. Forms you have not turned it on for are not changed, so you can move one form at a time from another captcha. If a form is in another language than its page, choose the captcha language there, and the widget and its error messages use that language.
* The token is checked in Gravity Forms' own validation, before the entry is saved and before any notification is sent. This also covers submissions made with GFAPI::submit_form(). A visitor who corrects a mistake can send again without reloading the page.
* Tested with Gravity Forms 3.2.2: normal submissions (POST) and AJAX forms (Gravity Forms' iframe method), multi-page forms and file uploads, and side by side with the Gravity Forms reCAPTCHA Add-On 2.2.3 while moving a form over.
* The messages visitors see when a captcha check fails are now also in Danish.

= 1.2.3 =
* The settings page now sends you to the InfoPeak Captcha sign-up, in your WordPress language, and lands you in the Captcha console where your sitekey and secret are. Before, it opened the general InfoPeak sign-up. A "sign in" link takes existing users straight to their keys.
* New on the settings page: a short note for agencies about the InfoPeak partner programme.
* The plugin's homepage link now points to the InfoPeak Captcha product page.

= 1.2.2 =
* The script that renews the token after a submit now lists jQuery as a dependency of the widget script, so it also works on pages where jQuery was not already loaded.
* When your InfoPeak Captcha quota and its reserve are used up, visitors now see a clear message ("This form cannot check your message right now...") instead of "Captcha verification failed. Please try again.", which would not help them.

= 1.2.1 =
* Jetpack Forms: when the widget has been pasted into the form by hand, the plugin now still asks it for a fresh token after each submit, so a visitor can try again without reloading the page.

= 1.2.0 =
* New: protects Jetpack Forms. The widget is added to every Jetpack form and the token is verified on the server before the message is sent. A form that already contains the widget is left as it is.

= 1.1.0 =
* Contact Form 7: the widget is added to every form, and submissions without a valid token are marked as spam. Place it yourself with the [infopeak_captcha] tag if you prefer.
* WPForms: the widget is added to every form, including AJAX forms.
* WooCommerce: protects the classic checkout.
* After a form is sent without leaving the page, the widget fetches a fresh token automatically.

= 1.0.0 =
* Initial release: login, registration, lost-password and comment protection.

== Upgrade Notice ==

= 1.8.1 =
Prepares the Formidable Forms protection for Formidable's own InfoPeak Captcha option, so the two never check the same form twice.

= 1.8.0 =
Fixes WooCommerce's lost password form, which refused every request when "Lost password form" was on. Adds protection for the WooCommerce My Account forms and Mailchimp for WordPress sign-up forms. Clear your page cache after updating.

= 1.7.0 =
Adds protection for Ninja Forms (add the field to a form), MailPoet subscription forms and the WooCommerce Checkout block. MailPoet and the Checkout block are protected right after the update; untick them under Settings → InfoPeak Captcha to turn them off. Clear your page cache after updating.

= 1.6.0 =
Adds protection for Forminator forms, on for all forms right after the update (untick it under Settings → InfoPeak Captcha to turn it off). Clear your page cache after updating.

= 1.5.0 =
Adds protection for Formidable Forms Lite, on for all forms right after the update (untick it under Settings → InfoPeak Captcha to turn it off). Clear your page cache after updating.

= 1.4.0 =
Adds protection for Fluent Forms Free, on for all regular forms right after the update (untick it under Settings → InfoPeak Captcha to turn it off). Clear your page cache after updating.

= 1.3.0 =
Adds protection for Gravity Forms, turned on form by form. Nothing changes on your forms until you turn it on.

= 1.2.3 =
The settings page now takes you straight to the InfoPeak Captcha sign-up and your keys.

= 1.2.2 =
Makes sure jQuery is loaded together with the widget, so the token is renewed after a submit on every page.

= 1.2.1 =
Improves Jetpack Forms when the widget was added to the form by hand.

= 1.2.0 =
Adds protection for Jetpack Forms. Turned on automatically when Jetpack is installed.

= 1.1.0 =
Adds protection for Contact Form 7, WPForms and WooCommerce checkout. Turned on automatically for the plugins you have installed.

= 1.0.0 =
Initial release.
