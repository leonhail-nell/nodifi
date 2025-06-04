<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankStatementCallback extends Model
{
    use HasFactory;

    protected $fillable = [
        'raw_data',
    ];

    protected $casts = [
        'raw_data' => 'encrypted:json',
    ];
}
