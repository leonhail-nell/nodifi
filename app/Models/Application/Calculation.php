<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calculation extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'calculation_id';

    public static $excludeFromSchemaAttributes = [];

    /** @var list<string> */
    protected $fillable = [];

    public static function foreignKeyName()
    {
        return Calculation::FOREIGN_KEY_NAME;
    }

    public static function createdEvent()
    {
        return 'run.calculate';
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getApplicationTypeAttribute(): ?ApplicationType
    {
        return $this->getEnum(ApplicationType::class, $this->attributes['application_type']);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getAppLoanTypeAttribute(): ?AppLoanType
    {
        return $this->getEnum(AppLoanType::class, $this->attributes['app_loan_type']);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
            'application_type' => 'string',
            'loan_amount' => 'double',
            'primary_applicant_id' => 'string',
            'primary_applicant_type' => 'string',
            'app_loan_type' => 'string',
            'application_name' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
