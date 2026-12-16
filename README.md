# Third Party Login Only (STCN candidate)

Enforces third-party-only sign-in using FoF OAuth. Test on an isolated installation with an administrator recovery account. Verify password and token rejection for ordinary users even with the last provider disabled. Review provider email synchronization policy separately. Copyright 2021 V17 Development.

`v17development/flarum-third-party-login-only` · `0.2.0-dev` · extension ID `v17development-third-party-login-only`

Requires Flarum `2.0.2` and PHP `^8.3` through Core. Development baseline is Core 2.0.2 and PHP 8.5. Additional Composer requirements include `fof/oauth 2.0.2`.

SmartTeachCN maintains this independent port of [v17development/flarum-third-party-login-only](https://github.com/v17development/flarum-third-party-login-only/tree/5d4a7edf6079d9830fd347b862db418b71eaa93f). The original package name and extension ID preserve compatibility. Do not install it alongside the upstream package. Report port issues here.

## Install from source

Use a disposable Flarum installation first. Back up the database and assets before enabling. From the forum root, place the checkout in a sibling directory and select a reviewed commit. Keep the checkout available to Composer.

```sh
git clone --branch main https://github.com/SmartTeachCN/flarum-third-party-login-only.git ../flarum-third-party-login-only
read -r -p "Reviewed commit SHA " revision
git -C ../flarum-third-party-login-only checkout --detach "${revision:?}"
composer config repositories.flarum-third-party-login-only path ../flarum-third-party-login-only
composer require "v17development/flarum-third-party-login-only:0.2.0-dev"
php flarum extension:enable v17development-third-party-login-only
php flarum migrate -n
php flarum cache:clear
```

## Development and checks

Run `composer validate --no-check-publish` and `git ls-files -z '*.php' | xargs -0 -n 1 php -l` in the checkout. The extension uses its source files directly. No Node build is required.

Before publishing, repeat the functional checks above in a fresh forum and record the exact commit and dependency lock. This development checkout carries no stable release designation.

## License

[MIT](LICENSE.md). Retain all applicable third-party notices.
