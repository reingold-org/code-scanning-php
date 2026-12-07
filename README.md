# code-scanning

A shared GitHub Actions workflow that scans PHP projects for security problems.

In a project that uses it, every pull request and every push to `main` is
scanned for security problems in PHP code. Findings appear on the pull request diff and under
**Security > Code scanning**. They never block a merge.

The scan is a shared workflow, `.github/workflows/php-security-scan.yml`. It runs:

- **Semgrep** with public PHP security rules, on every platform.
- **PHP_CodeSniffer** with the security rules from the platform's own coding
  standard (Magento, WordPress or Drupal).
- **GitHub dependency review**, which flags vulnerable Composer packages a
  pull request introduces.

## Using it in a project

Add a workflow like this to the project:

```yaml
name: Security

on:
  pull_request:
  push:
    branches: [main]

permissions: {}

jobs:
  php-security-scan:
    permissions:
      actions: read
      contents: read
      security-events: write
      pull-requests: write
    uses: rg-afsvc/code-scanning/.github/workflows/php-security-scan.yml@main
    with:
      platform: magento
```

| Setting | Values | Default |
|---|---|---|
| `platform` | `magento`, `wordpress`, `drupal`, `generic` | `generic` |
| `paths` | space-separated paths to scan | see below |
| `summary_comment` | `true` to also post one summary comment on the PR | `false` |
| `php_version` | PHP version used to run PHP_CodeSniffer | `8.3` |
| `dependency_review` | `false` to turn dependency review off | `true` |

Default paths, chosen to cover the team's own code and skip core and vendor code:

- `magento`: `app/code`, `app/design`
- `wordpress`: `wp-content/themes`, `wp-content/plugins`, `wp-content/mu-plugins`
- `drupal`: `web/modules/custom`, `web/themes/custom`
- `generic`: the whole repository except `vendor/`

WordPress projects usually keep third-party plugins next to their own, so set
`paths` to the project's own theme and plugin folders.

## Requirements

- Code Security and the dependency graph are enabled on the repository.
- The organisation's allowed Actions list includes `shivammathur/setup-php`.
- This repository's Actions access setting allows other repositories in the
  organisation to use its workflows (Settings > Actions > General > Access).
  Until that is switched on, a project needs its own copy of
  `php-security-scan.yml` and calls it with
  `uses: ./.github/workflows/php-security-scan.yml`.

## Sample files

`security-fixtures/` holds deliberately vulnerable code used to prove the scan
works. This repository's own `security.yml` scans it once per platform.
