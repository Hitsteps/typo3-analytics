# Changelog

## 1.0.0

- Add a TYPO3 13.4 Composer extension with site-scoped settings.
- Inject the asynchronous Hitsteps loader on eligible public HTML responses.
- Respect disabled and invalid configurations, backend paths, non-HTML responses, non-GET requests and error statuses.
- Detect existing current and legacy Hitsteps loaders.
- Provide blocked-script consent integrations for dp_cookieconsent and we_cookie_consent/Klaro; default to normal loading.
