<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Webpatser\Uuid\Uuid;
use Illuminate\Support\Collection;
use App\Events\Application\Created;
use App\Events\Application\Updated;
use App\Models\Flex\Step;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Application extends Model
{
    protected $fillable = [
        'group_id',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     *  Setup model event hooks for guid
     */

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->guid = (string) Uuid::generate(4);
        });
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'=>'integer',
        'guid'=>'string',
        'group_id' => 'integer',
        'created_by_user_id'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    // default `type`
    public $type = 'applications';
    // base `route`
    public $baseRoute = 'applications';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'application_id';

    //events
    protected $dispatchesEvents  = [
        'created' => Created::class, //laravel hooks https://laravel.com/docs/5.5/eloquent#events
        'updated' => Updated::class,
    ];

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'creator'      => null,
            'users'        => null,
            'loan'         => null,
            'box'          => null,
            'purchases'    => null,
            'addresses'    => null,
            'occupancies'  => null,
            'people'       => null,
            'businesses'   => null,
            'references'   => null,
            'assets'       => null,
            'liabilities'  => null,
            'incomes'      => null,
            'expenses'     => null,
            'validations'  => null,
            'group'        => null,
            'flowStatuses' => 'flow-statuses',
            'stepStatuses' => 'step-statuses',
            'parts'        => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return user attached
     */


    public function creator()
    {
        return $this->belongsTo('\App\User', 'created_by_user_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany('\App\User', 'application_user');
    }

    /**
     * Return loan attached
     */

    public function loan()
    {
        return $this->hasOne('\App\Models\Application\Loan');
    }

    /**
     * Return box attached
     */

    public function box()
    {
        return $this->hasOne('\App\Models\Application\Box');
    }

    /**
     * Return purchases attached
     */

    public function purchases()
    {
        return $this->hasMany('\App\Models\Application\Purchase');
    }

    /**
     * Return addresses attached
     */

    public function addresses()
    {
        return $this->hasMany('\App\Models\Application\Address');
    }

    /**
     * Return occupancies attached
     */

    public function occupancies()
    {
        return $this->hasMany('\App\Models\Application\Occupancy');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->hasMany('\App\Models\Application\Person');
    }

    /**
     * Return businesses attached
     */

    public function businesses()
    {
        return $this->hasMany('\App\Models\Application\Business');
    }

    /**
     * Return occupancies attached
     */

    public function references()
    {
        return $this->hasMany('\App\Models\Application\Reference');
    }

    /**
     * Return assets attached
     */

    public function assets()
    {
        return $this->hasMany('\App\Models\Application\Asset');
    }

    /**
     * Return liabilities attached
     */

    public function liabilities()
    {
        return $this->hasMany('\App\Models\Application\Liability');
    }

    /**
     * Return incomes attached
     */

    public function incomes()
    {
        return $this->hasMany('\App\Models\Application\Income');
    }

    /**
     * Return expenses attached
     */

    public function expenses()
    {
        return $this->hasMany('\App\Models\Application\Expense');
    }

    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->hasMany('\App\Models\Application\Validation');
    }

    /*
     *  groups
     * */

    public function group()
    {
        return $this->belongsTo('\App\Models\Application\Group');
    }

    public function flowStatuses()
    {
        return $this->hasMany('App\Models\Flex\FlowStatus');
    }

    public function stepStatuses()
    {
        return $this->hasManyThrough('App\Models\Flex\StepStatus', 'App\Models\Flex\FlowStatus');
    }

    public function parts()
    {
        return $this->hasMany('App\Models\Application\Part');
    }

    /**
     * Return all members as a Collection (or just those specified in filter)
     *
     * usage:
     *
     * $application->members(); // get all members (any type)
     * $application->members(["loans"]); // get loans only
     * $application->members(["people", "businesses"]); get people and businesses only
     *
     */

    public function members($filter=null) : Collection
    {


		if (!$filter) // include all by default
		{
			$filter = [
						"loans",
						"boxes",
						"purchase",
						"businesses",
						"people",
						"references",
						"addresses",
						"occupancies",
						"assets",
						"liabilities",
						"expenses",
						"incomes",
						];
		}


		$members = collect();

		// loan	(one)

		if (in_array("loans", $filter))
		{
			$loans = $this->loan()->get();
			foreach ($loans as $attributes)
			{
				$members->add($this->formatMember("loans", $attributes));
			}
		}


		// businesses (many)

		if (in_array("businesses", $filter))
		{
			$businesses = $this->businesses()->get();
			foreach ($businesses as $attributes)
			{
				$members->add($this->formatMember("businesses", $attributes));
			}
		}

		// people (many)

		if (in_array("people", $filter))
		{
			$people = $this->people()->get();
			foreach ($people as $attributes)
			{
				$members->add($this->formatMember("people", $attributes));
			}
		}

		// references (many)

		if (in_array("references", $filter))
		{
			$references = $this->references()->get();
			foreach ($references as $attributes)
			{
				$members->add($this->formatMember("references", $attributes));
			}
		}

		// box (one)

		if (in_array("boxes", $filter))
		{
			$boxes = $this->box()->get();
			foreach ($boxes as $attributes)
			{
				$members->add($this->formatMember("boxes", $attributes));
			}
		}

		// purchases (many)

		if (in_array("purchases", $filter))
		{
			$purchases = $this->purchases()->get();
			foreach ($purchases as $attributes)
			{
				$members->add($this->formatMember("purchases", $attributes));
			}
		}

		// occupancies (many)

		if (in_array("occupancies", $filter))
		{
			$occupancies = $this->occupancies()->get();
			foreach ($occupancies as $attributes)
			{
				$members->add($this->formatMember("occupancies", $attributes));
			}
		}

		// addresses (many)

		if (in_array("addresses", $filter))
		{
			$addresses = $this->addresses()->get();
			foreach ($addresses as $attributes)
			{
				$members->add($this->formatMember("addresses", $attributes));
			}
		}

		// assets (many)

		if (in_array("assets", $filter))
		{
			$assets = $this->assets()->get();
			foreach ($assets as $attributes)
			{
				$members->add($this->formatMember("assets", $attributes));
			}
		}

		// liabilities (many)

		if (in_array("liabilities", $filter))
		{
			$liabilities = $this->liabilities()->get();
			foreach ($liabilities as $attributes)
			{
				$members->add($this->formatMember("liabilities", $attributes));
			}
		}

		// incomes (many)

		if (in_array("incomes", $filter))
		{
			$incomes = $this->incomes()->get();
			foreach ($incomes as $attributes)
			{
				$members->add($this->formatMember("incomes", $attributes));
			}
		}

		// expenses (many)

		if (in_array("expenses", $filter))
		{
			$expenses = $this->expenses()->get();
			foreach ($expenses as $attributes)
			{
				$members->add($this->formatMember("expenses", $attributes));
			}
		}

	    return $members;

    }

    public static function foreignKeyName()
    {
        return Application::FOREIGN_KEY_NAME;
    }

	private function formatMember($type, $attributes) {

		return [
				"id" => $attributes->id,
				"type" => $type,
				"attributes" => $attributes
				];
    }

    // gets the primary application (person) through a person's priority in part

    public function primaryApplicant()
    {
        $people = $this->people()->get();

        $primaryApplicant = null;
        foreach($people as $person) {
            if ($person->isPrimaryApplicant()) {
                $primaryApplicant = $person;
                break;
            }
        }

        return $primaryApplicant;
    }

    public static function createdEvent()
    {
        return 'applications.created';
    }

    public static function updatedEvent()
    {
        return 'applications.updated';
    }

    public function getlastFlowStep()
    {
        $flowStatus = $this->flowStatuses->first();
        $flow = $flowStatus->flow;

        $last_step = Step::where('flow_id',$flow->id)->max('index');

        if ($last_step) {
            return $last_step;
        }

    }

    public function isGuest()
    {
        $noCreator = $this->creator()->doesntExist();
        $noUsers = $this->users()->doesntExist();

        return $noCreator && $noUsers;
    }

    public static function guestApps()
    {
        $authUser = config('auth.user');

        $query = DB::table('applications as app')
                    ->leftJoin('application_user as au', 'app.id', '=', 'au.application_id')
                    ->whereNull('au.application_id');

        if ($authUser) {
            $query->whereIn('app.group_id', $authUser->groups()->pluck('id')->toArray());
        }

        return $query->get();
    }

    public static function filterToRole($query)
    {
        $authUser = config('auth.user');

        if ($authUser)
        {
            if ($authUser->roles()->whereIn('id', ['1-1', '2-1', '2-2'])->doesntExist())
            {
                /**
                 * Note:
                 * * The following code generates this query:
                 *
                    where ...
                        (created_by_user_id = {id} or au.user_id = {id})

                 * * See link for other details: https://laravel.com/docs/6.x/queries#where-clauses
                 */

                $myApps = function($query) use ($authUser) {
                    $query->where('applications.created_by_user_id', $authUser->id)
                          ->orWhere('au.user_id', $authUser->id);
                };

                /**
                    ((created_by_user_id = {id} or au.user_id = {id}) or au.application_id is null)
                 */
                $myAppsOrGuest = function($query) use ($myApps) {
                    $query->where($myApps)->orWhereNull('au.application_id');
                };

                $query
                    ->leftJoin('application_user as au', 'applications.id', '=', 'au.application_id')
                    ->whereIn('applications.group_id', $authUser->groups()->pluck('id')->toArray())
                    ->where($myAppsOrGuest);
            }
        }
        else {
            $query->leftJoin('application_user as au', 'applications.id', '=', 'au.application_id')
                  ->whereNull('au.application_id');
        }

        return $query;
    }
}