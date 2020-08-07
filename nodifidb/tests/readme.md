# Tests
## Configuration
If you need to set your `phpunit` path to something custom, you can do this with a .env setting e.g.
```
TEST_SETTINGS_PATHS_PHPUNIT=path\to\my\phpunit
```
If you do not set this in your .env file, it will default to `phpunit`. 
## Testing via Artisan
### Refresh the Artisan cache
Before you do anything, run `php artisan config:clear` or `php artisan config:cache` to refresh the config.
### List Tests
List tests like this:
```
php artisan test list
```
This will return something like this:
```
id      name            command
----------------------------------------
1       flex-config     phpunit tests\Unit\Flex\ConfigurationTest.php
2       flex-rel        phpunit tests\Unit\Flex\RelationshipsTest.php
3       flex-rel-status phpunit tests\Unit\Flex\StatusRelationshipTest.php
```
### Run Tests
Run all tests:

```
php artisan test
```
You can also run specific tests. Use the info from the `test list` output for the parameters.

Run test by name:

```
php artisan test {name}
```
Run test by id:

```
php artisan test {id}
```
## Debug
For any of the above commands, you can append the `--debug` flag or `-d` shortcut. This will give you a more verbose output, depending on how the test files have been implemented:
```
php artisan test --debug // runs all tests in debug mode
php artisan test 2 --debug // runs test 2 in debug mode
php artisan test 3 -d // runs test 3 in debug mode
```
## Adding New Tests
When you create a new unit test, add it to the `config/test.php`
After you've added your test, you should see it appear with an auto-assigned id next time you refresh the Artisan cache and then run `php artisan test list`
## Implementing Tests
### Logging Output
In your test classes, use the `App\Http\Helpers\Console` helper class to log your output:
```
Console::log({message}, {alwaysOutput}); // white output
Console::info({message}, {alwaysOutput}); // blue output
Console::success({message}, {alwaysOutput}); // green output
Console::alert({message}, {alwaysOutput}); // red output
Console::warning({message}, {alwaysOutput}); // yellow output
```
You can also log assertions that will self-colour and prefix fail/success based on their result:
```
Console::assertion({assertion name}, {assertion value}, {alwaysOutput});
```
The `{alwaysOutput}` boolean parameter tells the log to output regardless of the `--debug` flag. This variable defaults to `true` e.g.
```
// tests/Unit/MyTest.php
Console::log("apple", false);
Console::log("banana", true);
Console::log("carrot");

// config/test.php
'my-test' => 'phpunit tests\Unit\MyTest.php'

// CLI input 1
php artisan my-test

// CLI output 1
banana
carrot

// CLI input 2
php artisan my-test --debug

// CLI output 2
apple
banana
carrot
```

