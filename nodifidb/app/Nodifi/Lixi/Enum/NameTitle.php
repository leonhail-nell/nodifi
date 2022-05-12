<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

 /**
  * @method static self dr()
  * @method static self hon()
  * @method static self lady()
  * @method static self miss()
  * @method static self mr()
  * @method static self mrs()
  * @method static self ms()
  * @method static self mx()
  * @method static self other()
  * @method static self prof()
  * @method static self rHon()
  * @method static self rev()
  * @method static self sir()
  * @method static self isDr(int|string $value = null)
  * @method static self isHon(int|string $value = null)
  * @method static self isLady(int|string $value = null)
  * @method static self isMiss(int|string $value = null)
  * @method static self isMr(int|string $value = null)
  * @method static self isMrs(int|string $value = null)
  * @method static self isMs(int|string $value = null)
  * @method static self isMx(int|string $value = null)
  * @method static self isOther(int|string $value = null)
  * @method static self isProf(int|string $value = null)
  * @method static self isRHon(int|string $value = null)
  * @method static self isRev(int|string $value = null)
  * @method static self isSir(int|string $value = null)
  */
 class NameTitle extends Enum
 {
     protected static function values(): array
     {
         return [
             'dr' => 'Dr',
             'hon' => 'Hon',
             'lady' => 'Lady',
             'miss' => 'Miss',
             'mr' => 'Mr',
             'mrs' => 'Mrs',
             'ms' => 'Ms',
             'mx' => 'Mx',
             'other' => 'Other',
             'prof' => 'Prof',
             'rHon' => 'R Hon',
             'rev' => 'Rev',
             'sir' => 'Sir',
         ];
     }
 }
