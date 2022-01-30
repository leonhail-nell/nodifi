# Relationships
##### JSON API / Relationships

## Adding a Relationship

## One to Many

For this example we will use 2 example resources. We are assuming that these resources already exist in our code, now we are just configuring the relationship between them.

1. `author`
2. `article`

An `author` can have *many* `articles`, but an `article` can only have *one* `author`

###1. For Author - Update Adapter
In this file: `/app/JsonApi/V1/Author/Adapter.php`


Add this code:

```php
protected function articles() // note: to-many relationship is plural
{
	return $this->hasMany();
}
```
###2. For Author - Update Schema
In this file: `/app/JsonApi/V1/Author/Schema.php`


Add this code:

```php
'articles' => [
	self::SHOW_SELF => true,
	self::SHOW_RELATED => true,
	self::DATA => function () use ($resource) {
		return $resource->articles;
	},
],
```
###3. For Article - Update Article Adapter
In this file: `/app/JsonApi/V1/Article/Adapter.php`


Add this code:

```php
protected function author() // note: to-one relationship is non-plural
{
	return $this->belongsTo();
}
```
###4. For Article - Update Schema
In this file: `/app/JsonApi/V1/Article/Schema.php`


Add this code:

```php
'author' => [
	self::SHOW_SELF => true,
	self::SHOW_RELATED => true,
	self::DATA => function () use ($resource) {
		return $resource->author;
	},
],
```
###5. For Author - Update Model
In this file: `/app/Models/.../Author.php`


Add this code:

```php
public function getRelated()
{
    return [
	    //...
        'articles' => null,
        //...
    ];
}
```

Add this code:

```php
public function articles()
{
    return $this->hasMany('\App\Models\...\Article');
}
```
###6. For Article - Update Model
In this file: `/app/Models/.../Article.php`


Add this code:

```php
protected $casts = [
	//...
    'author_id' => 'integer' // data type of authors.id. This could also be 'string'
	//...
];
```

Add this code:

```php
public function getRelated()
{
    return [
	    //...
        'author' => null,
        //...
    ];
}
```

Add this code:

```php
public function author()
{
    return $this->belongsTo('\Path\To\Model\Author');
}
```
###7. For Author - Update Factory
In this file: `/database/factories/.../AuthorFactory.php`


Add this code:

```php
// hasMany
$resource->articles()->save(Helper::makeResource('articles'));
```
###8. For Article - Update Factory
In this file: `/database/factories/.../ArticleFactory.php`


Add this code:

```php
// belongsTo
$resource->author()->associate(Helper::makeResource('authors')); // note: the to-one relationship is non-plural ('author'), but the resource names are always plural ('authors')
//note: this part is optional. Only necessary if articles have 'kinds'
$resource->kind()->associate(Helper::getRandomRecords('kinds', [
	'resource' => 'articles'
]));
```
###9. For Article - Update Migration
Add the `author_id` to the tenant migration and run the migration for the desired tenants (see 'Console Commands' page in docs).


###10. For Author and Article - Update Routes
In this file: `/routes/api.php`


Add this code:

```php
$api->resource('authors')->relationships(function ($relation) {
	//...
    $relation->hasMany('articles');
    //...
})

$api->resource('articles')->relationships(function ($relation) {
	//...
    $relation->hasOne('author');
    //...
})
```
## ReadOnly Resources

As per the JSON APi Package, you can set resources to readOnly in the routes, by chaining the `readOnly` method to the resource like this:

```php
$api->resource('authors')->relationships(function ($relation) {
	//...
    $relation->hasMany('articles');
    //...
})->readOnly();
```
## ReadOnly Relationships

As per the JSON APi Package, you can also set a relationship to readOnly in the routes, by chaining the `readOnly` method to the relationship like this:

```php
$api->resource('authors')->relationships(function ($relation) {
	//...
    $relation->hasMany('articles')->readOnly();
    //...
});
```
> {warning}
> ### The API Routes ReadOnly method only applies to the relationship endpoint!
> The above will only apply the readOnly behaviour to the relationship endpoint e.g. `PATCH /api/v1/authors/123/relationships/articles`
>
> Without further validation rules applied manually, the readOnly relationship can still have records related via the payload of a POST/PATCH request on the resource endpoint e.g. `PATCH /api/v1/authors/123`
> ### ReadOnly Relationship Validator
> To enforce the the readOnly behavior, you can add the ReadOnlyRelationshipValidator to the resource's validation rules. See the `commitments` resource validation rules for the `committer` relationship for an example.
