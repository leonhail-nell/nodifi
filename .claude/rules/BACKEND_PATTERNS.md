# Backend Development Patterns

## Controller Location Logic

When creating/finding controllers:

- **Domain-specific controllers**: `app/{Domain}/Http/Controllers/` or `app/{Domain}/Controllers/`

## Action Location Logic

When creating/finding actions:

- **Global actions**: `app/Actions/{Feature}/`
- **Domain actions**: `app/{Domain}/Actions/`
- **ApplicationForms actions**: `app/ApplicationForms/{Subdomain}/Actions/`

## Request Location Logic

When creating/finding form requests:

- **API requests**: `app/Http/Requests/Api/{Feature}/`
- **Domain requests**: `app/{Domain}/Http/Requests/`

## DTO Location Logic

When creating/finding DTOs:

- **Global DTOs**: `app/Data/{Feature}/`
- **Domain DTOs**: `app/{Domain}/Data/`
- **Response DTOs**: `app/{Domain}/Data/Responses/`

## Common Base Classes

| Type        | Base Class    | Import                                   |
| ----------- | ------------- | ---------------------------------------- |
| FormRequest | `FormRequest` | `Illuminate\Foundation\Http\FormRequest` |
| DTO         | `Data`        | `\App\Data\Data`                         |
| Model       | `Model`       | `\App\Models\Model`                      |
| Job         | `Job`         | (implements `ShouldQueue`)               |

## Common Traits

| Trait         | Purpose         | Location                                            |
| ------------- | --------------- | --------------------------------------------------- |
| `HasFactory`  | Model factories | `Illuminate\Database\Eloquent\Factories\HasFactory` |
| `SoftDeletes` | Soft deletion   | `Illuminate\Database\Eloquent\SoftDeletes`          |
| `Searchable`  | Scout search    | `Laravel\Scout\Searchable`                          |

## Database Connection Usage

```php
// Specify connection in model
protected $connection = 'quotes';

// Specify connection in query
DB::connection('knowledge')->table('articles');

// Available connections: mysql (default), quotes, knowledge
```

## Event/Listener Pattern

```php
// Events: app/Events/
event(new ApplicationCreated($application));

// Listeners: app/Listeners/
// Registered in: app/Providers/EventServiceProvider.php
```

## Job Dispatch Pattern

```php
// Dispatch job
dispatch(new ProcessApplication($application));

// Dispatch with delay
dispatch(new SendNotification($user))->delay(now()->addMinutes(5));

// Jobs location: app/Jobs/
```
