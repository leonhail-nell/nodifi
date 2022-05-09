<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\Resources\Contact as BaseContact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;

class Contact extends BaseContact
{
    public ?ContactPerson $contactPerson;
}
