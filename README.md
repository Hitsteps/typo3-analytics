# Hitsteps Analytics for TYPO3

Add Hitsteps visitor analytics to a TYPO3 site with a small Composer extension. Hitsteps can help you understand where visitors arrive from and how they move through your pages.

## Requirements

- TYPO3 13.4
- PHP 8.2 or newer
- Composer

## Install

```sh
composer require hitsteps/typo3-analytics
```

Add the **Hitsteps Analytics** site set to your TYPO3 site configuration. In Site Management, open the site settings and configure:

- **Enable Hitsteps Analytics**: enabled
- **Hitsteps site code**: the 32-character hexadecimal site code. During Hitsteps Setup, open the tracking-code page for this site. **Copy code** copies the full snippet; use the 32 characters after `code=`. **Copy API key** copies the 37-character key; use its first 32 characters. With dashboard access, the **Tracking Code** section shows the same values.

Flush the site caches so the new settings apply:

```sh
vendor/bin/typo3 cache:flush
```

The extension adds one asynchronous Hitsteps loader before the closing `</head>` on successful public HTML GET pages. Backend, API/JSON, error, non-HTML, disabled and invalid-code responses are left unchanged. Existing Hitsteps loaders on either the current or legacy host are detected to avoid adding a duplicate.

## Verify your first visit

1. Open one public page of your site in a private window. Follow your site's consent settings: with **dp_cookieconsent** or **we_cookie_consent / Klaro**, allow the configured category or service first. In those opt-in modes, no request to Hitsteps starts before that choice.
2. Finding `hitsteps.dev` in the page source shows that the script was added; it does not confirm a counted visit. **Code found. Waiting for your first recorded visit…** means the script was detected, not yet counted.
3. Check that Hitsteps recorded your visit:
   - If your dashboard is available, open the live dashboard and look for your visit.
   - If your dashboard is locked and you signed up directly within the last seven days, return to the Hitsteps Setup tracking-code page and look under **Verify installation** for **First visit recorded**.
   - If the seven-day setup window has passed and your dashboard is locked, follow the access steps in Hitsteps, then make a fresh visit and check the dashboard.

## Uninstall

Disable the extension in Site Settings, remove `hitsteps/typo3-analytics` from the site's `dependencies` list, and remove any `hitstepsAnalytics.*` values from `config/sites/<site-identifier>/settings.yaml`. Then run:

```sh
composer remove hitsteps/typo3-analytics
```

Removing the Composer package while a site still depends on its Site Set leaves that site configuration invalid.

## Consent managers

The site set includes an optional consent-manager mode. **None** (the default) loads the tracker normally. Choose **dp_cookieconsent** and enter its category, such as `statistics`, to emit a blocked `type="text/plain"` script with `data-cookieconsent` and `data-src`. Choose **we_cookie_consent / Klaro** and enter the exact configured service name to emit Klaro's blocked-script attributes (`type="text/plain"`, `data-type="text/javascript"`, `data-name` and `data-src`). In either opt-in mode, no request to Hitsteps starts until the installed manager accepts that category or service. The extension stores no visitor data locally.

## Try Hitsteps

[Create a Hitsteps account](https://www.hitsteps.com/register.php?utm_source=typo3&utm_medium=extension&utm_campaign=typo3_ter) to explore visitor analytics, heatmaps and session recordings for your site.

## Configuration without the Site Settings editor

The same settings can be written to `config/sites/<site-identifier>/settings.yaml`:

```yaml
hitstepsAnalytics.enabled: true
hitstepsAnalytics.siteCode: 0123456789abcdef0123456789abcdef
hitstepsAnalytics.consentMode: dp_cookieconsent
hitstepsAnalytics.consentValue: statistics
```

Keep the site code private to your site configuration. The loader fails closed when the code is missing or malformed.
