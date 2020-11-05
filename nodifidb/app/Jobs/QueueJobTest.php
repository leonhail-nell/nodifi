<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

use App\Models\Application\Application;

class QueueJobTest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $resourceName;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($name)
    {
        $this->resourceName = $name;
        echo "QueueJob - constuct. \n";
        echo "Job has been dispatched.";
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $class = '\\App\\Models\\Application\\' . $this->resourceName;
        $resource = new $class();
        try{
            echo "QueueJob - handle. \n";
            echo "Resource found. \n".$resource::find(1)->toArray()."\n";
            
        } catch (\Throwable $ex) {
            
            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
            
        }
        
    }
}
