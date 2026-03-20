<?php

declare(strict_types=1);

namespace App\SMS\Controllers\Individual;

use App\Models\Crm\Individual;
use App\SMS\Data\Responses\SmsData;
use App\SMS\Data\Responses\SmsListData;
use App\SMS\Requests\GetSmsMessagesRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\LaravelData\PaginatedDataCollection;

final class GetIndividualSmsMessagesController
{
    public function __invoke(
        GetSmsMessagesRequest $request,
        Individual $individual,
    ) {
        return SmsListData::fromIndividual(
            $individual,
            $this->groupPaginatedSmsMessages(
                $individual->smsMessages()
                    ->with('individual')
                    ->orderByDesc('created_at')
                    ->paginate(
                        page: $request->page(),
                        perPage: $request->rowsPerPage(),
                    )
            )
        );
    }

    /**
     * @param  \Illuminate\Pagination\LengthAwarePaginator<array-key, \App\Models\Application\SmsMessage>  $smsMessages
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\SMS\Data\Responses\SmsData>
     */
    private function groupPaginatedSmsMessages(LengthAwarePaginator $smsMessages): PaginatedDataCollection
    {
        /** @var \Illuminate\Support\Collection<int|string, \App\Models\Application\SmsMessage> $groupConsecutive */
        $groupConsecutive = $smsMessages
            ->getCollection()
            ->chunkWhile(function ($sms, $_key, $chunk) {
                return $chunk->isEmpty()
                    || (filled($chunk->last()->recipient_id) && $chunk->last()->recipient_id === $sms->recipient_id)
                    || (is_null($chunk->last()->recipient_id) && $chunk->last()->mobile_number === $sms->mobile_number);
            })
            ->map(SmsData::fromIndividualSmsMessages(...));

        $smsMessages->setCollection($groupConsecutive);

        return SmsData::collect($smsMessages, PaginatedDataCollection::class);
    }
}
