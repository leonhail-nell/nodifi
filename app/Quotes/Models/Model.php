<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model as BaseModel;

#[Table(timestamps: false)]
#[Connection('quotes')]
#[Unguarded]
class Model extends BaseModel {}
