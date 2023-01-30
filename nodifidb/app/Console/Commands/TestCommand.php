<?php

namespace App\Console\Commands;

use App\Http\Helpers\Console;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     *
     * {name?} argument
     *
     *  - (omitted)		= run all tests
     *  - list			= list all tests
     *  - {test name} 	= run test with {test name}
     *  - {test id} 	= run test with {test id} (run 'test list' to get
     *
     * {--debug} option
     *
     *  - when included, additional logs will be output
     *
     * {--include} option
     *
     * - this option only runs the ids specified (e.g. --include=1,2,3)
     *
     * {--exclude} option
     *
     * - this option does not run the ids specified (e.g. --exclude=4,5,6)
     */
    protected $signature = 'test {name?} {--d|debug} {--x|exclude}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Continuos integration script';

    private $debug;

    private $exclude;

    private $commands;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // arguments

        $nameArg = $this->argument('name');

        // options

        $this->debug = $this->option('debug');
        $this->exclude = $this->option('exclude');

        // config

        $this->commands = $this->getParsedConfigCommands();

        if ($nameArg == 'list') {
            $this->logList($this->commands);
            exit();
        }

        // if arg is null run all tests else filter them
        $commands = is_null($nameArg) ? $this->commands : $this->filterCommands($nameArg);

        $passed = true;

        foreach ($commands as $name => $command) {
            $debug = $this->debug ? ' --debug' : '';

            $id = array_search($name, $this->getCommandNames()) + 1;

            $this->logStart("Test $id - '$name' : $command$debug");

            $process = new Process(explode(' ', $command.$debug));
            $process->setTimeout(config('test.settings.timeout'));
            $process->start();

            foreach ($process as $type => $data) {
                if ($process::OUT === $type) {
                    echo $data;
                } else { // $process::ERR === $type
                    echo $data;
                }
            }

            if (! $process->isSuccessful()) {
                $passed = false;
                $this->logTestResultFail();
                break;
            } else {
                $this->logTestResultPass();
            }
        }

        if (! $passed) {
            $this->logFinalFail();
        } else {
            if (! $nameArg) { // all tests have run
                $this->logFinalPass();
            }
        }
    }

    private function getParsedConfigCommands()
    {
        $allCommands = array_map(function ($test) {
            return $test['command'];
        }, config('test.tests'));

        foreach ($allCommands as $name => $command) {
            $allParsedCommands[$name] = str_replace('phpunit', config('test.settings.paths.phpunit'), $command);
        }

        return $allParsedCommands;
    }

    private function logStart($message)
    {
        Console::log('');
        Console::info($message);
        Console::log('');
        Console::log('Running...');
        Console::log('');
    }

    private function logTestResultFail()
    {
        Console::log('');
        Console::alert('Result: fail');
        Console::log('');
        Console::log('--------------------------------------------------');
    }

    private function logTestResultPass()
    {
        Console::log('');
        Console::success('Result: pass');
        Console::log('');
        Console::log('--------------------------------------------------');
    }

    private function logFinalFail()
    {
        Console::log('');
        Console::alert('Tests FAILED. Please fix before git push. See test details in the output above.');
        Console::log('');
    }

    private function logFinalPass()
    {
        Console::log('');
        Console::success('All tests PASSED. Great Job! You may push your changes if you wish.');
        Console::log('');
    }

    private function logList($commands)
    {
        // src: https://tinyurl.com/ybvbpevd (Table layouts)

        $phpunitCommand = config('test.settings.paths.phpunit');

        $headers = ['ID', 'NAME', "COMMAND [$phpunitCommand]"];

        $output = [];
        foreach ($commands as $name => $command) {
            $commandId = array_search($name, $this->getCommandNames()) + 1;
            $command = explode(' ', $command)[1];

            $output[] = [
                $commandId,
                $name,
                $command,
            ];
        }

        $this->table($headers, $output);
    }

    private function logTestNotFound($testName)
    {
        Console::alert("Error: test '$testName' not found");
        Console::log("Hint 1: run 'php artisan config:cache' to refresh the config cache");
        Console::log("Hint 2: run 'php artisan test list' to see all tests");
    }

    private function filterCommands($filter)
    {
        $filter = explode(',', $filter);

        $filter = array_filter($filter, function ($name) {
            return ! empty($name);
        });
        $filter = array_map(function ($name) {
            return trim($name);
        }, $filter);

        $filter = $this->parseRanges($filter);

        $filtered = [];

        foreach ($this->commands as $name => $command) {
            // So we're checking for either an id and/or a name in the filter
            $commandId = array_search($name, $this->getCommandNames()) + 1;
            $excludeCondition = ! in_array($commandId, $filter) && ! in_array($name, $filter);
            $includeCondition = in_array($commandId, $filter) || in_array($name, $filter);

            $condition = ($this->exclude) ? $excludeCondition : $includeCondition;

            if ($condition) {
                $filtered[$name] = $command;
            }
        }

        Console::info("\nRunning the following command(s)...");
        $this->logList($filtered);

        return $filtered;
    }

    private function parseRanges($input)
    {
        $output = [];
        foreach ($input as $key) {
            if (! str_contains($key, '-')) {
                $output[] = $key;
            } else {
                $ranges = explode('-', $key);
                $min = $ranges[0];
                $max = $ranges[1];

                if (! is_numeric($min)) {
                    $output[] = $key;
                } elseif (! is_numeric($max)) {
                    if ($max == 'end') {
                        $min = intval($min);
                        $max = count($this->getCommandNames());
                        while ($min <= $max) {
                            $output[] = strval($min);
                            $min++;
                        }
                    } else {
                        $output[] = $key;
                    }
                } else {
                    $min = intval($min);
                    $max = intval($max);

                    if ($min > $max) {
                        Console::alert("Range [$key] error: Min $min is greater than Max $max");
                        exit();
                    } elseif ($min < 1 || $max > count($this->commands)) {
                        Console::alert("Range [$key] error: Min $min or Max $max IDs does not exist in test list.");
                        Artisan::call('test list');
                        exit();
                    } else {
                        while ($min <= $max) {
                            $output[] = strval($min);
                            $min++;
                        }
                    }
                }
            }
        }

        return $output;
    }

    private function getCommandNames()
    {
        return array_keys($this->commands);
    }
}
