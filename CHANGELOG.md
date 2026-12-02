# Changelog

## 1.0.0 (2026-12-02)
- First release.
- Refuse the `handlePayflowProResponse` GraphQL mutation when Payflow Pro is disabled for the store view.
- Return 404 on `/paypal/transparent/response/` when Payflow Pro is disabled.
- Log blocked requests to `var/log/payflow_guard.log`.
