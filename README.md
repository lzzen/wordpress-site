# Lzzen WordPress Site

This repository contains only project-owned WordPress code and its automated tests.
WordPress core is installed and maintained separately on each environment.

## Tracked code

- `wp-content/themes/lzzen-relay`: custom site theme
- `wp-content/plugins`: custom plugins, when added
- `tests/e2e`: Playwright browser and repository tests
- `.github`: agent issue form and CI workflows

## Test

```powershell
$env:TEST_BASE_URL = 'http://wp-test.43.134.226.140.nip.io'
npm ci
npm test
```

Development branches use `agent/issue-N`. The server Cursor Agent deploys custom
themes and plugins to staging, then the Windows runner executes the test workflow.
