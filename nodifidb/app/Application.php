<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Webpatser\Uuid\Uuid;
use Illuminate\Support\Collection;

class Application extends Model
{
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
        'user_id'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    /**
     * Return user attached
     */

    public function user()
    {
        return $this->belongsTo('\App\User');
    }
    
    /**
     * Return loan attached
     */
    
    public function loan()
    {
        return $this->hasOne('\App\Loan');
    }
    
    /**
     * Return box attached
     */
    
    public function box()
    {
        return $this->hasOne('\App\Box');
    }
    
    /**
     * Return purchases attached
     */
    
    public function purchases()
    {
        return $this->hasMany('\App\Purchase');
    }
    
    /**
     * Return addresses attached
     */
    
    public function addresses()
    {
        return $this->hasMany('\App\Address');
    }
    
    /**
     * Return occupancies attached
     */
    
    public function occupancies()
    {
        return $this->hasMany('\App\Occupancy');
    }
    
    /**
     * Return people attached
     */
    
    public function people()
    {
        return $this->hasMany('\App\Person');
    }
    
    /**
     * Return businesses attached
     */
    
    public function businesses()
    {
        return $this->hasMany('\App\Business');
    }
    
    /**
     * Return occupancies attached
     */
    
    public function references()
    {
        return $this->hasMany('\App\Reference');
    }
    
    /**
     * Return assets attached
     */
    
    public function assets()
    {
        return $this->hasMany('\App\Asset');
    }
    
    /**
     * Return liabilities attached
     */
    
    public function liabilities()
    {
        return $this->hasMany('\App\Liability');
    }
    
    /**
     * Return incomes attached
     */
    
    public function incomes()
    {
        return $this->hasMany('\App\Income');
    }
    
    /**
     * Return expenses attached
     */
    
    public function expenses()
    {
        return $this->hasMany('\App\Expense');
    }
    
    /**
     * Return all members as an Array (or just those specified in filter)
     *
     * usage:
     *
     * $application->members(); // get all members (any type)
     * $application->members(["loans"]); // get loans only
     * $application->members(["people", "businesses"]); get people and businesses only
     *
     */
     
    public function members($filter=null) : Array 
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
		
		
		$members = [];
		
		// loan	(one)				
		
		if (in_array("loans", $filter)) 
		{
			$loans = $this->loan()->get()->toArray();
			foreach ($loans as $attributes) 
			{
				$members[] = $this->formatMember("loans", $attributes); 
			}
		}
		
		// businesses (many)
		
		if (in_array("businesses", $filter)) 
		{
			$businesses = $this->businesses()->get()->toArray();
			foreach ($businesses as $attributes) 
			{
				$members[] = $this->formatMember("businesses", $attributes); 
			}
		}
		
		// people (many)
		
		if (in_array("people", $filter)) 
		{
			$people = $this->people()->get()->toArray();
			foreach ($people as $attributes) 
			{
				$members[] = $this->formatMember("people", $attributes); 
			}
		}
		
		// references (many)
		
		if (in_array("references", $filter)) 
		{
			$references = $this->references()->get()->toArray();
			foreach ($references as $attributes) 
			{
				$members[] = $this->formatMember("references", $attributes); 
			}
		}
		
		// box (one)
		
		if (in_array("boxes", $filter)) 
		{
			$boxes = $this->box()->get()->toArray();
			foreach ($boxes as $attributes) 
			{
				$members[] = $this->formatMember("boxes", $attributes); 
			}
		}
		
		// purchases (many)
		
		if (in_array("purchases", $filter)) 
		{
			$purchases = $this->purchases()->get()->toArray();
			foreach ($purchases as $attributes) 
			{
				$members[] = $this->formatMember("purchases", $attributes); 
			}
		}
		
		// occupancies (many)
		
		if (in_array("occupancies", $filter)) 
		{
			$occupancies = $this->occupancies()->get()->toArray();
			foreach ($occupancies as $attributes) 
			{
				$members[] = $this->formatMember("occupancies", $attributes); 
			}
		}
		
		// addresses (many)
		
		if (in_array("addresses", $filter)) 
		{
			$addresses = $this->addresses()->get()->toArray();
			foreach ($addresses as $attributes) 
			{
				$members[] = $this->formatMember("addresses", $attributes); 
			}
		}
		
		// assets (many)
		
		if (in_array("assets", $filter)) 
		{
			$assets = $this->assets()->get()->toArray();
			foreach ($assets as $attributes) 
			{
				$members[] = $this->formatMember("assets", $attributes); 
			}
		}				
		
		// liabilities (many)
		
		if (in_array("liabilities", $filter)) 
		{
			$liabilities = $this->liabilities()->get()->toArray();
			foreach ($liabilities as $attributes) 
			{
				$members[] = $this->formatMember("liabilities", $attributes); 
			}
		}				
		
		// incomes (many)
		
		if (in_array("incomes", $filter)) 
		{
			$incomes = $this->incomes()->get()->toArray();
			foreach ($incomes as $attributes) 
			{
				$members[] = $this->formatMember("incomes", $attributes); 
			}
		}				
		
		// expenses (many)
		
		if (in_array("expenses", $filter)) 
		{
			$expenses = $this->expenses()->get()->toArray();
			foreach ($expenses as $attributes) 
			{
				$members[] = $this->formatMember("expenses", $attributes); 
			}
		}			
			
	    return $members;
	    
    }
	
	private function formatMember($type, $attributes) {
		
		return ["type" => $type, "attributes" => $attributes];
	}
}
