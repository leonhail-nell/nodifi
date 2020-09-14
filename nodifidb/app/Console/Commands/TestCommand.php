<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use App\Http\Helpers\Console;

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
     *
     */
    protected $signature = 'test {name?} {--d|debug} {--e|exclude}';

    /**
     * The console command description.
     *
     * @var string
     */
	protected $description = 'Continuos integration script';

	private $debug;
	private $exclude;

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

        $commands = $this->getCommands($nameArg);

        $passed = true;

        foreach($commands as $name => $command) {

        	$debug = $this->debug ? ' --debug' : '';

        	$this->logStart("Test '".$name."' : ".$command.$debug);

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

			if (!$process->isSuccessful()) {
				$passed = false;
				$this->logTestResultFail();
				break;
			} else {
				$this->logTestResultPass();
			}

		}

		if (!$passed) {
			$this->logFinalFail();
		} else {
			if (!$nameArg) { // all tests have run
				$this->logFinalPass();
			}
		}

    }

    private function getCommands($nameArg) {

	    $allCommands = $this->getParsedConfigCommands();

        if ($nameArg == "list") {
			$this->logList($allCommands);
	        die();
        }

	    if ($nameArg) {

			$commands = $this->filterCommands($allCommands, $nameArg);

		}
		else {
			$commands = $allCommands;
	    }

	    return $commands;

    }

    private function getParsedConfigCommands() {

		$allCommands = array_map(function($test) {
			return $test['command'];
		}, config('test.tests'));

	    foreach($allCommands as $name => $command) {

	        $allParsedCommands[$name] = str_replace("phpunit", config('test.settings.paths.phpunit'), $command);
        }

        return $allParsedCommands;
    }

    private function logStart($message) {

        Console::log('');
    	Console::info($message);
    	Console::log('');
    	Console::log('Running...');
    	Console::log('');
    }

    private function logTestResultFail() {

    	Console::log('');
		Console::alert('Result: fail');
		Console::log('');
		Console::log('--------------------------------------------------');
	}

    private function logTestResultPass() {

		Console::log('');
		Console::success('Result: pass');
		Console::log('');
		Console::log('--------------------------------------------------');
	}

	private function logFinalFail() {

    	Console::log('');
	    Console::alert('Tests FAILED. Please fix before git push. See test details in the output above.');
    	Console::log('');
	}

	private function logFinalPass() {

		Console::log('');
	    Console::success('All tests PASSED. Great Job! You may push your changes if you wish.');
		Console::log('');
	}

	private function logList($commands) {

        Console::log("id\tname\t\tcommand");
    	Console::log("----------------------------------------");

    	$i = 1;
    	foreach($commands as $name => $command) {

    		Console::log("$i\t$name\t$command");
    		$i++;
    	}
	}

	private function logTestNotFound($testName) {

		Console::alert("Error: test '$testName' not found");
		Console::log("Hint 1: run 'php artisan config:cache' to refresh the config cache");
		Console::log("Hint 2: run 'php artisan test list' to see all tests");
	}

	private function filterCommands($commands, $filter)
	{
		$filter = explode(',', $filter);

		$filter = array_filter($filter, function($name) {
			return !empty($name);
		});
		$filter = array_map(function($name) {
			return trim($name);
		}, $filter);

		$filtered = [];

		foreach($commands as $name => $command)
		{
			// So we're checking for either an id and/or a name in the filter
			$commandId = array_search($name, array_keys($commands)) + 1;
			$excludeCondition = !in_array($commandId, $filter) && !in_array($name, $filter);
			$includeCondition = in_array($commandId, $filter) || in_array($name, $filter);

			$condition = ($this->exclude) ? $excludeCondition : $includeCondition;

			if ($condition) {
				$filtered[$name] = $command;
			}
		}

		return $filtered;
	}

}
