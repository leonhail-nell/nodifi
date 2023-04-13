<?php

namespace App\Jobs\Jitterbit;

use App\Jitterbit;
use Config;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class JitterbitJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public $timeout = 300;

    protected $process_name;

    protected $id;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct($id)
    {
        $this->id = $id;
    }

    /**
     * Execute the command.
     *
     * @return void
     */
    public function handle()
    {
        $process_name = Config::get('jitterbit.'.$this->process_name);
        $id = $this->id;
        $job_name = get_called_class();
        Jitterbit::sendRequestWithLog($id, $process_name, $job_name);
    }

    /**
     * As of Laravel 5.3 and onwards, the Exception param is needed so that the JobFailed event will trigger.
     *
     * @param  \Exception  $e
     * @return void
     */
    public function failed(\Exception $e = null)
    {
        //handle error
    }
}
