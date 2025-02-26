<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Models\Application\Group;
use App\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BrokerDetails extends Component
{
    public function __construct(
        private readonly CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        $brokers = $this->creditPaper->report_data->brokerContactDetails?->users
            ? User::find($this->creditPaper->report_data->brokerContactDetails->users)->chunk(2)
            : [];

        $group = Group::find($this->creditPaper->report_data->brokerContactDetails?->group);

        $locality = $group?->formatAddressLocality() ? ', '.$group->formatAddressLocality() : '';

        return view('components.credit-papers.broker-details', [
            'brokers' => $brokers,
            'group' => $group,
            'groupAddress' => trim($group?->address.$locality),
        ]);
    }
}
