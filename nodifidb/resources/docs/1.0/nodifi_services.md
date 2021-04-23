# Nodifi Services

See API Docs for more information.

---

## Types

There are two types of services Nodifi provides, `query services` and `route services`. You can also have a service that can be run both in query or route, you'll just have to write the logic on it.

## How the Service System Works

1. The system works around the `Service` class that can be found in `App\Nodifi` directory. See file for more notes on it.
2. The services will be stored in the `App\Nodifi\Services` directory and should always end with the word `Service` (e.g. GreetingService)

### Query Services

1. Query services are run via a query parameter:

	`domain?run-greet`, `domain?run-greet=beautiful`

2. Query params are stored in the Service class via the NodifiServices middleware.

----------

You can copy and update this snippet of code to create your own query service.

```php
<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class GreetingService extends Service
{
    protected $name = 'greet';

    protected function runService()
    {
        $greeting = $this->data();
        $name = $this->paramValue() ?? 'there';

        dd("$greeting $name.");
    }
}
```

You can then implement it by creating an instance of your service wherever you need it called and calling its `run()` function .

e.g.

```php
$greetingService = new GreetingService("Hello"); // "Hello" would be the $this->data() value
$greetingService->run();

```

Here are sample output:

1. `domain?run-greet` -> "Hello there."
2. `domain?run-greet=beautiful` -> "Hello beautiful."

### Route Services

Route services are run via a **POST** route. Additional information **SHOULD** be provided via the request body.

e.g. `[POST] domain/run/greet`

```javascript
// Sample Request Body 1 - empty
{}

// Sample Request Body 2
{
	"name": "beautiful"
}

// Sample Request Body 3
{
    "greeting": "What's up",
	"name": "homie"
}
```
---

You can copy and update this snippet of code to create your own route service. It's basically the same as the query service, the only difference is where its data comes from, **route $data** come from the request body, **query $data** depends on what the developer chooses to pass to the constructor of query service instance.

```php
<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class GreetingService extends Service
{
    protected $name = 'greet';

    protected function runService()
    {
        $data = $this->data();

		$greeting = $data['greeting'] ?? "Hello";
		$name = $data['name'] ?? "there";

        dd("$greeting $name.");
    }
}
```

You'll then need to add the class name in the `NodifiServicesController` **ROUTE_SERVICES** constant.

```php
...

private const ROUTE_SERVICES = [
    ...
    'GreetingService',
];

...
```

Here are sample output:

```javascript
// Sample Request Body 1 - empty
{}

// Sample Request Body 2
{
	"name": "beautiful"
}

// Sample Request Body 3

{
    "greeting": "What's up",
	"name": "homie"
}
```

Here are sample output:

1. Sample Request Body 1 -> "Hello there."
2. Sample Request Body 2 -> "Hello beautiful."
3. Sample Request Body 3 -> "What's up homie."

---

### Query and Route Services

You can also implement your service for both query and route. You'll just need to adjust your logic to fit both approaches.
Just don't forget to add the class in the `NodifiServicesController` as well for the route.

e.g.

```php
<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class GreetingService extends Service
{
    protected $name = 'greet';

    protected function runService() {

        if ($this->isQueryService()) {
            $this->runQueryService();
        }
        else {
            $this->runRouteService();
        }
    }

    private function runQueryService() {

        $greeting = $this->data();
        $name = $this->paramValue() ?? 'there';

        $this->greet($greeting, $name, 'Query');
    }

    private function runRouteService() {

        $data = $this->data();

        $greeting = $data['greeting'] ?? "Hello";
        $name = $data['name'] ?? "there";

        $this->greet($greeting, $name, 'Route');
    }

    private function greet($greeting, $name, $source) {
        dd("$greeting $name. I'm a $source service!");
    }
}
```

> {info}
> The sample code is within the repo, you can try it out by making sample requests with Postman.