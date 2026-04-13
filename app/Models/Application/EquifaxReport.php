<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Builders\EquifaxReportBuilder;
use App\Models\Model;
use App\Nodifi\Money\Money;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property Money|null $price
 * @property string|null $description
 * @property-read Person|null $person
 * @property-read Business|null $business
 * @property-read Purchase|null $purchase
 */
class EquifaxReport extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return HasMany<PpsrDetail, $this>
     */
    public function ppsrDetails(): HasMany
    {
        return $this->hasMany(PpsrDetail::class);
    }

    public function hasParent(): bool
    {
        return $this->hasPerson()
            || $this->hasBusiness()
            || $this->hasPurchase();
    }

    public function hasPerson(): bool
    {
        return filled($this->person);
    }

    public function hasBusiness(): bool
    {
        return filled($this->business);
    }

    public function hasPurchase(): bool
    {
        return filled($this->purchase);
    }

    public function newEloquentBuilder($query)
    {
        return new EquifaxReportBuilder($query);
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
            'user_id' => 'string',
            'group_id' => 'string',
            'name' => 'string',
            'description' => 'string',
            'request' => 'encrypted',
            'response' => 'encrypted',
            'form_request' => 'encrypted:array',
            'report_type' => ReportType::class,
            'status' => Status::class,
            'equifax_id' => 'string',
            'pdf_path' => 'string',
        ];
    }

    /**
     * @return Attribute<(Person&object{pivot: Pivot})|null, never>
     */
    protected function person(): Attribute
    {
        return Attribute::get(fn () => $this
            ->belongsToMany(
                related: Person::class,
                table: 'equifax_reports_people',
                foreignPivotKey: 'equifax_report_id',
                relatedPivotKey: 'person_id',
            )
            ->withTimestamps()
            ->first()
        );
    }

    /**
     * @return Attribute<(Business&object{pivot: Pivot})|null, never>
     */
    protected function business(): Attribute
    {
        return Attribute::get(fn () => $this
            ->belongsToMany(
                related: Business::class,
                table: 'equifax_reports_businesses',
                foreignPivotKey: 'equifax_report_id',
                relatedPivotKey: 'business_id',
            )
            ->withTimestamps()
            ->first()
        );
    }

    /**
     * @return Attribute<(Purchase&object{pivot: Pivot})|null, never>
     */
    protected function purchase(): Attribute
    {
        return Attribute::get(fn () => $this
            ->belongsToMany(
                related: Purchase::class,
                table: 'equifax_reports_purchases',
                foreignPivotKey: 'equifax_report_id',
                relatedPivotKey: 'purchase_id',
            )
            ->withTimestamps()
            ->first()
        );
    }

    /**
     * @return Attribute<(Person&object{pivot: Pivot})|(Business&object{pivot: Pivot})|(Purchase&object{pivot: Pivot})|null, never>
     */
    protected function parent(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->hasPerson() => $this->person,
            $this->hasBusiness() => $this->business,
            $this->hasPurchase() => $this->purchase,
            default => null,
        });
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => is_null($value) ? $value : Money::make($value / 100),
            set: fn (?Money $value) => is_null($value) ? $value : $value->getMinorAmount()->toInt(),
        );
    }

    protected function description(): Attribute
    {
        return Attribute::get(
            fn ($value) => match (true) {
                is_null($this->application) => $value,
                $this->report_type === ReportType::Apply,
                $this->report_type === ReportType::CommercialApply => filled($this->name) ? sprintf('%s - %s', $this->name, $value) : $value,
                default => $value,
            },
        );
    }
}
