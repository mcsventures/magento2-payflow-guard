# Changelog

## 1.0.2 (2026-12-19)
- Blocked requests are now written only to `var/log/payflow_guard.log`. In 1.0.1 each line was also copied to `system.log` and `debug.log`, because the module's logger picked up Magento's default log handlers.

## 1.0.1 (2026-12-02)
- Fix the PSR-4 namespace in composer.json. 1.0.0 could not be installed with Composer.

## 1.0.0 (2026-12-02)
- First release.
- Refuse the `handlePayflowProResponse` GraphQL mutation when Payflow Pro is disabled for the store view.
- Return 404 on `/paypal/transparent/response/` when Payflow Pro is disabled.
- Log blocked requests to `var/log/payflow_guard.log`.
