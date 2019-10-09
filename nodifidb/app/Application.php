<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Webpatser\Uuid\Uuid;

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
    
}
