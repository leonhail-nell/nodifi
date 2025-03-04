<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Enums\Quote\AssetType;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\Integrations\MoneyPlace\RunQuote as MoneyPlaceRunQuote;
use App\Lenders\Integrations\NowFinance\RunQuote as NowFinanceRunQuote;
use App\Lenders\Integrations\Plenti\RunQuote as PlentiRunQuote;
use App\Lenders\Integrations\SocietyOne\RunQuoteFactory;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Quotes\Actions\RunQuote;
use Exception;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;

class QuoteController extends NodifiApiController
{
    public $nodResponse;

    protected $lendersSelected;

    protected $apiRouteNOD = 'quotes/run';

    protected $serviceName = 'quote';

    public function __construct(
        protected RunQuote $runQuote,
        #[Config('features.quotes.fetch_from_lightning')] protected bool $fetchFromLightning,
    ) {
        // Whilst we can globally flag whether or not quotes should be fetched from Lightning,
        // we want to step out the cutover, to give us a more measured approach to watching
        // for any errors that may appear as part of the merge with Nodifi. Lottery time!
        if ($this->fetchFromLightning === true) {
            $this->fetchFromLightning = Lottery::odds(
                config('features.quotes.lottery.chances'),
                config('features.quotes.lottery.out_of'),
            )->choose();
        }
    }

    public function nodAPICall()
    {
        if ($this->fetchFromLightning) {
            return parent::nodAPICall();
        }

        $response = [
            'data' => [
                'id' => '',
                'type' => 'quotes',
                'attributes' => [
                    'output' => $this->runQuote->__invoke($this->post_params),
                ],
            ],
        ];

        Arr::set(
            $response,
            'data.attributes.output.lenders',
            $this->filterRestrictedLenders($response['data']['attributes']['output']['lenders'])
        );

        return $response;
    }

    public function runFullApp($application, $meta = [])
    {
        $this->init();

        $NOD_request_payload = [
            'data' => [
                'type' => 'app-quotes',
                'attributes' => [],
            ],
        ];

        $map_columns = config('mapColumns.quotes');
        $primaryType = $application->primaryApplicantType();
        $application_type = $application->calculation()->first()->application_type;

        /*
         * JOY: As discussed with Chris, he temporarily wants to hardcode the values if flow == 'flow-5-5' or 'flow-5-6', requested broker fee $495 and customer rate discount 0.1%
         * FE Team will set this in the platform on Monday afternoon then I will remove these lines of codes
         * ProxyHelper line 237 & 251
         */

        $is_unbounce = false;

        $flow_statuses = $application->flowStatuses->first();

        if ($flow_statuses) {
            $flow = $flow_statuses->flow;

            if ($flow->slug == 'flow-5-5' || $flow->slug == 'flow-5-6') {
                $is_unbounce = true;
            }
        }

        foreach ($map_columns as $key => $data) {
            $relationship = $data['resource'];
            $field = $data['field'];
            $callFunction = $data['function'];

            switch ($relationship) {
                case 'incomes':
                    if ($primaryType == 'people') {
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                    } else {
                        $resource = $application->primaryBusiness()->{$relationship}()->get();
                    }

                    break;

                case 'occupancies':
                    if ($primaryType != 'businesses') {
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                    } else {
                        // get related people (Director, Partner or Trustee) with occupancy
                        $childPartPeople = ProxyHelpers::getBusinessPartablePeople($application);

                        // Log::info('DEBUG Residential Status: '.json_encode($childPartPeople->toArray(), JSON_PRETTY_PRINT)); // for debug
                        if (! empty($childPartPeople)) {
                            $business_people = $application->people()
                                ->where('id', $childPartPeople->child_partable_id)
                                ->first();

                            if (! empty($business_people->{$relationship}()->get())) {
                                $resource = $business_people->{$relationship}()->get();
                            } else {
                                $resource = null;
                            }
                        } else {
                            $resource = null;
                        }
                    }

                    break;

                case 'people':
                    if ($primaryType != 'businesses') {
                        $resource = $application->primaryApplicant();
                    } else {
                        // get related people (Director, Partner or Trustee) with occupancy
                        $childPartPeople = ProxyHelpers::getBusinessPartablePeople($application);

                        // Log::info('DEBUG Residential Status: '.json_encode($childPartPeople->toArray(), JSON_PRETTY_PRINT)); // for debug

                        if (! empty($childPartPeople)) {
                            $resource = $application->people()
                                ->where('id', $childPartPeople->child_partable_id)
                                ->first();
                        } else {
                            $resource = null;
                        }
                    }

                    break;

                case 'assets':
                    $resource = $application->assets;

                    break;

                case 'user_settings':
                    $resource = $application;

                    break;

                default:
                    $resource = $application->{$relationship}()->first();

                    break;
            }

            if (! empty($resource)) {
                $NOD_request_payload['data']['attributes'][$key] = ProxyHelpers::getFieldValue($field, $resource, $callFunction, $application_type, $is_unbounce);
            }
        }

        $this->setPostParams($NOD_request_payload);

        $rules = ProxyHelpers::getRequiredFields('quotes');
        $validate = Validator::make($this->post_params, $rules);

        if ($validate->fails()) {
            abort(400, $validate->errors()->first());
        }

        try {
            $this->nodResponse = $this->nodAPICall();
        } catch (Exception $exception) {
            Log::error('Quote Error.', [
                'applicaton_id' => $application->id,
                'payload' => $this->post_params,
            ]);

            abort(500, $exception->getMessage());
        }

        // * Check if Settings is in the request
        $this->lendersSelected = $meta['lenders'];

        $results = $this->handleSettings($application);

        $application->quote()->updateOrCreate(
            [
                'quoteable_type' => 'applications',
                'quoteable_id' => $application->id,
            ],
            ['results' => json_encode($results)]
        );

        event(new TriggeredService('run.quote'));
    }

