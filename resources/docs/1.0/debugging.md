# Debugging

In traditional full-stack Laravel applications, one might use [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) for debugging the application.

Given that we have a separate API and that this application is an API only, with exception to [tenant administration]({{route}}/{{version}}/setup), there is nowhere to display the debugbar output when interacting with the API.

Tools like [Laravel Ray](https://myray.app/) are useful for bespoke debugging in place of something like `dd()` or `dump()` that would interrupt execution of the API.
