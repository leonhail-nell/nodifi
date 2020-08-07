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
     */
    protected $signature = 'test {name?} {--d|--debug}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Continuos integration script';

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
		
		$debugOpt = $this->option('debug');
		
		// config
		
        $commands = $this->getCommands($nameArg, $debugOpt); 
        
        $passed = true;
        
        foreach($commands as $name => $command) {
        	
        	$debug = $debugOpt ? ' --debug' : '';
        	
        	Console::log('');
        	Console::info("Test '".$name."' : ".$command.$debug);
        	Console::log('');
        	Console::log('Running...');
        	Console::log('');
        	
	        $process = new Process(explode(' ', $command.$debug));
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
        		Console::log('');
        		Console::alert('Result: fail');
        		Console::log('');
				Console::log('--------------------------------------------------');
				break;
			} else {
        		Console::log('');
        		Console::success('Result: pass');
        		Console::log('');
				Console::log('--------------------------------------------------');
			}

		}
		
		if (!$passed) {
        	Console::log('');
		    Console::alert('Tests FAILED. Please fix before git push. See test details in the output above.');
        	Console::log('');
		} else {
			if (!$this->argument('name')) { // all tests have run
	        	Console::log('');
			    Console::success('All tests PASSED. Great Job! You may push your changes if you wish.');
	        	Console::log('');
			}
		}
		
    }
    private function getCommands($nameArg, $debugOpt) {
	    
	    $allCommands = config('test.commands');
	    
	    foreach($allCommands as $name => $command) {
	        
	        $allProcessedCommands[$name] = str_replace("phpunit", config('test.settings.paths.phpunit'), $command);
        }
        
        $allCommands = $allProcessedCommands;

        if ($nameArg == "list") {
	        
        	Console::log("id\tname\t\tcommand");
        	Console::log("----------------------------------------");
        	
        	$i = 1;
        	foreach($allCommands as $name => $command) {
	        	
        		Console::log("$i\t$name\t$command");
        		$i++;
        	}
	        die();
        }
        
        $commands = [];
        
	    if ($nameArg) {
		    
		    if (intval($nameArg)) {
			    if ($nameArg <= count($allCommands)) {
					foreach($allCommands as $name => $command) {
						if (array_search($name, array_keys($allCommands)) == (intval($nameArg)-1)) {
							$commands[$name] = $allCommands[$name];
							break;	
						}
					}
			    }
		    } else {
	        	if (!array_key_exists($nameArg, $allCommands)) {
	        		Console::alert("Error: test '$nameArg' not found");
	        		Console::log("Hint 1: run 'php artisan config:cache' to refresh the config cache");
	        		Console::log("Hint 2: run 'php artisan test list' to see all tests");
		        	die();
	        	}
			    $commands[$nameArg] = $allCommands[$nameArg];
		    }
		    
	    } else {
		    
		    $commands = $allCommands;
	    }
	    
	    return $commands;
	    
    }
}
