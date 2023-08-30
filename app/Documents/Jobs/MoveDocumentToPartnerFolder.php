<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Box\DataTransferObjects\SignRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Person;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class MoveDocumentToPartnerFolder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(private readonly Person $person, private readonly SignRequest $request)
    {
    }

    public function handle(Box $box)
    {
        // download signed files
        // dwonload sign log
        // merge
        // upload to partner folder

    }
}