    public function runQuoteSetting($quoteSetting)
    {
        $this->init();

        $result = collect($quoteSetting->toArray())
            ->filter(fn ($_, $key) => ProxyHelpers::isNotExclude($key))
            ->map(fn ($data, $field) => match ($field) {
                'loan_product' => Str::replace('Secured', 'Asset', $data),
                'sub_asset_type' => ($data === AssetType::MotorVehicle->value) ? '' : $data,
                'brokerage_amount' => $quoteSetting->resolveBrokerageAmount(),
                'date_of_birth' => filled($data)
                    ? Date::parse($data)->format('Y-m-d')
                    : null,
                'term_current_residential' => filled($data)
                    ? (int) Date::parse($data)->diffInMonths(Date::now(), absolute: true)
                    : '0',
                'term_current_employment' => filled($data)
                    ? floor(Date::parse($data)->startOfDay()->diffInDays(Date::now())) * (1 / 30)
                    : '0',
                'term_previous_employment' => filled($quoteSetting->term_current_employment)
                    ? ($data ?: '0')
                    : '0',
                'abn_registered_term' => filled($data)
                    ? $data
                    : '0',
                default => $data,
            })->toArray();

        $this->setPostParams([
            'data' => [
                'type' => 'app-quotes',
                'attributes' => $result,
            ],
        ]);

        try {
            $this->nodResponse = $this->nodAPICall();
        } catch (Exception $exception) {
            Log::error('An error occured while running a quote setting.', [
                'quote_setting_id' => $quoteSetting->id,
                'payload' => $this->post_params,
            ]);

            throw $exception;
        }

        $results = json_encode($this->nodResponse['data']['attributes']['output']);

        $quoteSetting->quote()->updateOrCreate(
            [
                'quoteable_type' => 'quote-settings',
                'quoteable_id' => $quoteSetting->id,
            ],
            ['results' => $results]
        );
    }

    protected function getAuthToken()
    {
        // Only fetch a Lightning bearer token if we are actually going to fetch
        // the quote result data from Lightning, otherwise nothing to do here.
        if ($this->fetchFromLightning) {
            return parent::getAuthToken();
        }
    }

    private function handleSettings($application)
    {
        $result = $this->nodResponse['data']['attributes']['output'];
        $nv1Lenders = $this->nodResponse['data']['attributes']['output']['lenders'];
        $result['lenders'] = [];

        $includedLenders = $this->getIncludedLenders();

        if (empty($includedLenders)) {
            return $result;
        }

        $this->checkExistLenders($includedLenders);

        foreach ($includedLenders as $key => $lender) {
            if (isset($nv1Lenders[$lender])) {
                $result['lenders'][$lender] = $nv1Lenders[$lender];
                unset($includedLenders[$key]);
            } else {
                if (Str::of($lender)->startsWith('api')) {
                    $runQuoteClass = match ($lender) {
                        'api-personal-now-finance' => NowFinanceRunQuote::class,
                        'api-personal-society-one' => RunQuoteFactory::class,
                        'api-personal-plenti' => PlentiRunQuote::class,
                        'api-money-place' => MoneyPlaceRunQuote::class,
                        default => null
                    };

                    if ($runQuoteClass) {
                        $apiQuoteResult = app($runQuoteClass, [
                            'application' => $application,
                            'lenderSlug' => $lender,
                            'authenticatedUser' => auth()->user(),
                        ])->run();

                        if ($apiQuoteResult) {
                            $result['lenders'][$lender] = $apiQuoteResult;
                            unset($includedLenders[$key]);
                        }
                    }
                }
            }
        }

        if (! empty($includedLenders)) {
            $result['lenders'] = array_merge($result['lenders'], $this->getNotQuotableResponse($includedLenders));
        }

        return $result;
    }

    private function getIncludedLenders()
    {
        $includedLenders = [];

        if (empty($this->lendersSelected)) {
            return $includedLenders;
        }

        $lenders = $this->filterRestrictedLenders($this->lendersSelected);

        foreach ($lenders as $name => $lender) {
            if ($lender['include'] == 'Yes') {
                $includedLenders[] = $name;
            }
        }

        return $includedLenders;
    }

    private function getNotQuotableResponse($includedLenders)
    {
        return LenderQuoteAlgorithm::query()
            ->with('lender')
            ->whereIn('slug', $includedLenders)
            ->get()
            ->mapWithKeys(fn (LenderQuoteAlgorithm $lqa) => [
                $lqa->slug => [
                    'name' => $lqa->lender->name,
                    'logo-class' => $lqa->lender->logo,
                    'supporting-docs' => [
                        'Please check with lender.',
                    ],
                    'quotable' => 'No',
                ],
            ])->toArray();
    }

    private function checkExistLenders($includedLenders)
    {
        $lenderSlugs = LenderQuoteAlgorithm::pluck('slug')->toArray();

        foreach ($includedLenders as $lender) {
            if (! in_array($lender, $lenderSlugs)) {
                abort(404, "{$lender} key does not exist. Please check your lender keys.");
            }
        }
    }
}
