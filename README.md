# Finding bugs in Blade templates with Psalm

A small Laravel 13 app with bugs in its Blade templates. It shows how [Psalm](https://psalm.dev) and its [Laravel plugin](https://github.com/psalm/psalm-plugin-laravel) report them.

**The bugs are intentional, including an XSS hole. Do not deploy this app.**

## Run it

```bash
composer install
vendor/bin/psalm-laravel analyze                     # no errors: templates are not checked
vendor/bin/psalm-laravel analyze --blade             # XSS and broken enum cases
vendor/bin/psalm-laravel blade:annotate              # writes @var blocks into posts/index.blade.php
vendor/bin/psalm-laravel analyze --blade             # also reports the misspelled method
```

`git checkout resources/views` removes the generated `@var` blocks.

To see the misspelled `view()` key, turn on the experimental check for one run:

```bash
vendor/bin/psalm-laravel analyze --blade --show-info=true | grep -A1 MissingViewData
```

## What to look at

| File | Bug | Reported |
|---|---|---|
| `resources/views/posts/index.blade.php` | `{!! $search !!}` prints request input (XSS) | `TaintedHtml` |
| `resources/views/posts/index.blade.php` | `PostStatus::Publishd` does not exist | `UndefinedConstant` |
| `resources/views/posts/index.blade.php` | `$post->sumary()` does not exist | `UndefinedMagicMethod`, after `blade:annotate` |
| `resources/views/posts/archive.blade.php` | `PostStatus::Archived` does not exist, and no `view()` call renders this template | `UndefinedConstant` |
| `app/Http/Controllers/PostController.php` | `preview()` passes `previev` instead of `preview` | `MissingViewData`, experimental |
| `resources/views/posts/show.blade.php` | `$titel` is never passed | Not reported yet ([issue](https://github.com/psalm/psalm-plugin-laravel/issues/1827)) |

Checked with Laravel 13.49.0, Psalm 7.52.0 and plugin 4.34.1 (the versions in `composer.lock`).
