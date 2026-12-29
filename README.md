# Magento 2 Payflow Guard

Free Magento 2 module from M-Connect Media. It stops forged PayPal Payflow Pro responses from sending "Payment Transaction Failed" emails on stores that do not use Payflow Pro.

- Product page: [mconnectmedia.com/magento-2-payflow-guard.html](https://www.mconnectmedia.com/magento-2-payflow-guard.html)
- Background, patches and how to check a store: [Getting a Magento payment transaction failed email every day?](https://www.mconnectmedia.com/blog/magento-payment-transaction-failed-email/)

## The problem

Many Magento store owners now get daily "Payment Transaction Failed" emails for guest orders they never saw. The amount can be 0.00, and the address fields hold odd text such as `{{depend ...}}` or `{{var ...}}`.

These emails are not real payments. Bots send a fake "declined" Payflow Pro response for an empty guest cart. Magento treats it as a failed payment and emails the store. The bots use two entry points:

| Entry point | Used by |
|---|---|
| GraphQL mutation `handlePayflowProResponse` | Headless and PWA checkouts with Payflow Pro |
| `POST /paypal/transparent/response/` | Luma checkout with Payflow Pro |

Both stay open even when Payflow Pro is turned off in the admin. The template text in the address fields is part of probing for CVE-2026-75650 ("StyleSmuggler"), a template injection flaw in Magento 2.4.4 to 2.4.9. See the [Sansec research](https://sansec.io/research/stylesmuggler-0day) for details.

## What this module does

- When Payflow Pro is **disabled** for the store view, `handlePayflowProResponse` returns "This payment method is not available." and `/paypal/transparent/response/` returns 404. No failure is recorded and no email is sent.
- When Payflow Pro is **enabled**, both entry points work exactly as before.
- Each blocked request is written to `var/log/payflow_guard.log` with the entry point and the client IP.

It adds two plugins and changes no core files. There is no admin setting: the guard follows the existing `payment/payflowpro/active` value per store view.

## What it does not do

**This module is not a fix for CVE-2026-75650.** It closes one route the attack uses and stops the fake emails. The template injection flaw itself is fixed only by Adobe's security patches. Install them as well:

- Adobe security bulletin [APSB26-146](https://experienceleague.adobe.com/en/docs/commerce-knowledge-base/kb/announcements/commerce-apsb26-146) (hotfix VULN-39341)
- The later Adobe security update for the bypass of that hotfix (CVE-2026-103849, see the [Sansec write-up](https://sansec.io/research/blockstrap-magento-rce))

If your store has received these emails, also check it for signs of compromise using the indicators in the Sansec research.

## Requirements

| | |
|---|---|
| Magento | Open Source or Adobe Commerce 2.4.4 or later |
| Tested on | 2.4.8 |
| PHP | 7.4 or later (any version your Magento release supports) |
| Modules | `Magento_Paypal`, `Magento_PaypalGraphQl` |

<!-- mcm-screenshots:start -->
## Video guide

[![Payflow Guard for Magento 2 video guide](docs/guide-poster.jpg)](docs/guide.mp4)

Click the image to watch the video guide (MP4).

## Screenshots

![Payflow Guard for Magento 2: Payflow Pro is turned off](docs/payflow-pro-off.png)
*Payflow Pro is turned off* Payflow Guard has no settings of its own. It reads this Enable this Solution switch for Payflow Pro, and blocks Payflow responses on every store view where it is set to No.

![Payflow Guard for Magento 2: A forged decline gets a 404](docs/storefront-route-404.png)
*A forged decline gets a 404* A bot posts a fake declined Payflow response to /paypal/transparent/response/. The store answers 404, so Magento never records a failed payment or sends the email.

![Payflow Guard for Magento 2: The GraphQL route is closed too](docs/graphql-route-blocked.png)
*The GraphQL route is closed too* The same fake payload sent to the handlePayflowProResponse mutation gets "This payment method is not available." back. Headless and PWA checkouts get the same protection.

![Payflow Guard for Magento 2: Every blocked request is logged](docs/blocked-requests-log.png)
*Every blocked request is logged* var/log/payflow_guard.log gets one line per blocked request, with the entry point and the client IP, so you can see how often bots try.

![Payflow Guard for Magento 2, step by step](docs/flow.gif)

<!-- mcm-screenshots:end -->

## Install with Composer

```bash
composer config repositories.mconnect-payflow-guard vcs https://github.com/mcsventures/magento2-payflow-guard
composer require mconnect/module-payflow-guard:^1.0
bin/magento module:enable Mconnect_PayflowGuard
bin/magento setup:upgrade
bin/magento setup:di:compile        # production mode only
bin/magento cache:flush
```

## Install manually

Copy the repository contents to `app/code/Mconnect/PayflowGuard`, then run the same `bin/magento` commands as above.

## Check that it works

With Payflow Pro disabled, run this from any machine. Replace the domain with yours:

```bash
curl -s -o /dev/null -w "%{http_code}\n" -X POST https://your-store.com/paypal/transparent/response/ -d "RESULT=12"
```

It prints `404` when the guard is active. Blocked attempts appear in `var/log/payflow_guard.log`.

## Uninstall

```bash
bin/magento module:disable Mconnect_PayflowGuard
composer remove mconnect/module-payflow-guard
bin/magento setup:upgrade
bin/magento cache:flush
```

## Support

This module is free under the MIT license and comes without warranty. Report problems in [GitHub issues](https://github.com/mcsventures/magento2-payflow-guard/issues).

M-Connect Media builds and maintains Magento 2 stores and extensions. If you need help patching or checking a store, see our [Magento security audit](https://www.mconnectmedia.com/magento-security-audit) and [Magento support plans](https://www.mconnectmedia.com/magento-support-services).

## Related data

CVE-2026-75650 is one of six Magento holes that CISA, the US cyber security agency, lists as used in real attacks. All 436 published from 2015 to 2026 are in [magento-vulnerability-data](https://github.com/mcsventures/magento-vulnerability-data), as CSV files.

## More free extensions from M-Connect Media

- Store Health Check: [GitHub](https://github.com/mcsventures/magento2-store-health-check) | [Product page](https://www.mconnectmedia.com/magento-2-store-health-check.html)

- Spam Registration Blocker: [GitHub](https://github.com/mcsventures/magento2-spam-registration-blocker) | [Product page](https://www.mconnectmedia.com/magento-2-spam-registration-blocker.html)

- Admin Login Alert: [GitHub](https://github.com/mcsventures/magento2-admin-login-alert) | [Product page](https://www.mconnectmedia.com/magento-2-admin-login-alert.html)

- Cron Watchdog: [GitHub](https://github.com/mcsventures/magento2-cron-watchdog) | [Product page](https://www.mconnectmedia.com/magento-2-cron-watchdog.html)

- Security Headers: [GitHub](https://github.com/mcsventures/magento2-security-headers) | [Product page](https://www.mconnectmedia.com/magento-2-security-headers.html)

- Log and DB Cleaner: [GitHub](https://github.com/mcsventures/magento2-log-db-cleaner) | [Product page](https://www.mconnectmedia.com/magento-2-log-db-cleaner.html)

- Layered Navigation Noindex: [GitHub](https://github.com/mcsventures/magento2-layered-nav-noindex) | [Product page](https://www.mconnectmedia.com/magento-2-layered-nav-noindex.html)

- CMS Script Watch: [GitHub](https://github.com/mcsventures/magento2-cms-script-watch) | [Product page](https://www.mconnectmedia.com/magento-2-cms-script-watch.html)

- Admin Account Alert: [GitHub](https://github.com/mcsventures/magento2-admin-account-alert) | [Product page](https://www.mconnectmedia.com/magento-2-admin-account-alert.html)

- CSP Report Collector: [GitHub](https://github.com/mcsventures/magento2-csp-report-collector) | [Product page](https://www.mconnectmedia.com/magento-2-csp-report-collector.html)

- Failed Payment Log: [GitHub](https://github.com/mcsventures/magento2-failed-payment-log) | [Product page](https://www.mconnectmedia.com/magento-2-failed-payment-log.html)

- Pending Order Cancel: [GitHub](https://github.com/mcsventures/magento2-pending-order-cancel) | [Product page](https://www.mconnectmedia.com/magento-2-pending-order-cancel.html)

- Email Log: [GitHub](https://github.com/mcsventures/magento2-email-log) | [Product page](https://www.mconnectmedia.com/magento-2-email-log.html)

- CMS Revision History: [GitHub](https://github.com/mcsventures/magento2-cms-revision-history) | [Product page](https://www.mconnectmedia.com/magento-2-cms-revision-history.html)

- Low Stock Digest: [GitHub](https://github.com/mcsventures/magento2-low-stock-digest) | [Product page](https://www.mconnectmedia.com/magento-2-low-stock-digest.html)

- Guest Cart Guard: [GitHub](https://github.com/mcsventures/magento2-guest-cart-guard) | [Product page](https://www.mconnectmedia.com/magento-2-guest-cart-guard.html)

- Admin Action Log: [GitHub](https://github.com/mcsventures/magento2-admin-action-log) | [Product page](https://www.mconnectmedia.com/magento-2-admin-action-log.html)

- Admin Session Manager: [GitHub](https://github.com/mcsventures/magento2-admin-session-manager) | [Product page](https://www.mconnectmedia.com/magento-2-admin-session-manager.html)

- Category Mass Assign: [GitHub](https://github.com/mcsventures/magento2-category-mass-assign) | [Product page](https://www.mconnectmedia.com/magento-2-category-mass-assign.html)

- Order Fraud Hold: [GitHub](https://github.com/mcsventures/magento2-order-fraud-hold) | [Product page](https://www.mconnectmedia.com/magento-2-order-fraud-hold.html)

- Guest Coupon Limit: [GitHub](https://github.com/mcsventures/magento2-guest-coupon-limit) | [Product page](https://www.mconnectmedia.com/magento-2-guest-coupon-limit.html)

- Order Comment Author: [GitHub](https://github.com/mcsventures/magento2-order-comment-author) | [Product page](https://www.mconnectmedia.com/magento-2-order-comment-author.html)

- Group Minimum Order: [GitHub](https://github.com/mcsventures/magento2-group-minimum-order) | [Product page](https://www.mconnectmedia.com/magento-2-group-minimum-order.html)

- Salable Qty Fixer: [GitHub](https://github.com/mcsventures/magento2-salable-qty-fixer) | [Product page](https://www.mconnectmedia.com/magento-2-salable-qty-fixer.html)

- Promo Mass Actions: [GitHub](https://github.com/mcsventures/magento2-promo-mass-actions) | [Product page](https://www.mconnectmedia.com/magento-2-promo-mass-actions.html)

All our Magento 2 extensions: https://www.mconnectmedia.com/magento-2-extensions.html
