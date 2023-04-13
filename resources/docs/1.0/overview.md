# Overview

---

- [Things to know](#things-to-know)
  - [Working with dates](#working-with-dates)

<a name="things-to-know"></a>
## Things to know

<a name="working-with-dates"></a>
### Working with dates

To ensure consistency and correctnesss of dates across the application, we instruct the framework to use immutable dates.

Internally, such as with date casting in Eloquent models, Laravel will handle this for us and there is nothing specific to consider as the public API is the same as mutable dates (Laravel's default).

If, however, you need to work with dates in other contexts - such as when manipulating dates, calculating intervals, etc. - it is important that you use the `Illuminate\Support\Facades\Date` facade.

This facade acts as a proxy to the `Illuminate\Support\Carbon` class, which will use `Carbon\CarbonImmutable` under the hood.

All date interaction should take place here.

