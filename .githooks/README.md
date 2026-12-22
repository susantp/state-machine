# Local dependency checks

Run `git config --local core.hooksPath .githooks` once per clone after checking for existing hooks. If you already use a hook manager, call `.githooks/pre-commit` from your existing hook instead.

The hook audits staged manifest and lockfile pairs in a temporary directory. Unrelated commits skip the check. Requires Composer for PHP changes and npm for JavaScript changes. Only the changed ecosystem runs. Advisory services require network access. Failed checks stop the commit.
