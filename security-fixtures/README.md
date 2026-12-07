# Security scan fixtures

These files are **deliberately vulnerable**. They exist only so the PHP
security scan workflow has something to find. Never deploy or copy them.

Each folder mirrors the layout the workflow expects for one `platform` value.
To prove the workflow end to end, open a pull request that changes a line in
one of these files and check that the finding shows on the PR.
