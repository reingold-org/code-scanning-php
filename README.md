# code-scanning

A shared GitHub Actions workflow that scans PHP projects for security problems.

In a project that uses it, every pull request and every push to `main` is
scanned for security problems in PHP code. Findings do not block a merge
unless the project sets `fail_on`.

Where they appear depends on whether the repository has GitHub code scanning,
which is free on public repositories and part of the paid Code Security
product on private ones. The workflow checks on each run:

- **With code scanning:** on the pull request diff and under
  **Security > Code scanning**, and in the run summary.
- **Without it:** in the run summary, with the raw results attached to the run
  as a `php-security-scan-<platform>` download.

Dependency review has the same licensing and is skipped where the repository
does not support it.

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
| `fail_on` | lowest severity that fails the check: `none`, `error`, `warning` or `note` | `none` |
| `code_scanning` | `auto` uploads to code scanning when the repository has it; `true` always uploads and fails if it cannot; `false` never uploads | `auto` |
| `dependency_review` | `auto` runs dependency review when the repository supports it; `true` always runs it and fails if it cannot; `false` turns it off | `auto` |

Default paths, chosen to cover the team's own code and skip core and vendor code:

- `magento`: `app/code`, `app/design`
- `wordpress`: `wp-content/themes`, `wp-content/plugins`, `wp-content/mu-plugins`
- `drupal`: `web/modules/custom`, `web/themes/custom`
- `generic`: the whole repository except `vendor/`

WordPress projects usually keep third-party plugins next to their own, so set
`paths` to the project's own theme and plugin folders.

## Severity

Each finding carries the severity its scanner gave it: `error`, `warning` or
`note`. It is shown in the run summary and the pull request comment, most
severe first. The two scanners do not mean quite the same thing by it. Semgrep's
comes from the rule author's view of how serious the problem is;
PHP_CodeSniffer's comes from the platform's coding standard.

`fail_on` fails the check when any finding at that severity or above is left
in the scanned paths, whether or not the pull request introduced it:
`error` fails on errors only, `warning` on errors and warnings, and `note` on
everything.

## Requirements

- For results under **Security > Code scanning** and for dependency review:
  Code Security and the dependency graph are enabled on the repository.
  Without them the scan still runs and reports in the run summary.
- The calling job grants the four permissions shown above even where code
  scanning is unavailable; GitHub refuses to start the workflow otherwise.
- The organisation's allowed Actions list includes `shivammathur/setup-php`.
- This repository's Actions access setting allows other repositories in the
  organisation to use its workflows (Settings > Actions > General > Access).
  Until that is switched on, a project needs its own copy of
  `php-security-scan.yml` and calls it with
  `uses: ./.github/workflows/php-security-scan.yml`.

## Sample files

`security-fixtures/` holds deliberately vulnerable code used to prove the scan
works. This repository's own `security.yml` scans it once per platform.
