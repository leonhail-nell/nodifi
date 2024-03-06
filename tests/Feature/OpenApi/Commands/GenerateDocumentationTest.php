<?php

declare(strict_types=1);

namespace Tests\Feature\OpenApi\Commands;

use App\Data\Data;
use App\Enums\ClientApi\Scope;
use App\Nodifi\Money\Money;
use App\OpenApi\Attributes\Authentication;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Exceptions\OpenApiException;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Spatie\Enum\Enum as SpatieEnum;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Tests\Concerns\MatchesSnapshots;
use Tests\TestCase;

class GenerateDocumentationTest extends TestCase
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Route::setRoutes(new RouteCollection());

        config(['openapi.default.route_regex' => '|.*|']);
    }

    /** @test */
    public function it_generates_documentation_from_a_route(): void
    {
        Route::get('test/route', [DummyController::class, 'hasPathAttribute'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_documentation_from_a_route_without_a_name(): void
    {
        Route::get('test/route', [DummyController::class, 'hasPathAttribute']);

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_documentation_from_a_route_with_a_tag(): void
    {
        Route::get('test/route', [DummyController::class, 'hasPathAndTagAttribute'])->name('test.route');
        Route::get('test/route2', [DummyController::class, 'hasPathAndTagAttribute2'])->name('test.route2');
        Route::get('test/route3', [DummyController::class, 'hasPathAndTagAttribute3'])->name('test.route3');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_response_schema_for_data_object(): void
    {
        Route::get('test/route', [DummyController::class, 'hasResponseAttribute'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_request_body_schema_for_data_object(): void
    {
        Route::get('test/route', [DummyController::class, 'hasRequestAttribute'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_with_route_parameters(): void
    {
        Route::get('test/route/{param1}/{?param2}', [DummyController::class, 'hasPathAttribute'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_resolves_properties_from_laravel_data_object()
    {
        Route::get('test/route', [DummyController::class, 'hasResolvedProperties'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_resolves_properties_from_form_request_object(): void
    {
        Route::get('test/route', [DummyController::class, 'hasResolvedRequest'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_resolves_properties_from_form_request_when_no_property_type_is_present(): void
    {
        Route::get('test/route', [DummyController::class, 'hasResolvedRequestNoPropType'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_resolves_properties_from_form_request_object_as_parameters(): void
    {
        Route::get('test/route', [DummyController::class, 'hasResolvedQueryRequest'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_builds_an_text_response(): void
    {
        Route::get('test/route', [DummyController::class, 'hasTextResponse'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_builds_an_anonymous_response(): void
    {
        Route::get('test/route', [DummyController::class, 'hasAnonymousResponse'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_fails_an_anonymous_response_thats_unsupported(): void
    {
        $this->expectException(OpenApiException::class);
        $this->expectExceptionCode(OpenApiException::UNSUPPORTED_TYPE);

        Route::get('test/route', [DummyController::class, 'hasAnonymousResponseWithUnsupported'])->name('test.route');

        $this->artisan('openapi:generate');
    }

    /** @test */
    public function it_builds_an_anonymous_request(): void
    {
        Route::get('test/route', [DummyController::class, 'hasAnonymousRequest'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_builds_an_anonymous_request_in_body(): void
    {
        Route::post('test/route', [DummyController::class, 'hasAnonymousRequest'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_builds_a_paginated_response(): void
    {
        Route::post('test/route', [DummyController::class, 'paginatedResponse'])->name('test.route');

        $this->artisan('openapi:generate');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_generates_authentication_with_scopes()
    {
        config(['openapi.client.route_regex' => '|.*|']);

        Route::post('test/route', [DummyController::class, 'routeWithAuth'])->name('test.route');

        $this->artisan('openapi:generate client');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_filters_by_tag()
    {
        Route::post('test/route', [DummyController::class, 'hasPathAndTagAttribute'])->name('test.route');
        Route::post('test/route2', [DummyController::class, 'hasPathAndTagAttribute2'])->name('test.route2');

        $this->artisan('openapi:generate --tag="Tag Test 2"');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }

    /** @test */
    public function it_filters_by_api()
    {
        config(['openapi.default.route_regex' => '|^test/route$|']);
        config(['openapi.client.route_regex' => '|^test/route2$|']);

        Route::post('test/route', [DummyController::class, 'hasPathAndTagAttribute'])->name('test.route');
        Route::post('test/route2', [DummyController::class, 'hasPathAndTagAttribute2'])->name('test.route2');

        $this->artisan('openapi:generate client');

        $this->assertMatchesTextSnapshot(Storage::get('docs/openapi.json'));
    }
}

enum DummyBackedEnum: string
{
    case Foo = 'foo';

    case Bar = 'bar';
}

enum DummyBackedIntEnum: int
{
    case Foo = 42;

    case Bar = 99;
}

enum DummyEnum
{
    case Foo;

    case Bar;
}

/**
 * @method static self foo()
 * @method static self bar()
 */
class DummySpatieEnum extends SpatieEnum
{
}

class DummyData extends Data implements HasOpenApiSchema
{
    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function ($builder) {
            $builder->body('test')->example('foobarbaz');
        });
    }
}

class DummyResolvedData extends Data implements HasOpenApiSchema
{
    public function __construct(
        public string $stringValue,
        public int $intValue,
        public bool $boolValue,
        public float $floatValue,
        public DummyBackedEnum $backedEnumValue,
        public DummyBackedIntEnum $backedEnumIntValue,
        public Money $moneyValue,
        public DummyData $dataValue,
        public DummyData|bool $unionValue,
        public ?DummyData $nullableData,
        public string|null $nullableString,
        public DummyEnum $enumValue,
        public DummySpatieEnum $spatieEnum,
        #[DataCollectionOf(DummyData::class)]
        public DataCollection $dataCollection,
        public array $arrayValue,
    ) {
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function ($builder) {
            $builder->body('before')->example('foobarbaz');
            $builder->resolve(static::class);
            $builder->body('after')->example('foobarbaz');
        });
    }
}

class DummyRequest extends FormRequest implements HasOpenApiSchema
{
    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function (PropertiesBuilder $builder) {
            $builder->body('requiredBodyParameter')->string()->example('im_a_body_param');
            $builder->body('optionalBodyParameter')->string()->example('im_a_body_param')->optional();
            $builder->body('booleanBodyParameter')->bool()->example(false);
            $builder->body('arrayBodyParameter')->string()->collection()->example('foo');
            $builder->body('integerBodyParameter')->int()->example(1);
            $builder->body('floatBodyParameter')->number()->example(1.0);
            $builder->body('backedEnumBodyParameter')->enum(DummyBackedEnum::class)->example(DummyBackedEnum::Foo->value);
            $builder->body('objectBodyParameter')->schema(DummyData::class);
            $builder->body('arrayObjectBodyParameter')->schema(DummyData::class)->collection()->optional();
            $builder->query('requiredQueryParameter')->example('im_a_query_param');
            $builder->query('optionalQueryParameter')->optional()->example('foobarbaz');
            $builder->query('booleanQueryParameter')->bool()->example(true);
            $builder->query('arrayQueryParameter')->int()->collection()->example(12);
            $builder->query('floatQueryParameter')->number()->example(123.56)->min(100);
            $builder->query('integerQueryParameter')->int()->example(12)->max(99);
            $builder->query('backedEnumBodyParameter')->enum(DummyBackedEnum::class)->example(DummyBackedEnum::Foo->value);
            $builder->header('requiredHeader')->example('X-TEST-HEADER');
            $builder->header('optionalHeader')->example('X-TEST-HEADER')->optional();
        });
    }
}

class DummyRequestNoPropType extends FormRequest implements HasOpenApiSchema
{
    public function rules(): array
    {
        return [
            'dummyInteger' => 'required|integer',
        ];
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            fn (PropertiesBuilder $builder) => $builder->resolve(static::class)
        );
    }
}
class DummyResolvedRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules(): array
    {
        return [
            'dummyInteger' => 'required|integer',
            'dummyNumeric' => [
                'sometimes',
                'numeric',
            ],
            'dummyBoolean' => [
                'boolean',
            ],
            'dummyDecimal' => [
                'decimal',
            ],
            'dummyArray' => [
                'array:required,numeric',
            ],
            'stringWithSize' => [
                'string',
                'size:256',
            ],
            'stringWithBetween' => [
                'string',
                'between:20,30',
            ],
            'dummyArrayInteger' => [
                'required',
                'array:integer',
            ],
            'dummyArrayString' => 'required|array:required,string,size:5',
            'dummyArrayBoolean' => [
                'array:boolean',
            ],
            'dummyEnum' => [
                'required',
                new Enum(DummyBackedEnum::class),
            ],
            'dummySet' => [
                Rule::in([1, 2, 3]),
            ],
            'dummyDate' => [
                'date',
            ],
            'dummyFormattedDate' => [
                'date_format:Y-m-d',
            ],
            'dummyMinimumValue' => [
                'integer',
                'min:2',
            ],
            'dummyMinimumValueFloat' => [
                'decimal',
                'min:2.7',
            ],
            'dummyMaximumValue' => [
                'integer',
                'min:1',
                'max:2',
            ],
            'dummyMaximumValueFloat' => [
                'decimal',
                'min:0.8',
                'max:2.7',
            ],
            'dummy.dot' => [
                'required',
                'decimal',
            ],
            'dummy.dot2' => [
                'required',
                'decimal',
            ],
            'dummy.dot3.foo' => [
                'required',
                'decimal',
            ],
            'dummyNestedArray.*.foo' => [
                'required',
                'string',
            ],
            'dummyNestedArray.*.bar' => [
                'required',
                'string',
            ],
            'dummyNestedArrayPrimitive.*' => [
                'required',
                'string',
            ],
            'dummyBackedEnum' => [
                new Enum(DummyBackedEnum::class),
            ],
            'dummyEnum' => [
                new Enum(DummyEnum::class),
            ],
            'dummySpatieEnum' => [
                new AcceptedEnum(DummySpatieEnum::class),
            ],
        ];
    }
}

class DummyResolvedQueryRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function rules(): array
    {
        return [
            'dummyInteger' => 'required|integer',
            'dummyNumeric' => [
                'sometimes',
                'numeric',
            ],
            'dummyBoolean' => [
                'boolean',
            ],
            'dummyDecimal' => [
                'decimal',
            ],
            'dummyArray' => [
                'array:required,numeric',
            ],
            'stringWithSize' => [
                'string',
                'size:256',
            ],
            'stringWithBetween' => [
                'string',
                'between:20,30',
            ],
            'dummyArrayInteger' => [
                'required',
                'array:integer',
            ],
            'dummyArrayString' => 'required|array:required,string,size:5',
            'dummyArrayBoolean' => [
                'array:boolean',
            ],
            'dummyEnum' => [
                'required',
                new Enum(DummyBackedEnum::class),
            ],
            'dummySet' => [
                Rule::in([1, 2, 3]),
            ],
            'dummyDate' => [
                'date',
            ],
            'dummyFormattedDate' => [
                'date:Y-m-d',
            ],
            'dummyMinimumValue' => [
                'integer',
                'min:2',
            ],
            'dummyMinimumValueFloat' => [
                'decimal',
                'min:2.7',
            ],
            'dummyMaximumValue' => [
                'integer',
                'min:1',
                'max:2',
            ],
            'dummyMaximumValueFloat' => [
                'decimal',
                'min:0.8',
                'max:2.7',
            ],
            'dummy.dot.notation.is.supported' => [
                'required',
                'decimal',
            ],
            'dummyBackedEnum' => [
                new Enum(DummyBackedEnum::class),
            ],
            'dummyEnum' => [
                new Enum(DummyEnum::class),
            ],
            'dummySpatieEnum' => [
                new AcceptedEnum(DummySpatieEnum::class),
            ],
        ];
    }
}

class DummyController
{
    #[Operation('Path Test', 'This is a test of the path attribute.')]
    public function hasPathAttribute()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Tag('Tag Test', 'This is a test of the tag attribute.')]
    public function hasPathAndTagAttribute()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test 2')]
    #[Tag('Tag Test 2', 'This is a test of the tag attribute.')]
    public function hasPathAndTagAttribute2()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test 2')]
    #[Tag('Tag Test', 'This is a test of the tag attribute.')]
    public function hasPathAndTagAttribute3()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Response(DummyData::class, status: 201, description: 'A 201 response.')]
    public function hasResponseAttribute()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Request(DummyRequest::class, description: 'An example request body.')]
    public function hasRequestAttribute()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Response(DummyResolvedData::class, description: 'An example request body.')]
    public function hasResolvedProperties()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Request(DummyResolvedRequest::class, description: 'An example request body.')]
    public function hasResolvedRequest()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Request(DummyResolvedQueryRequest::class, description: 'An example request body.')]
    public function hasResolvedQueryRequest()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Request(DummyRequestNoPropType::class, description: 'An example request body.')]
    public function hasResolvedRequestNoPropType()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Response(DummyData::class, type: 'text/plain')]
    #[Request(DummyRequest::class, type: 'text/plain')]
    public function hasTextResponse()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Response([
        'stringData' => 'testing...',
        'intData' => 1,
        'floatData' => 12.34,
        'booleanData' => false,
        'schemaData' => DummyData::class,
        'listData' => [
            DummyData::class,
        ],
        'enumData' => DummyBackedEnum::Foo->value,
        'nestedData' => [
            'stringData' => 'testing...',
            'intData' => 1,
            'floatData' => 12.34,
            'booleanData' => false,
            'schemaData' => DummyData::class,
            'listData' => [
                DummyData::class,
            ],
        ],
    ])]
    public function hasAnonymousResponse()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Request([
        'stringData' => 'testing...',
        'intData' => 1,
        'floatData' => 12.34,
        'booleanData' => false,
        'schemaData' => DummyData::class,
        'listData' => [
            DummyData::class,
        ],
        'enumData' => DummyBackedEnum::Foo->value,
        'nestedData' => [
            'stringData' => 'testing...',
            'intData' => 1,
            'floatData' => 12.34,
            'booleanData' => false,
            'schemaData' => DummyData::class,
            'listData' => [
                DummyData::class,
            ],
        ],
    ])]
    public function hasAnonymousRequest()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Path Test')]
    #[Response([
        'enumData' => DummyBackedEnum::Foo,
        'enumClass' => DummyBackedEnum::class,
    ])]
    public function hasAnonymousResponseWithUnsupported()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Paginated Response')]
    #[Response(DummyData::class, isPaginated: true)]
    public function paginatedResponse()
    {
        return ['data' => 'testing...'];
    }

    #[Operation('Route with Auth')]
    #[Authentication(scopes: [Scope::ReadTeamMembers->value])]
    public function routeWithAuth()
    {
        return ['data' => 'testing...'];
    }
}
