<?php

namespace App\JsonApi\V1\Users;

use App\User;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Hash;
use Neomerx\JsonApi\Contracts\Encoder\Parameters\EncodingParametersInterface;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Neomerx\JsonApi\Exceptions\JsonApiException;
use App\Http\Helpers\JsonApi\Adapter as Helper;

class Adapter extends AbstractAdapter
{
    private $resource = 'users';

    protected $defaultPagination = ['limit' => 10];
    protected $includePaths = [
        'application',
        'role',
        'groups',
    ];

    /**
     * Mapping of JSON API attribute field names to model keys.
     *
     * @var array
     */
    protected $attributes = [];

    /**
     * Mapping of JSON API filter names to model scopes.
     *
     * @var array
     */
    protected $filterScopes = [];

    /**
     * Adapter constructor.
     *
     * @param StandardStrategy $paging
     */
    public function __construct(StandardStrategy $paging)
    {
        parent::__construct(new \App\User(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new User());
        Helper::filterFields($this->resource, $query, $filters);
        // $this->filterWithScopes($query, $filters);
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    protected function role()
    {
        return $this->belongsTo();
    }

    protected function groups()
    {
        return $this->hasMany();
    }

    // process

    protected function createRecord(ResourceObject $resource)
    {
        $resourceHelper = new Resources();
        $resourceHelper->validateGroup($resource);

        return parent::createRecord($resource);

    }

    protected function creating(User $user, $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }
    }

    protected function updating(User $user, $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }
    }
}
