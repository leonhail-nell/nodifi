# Debugging

In traditional full-stack Laravel applications, one might use [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) for debugging the application.

Given that we have a separate API and that this application is an API only, with exception to [tenant administration]({{route}}/{{version}}/setup), there is nowhere to display the debugbar output when interacting with the API.

Tools like [Laravel Ray](https://myray.app/) are useful for bespoke debugging in place of something like `dd()` or `dump()` that would interrupt execution of the API, but for a more comprehensive debugging experience we use [Laravel Telescope](https://laravel.com/docs/6.x/telescope).

<a name="laravel-telescope"></a>
## Laravel Telescope

Laravel Telescope is a realtime deubgging tool that allows you to watch request flowing into the application, the exceptions, queries, and responses being returned, and is a perfect companion for local development of an API-only application.

> {danger}
> Whilst it is possible to run Telescope in production, and can be a useful tool for debugging an application under production load, it is not advisable due to it being quite easy to grind an application to halt under load.

<a name="laravel-telescope-setup"></a>
### Setup

Telescope is included in our project as a dev dependency, and will be automatically installed by composer whenever `composer install` is run.

There are some setup steps specific to our usage of Telescope you must follow.

> {info}
> Our configuration of Telescope requires that the `sqlite` extension be enabled in PHP to function.

First of all, you will need to add two variables to your `.env` file.

```bash
TELESCOPE_ENABLED=true
TELESCOPE_DB_CONNECTION=telescope
```

Next, you will need to create a blank `telescope.sqlite` file. On macOS and Linux-based systems, you can use `touch`.

```bash
touch database/telescope.sqlite
```

Lastly, run the database migrations for Telescope.

```bash
php artisan migrate --database=telescope
```

You will now be able to view Telescope in your browser from <a href="/telescope">/telescope</a>.

<a name="laravel-telescope-testing"></a>
### Testing

As Telescope records a lot of data about each application request, it is disabled by default for testing using the `php` configuration block of `phpunit.example.xml`. 

You may change this as necessary for your own purposes when testing in your local `phpunix.xml` file, but note that it can slow down your test suite significantly.
