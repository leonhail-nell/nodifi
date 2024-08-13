<?php

declare(strict_types=1);

namespace Tests\Feature\Actions;

use App\Actions\MapIdToSnowflake;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Storage::fake();

    Storage::put('snowflakes/users.csv', '
20,882045035003240448
21,882045035368144896
22,882045035728855040
23,882045036097953792
24,882045036525772800
25,882045036886482944
26,882045037226221568
27,882045037599514624
28,882045038094442496
29,882045038530650112
30,882045038891360256');

    Storage::put('snowflakes/groups.csv', '
30,882045042859171840
41,882045043358294016
42,882045043693838336
43,882045044079714304
44,882045044490756096
45,882045045136678912
46,882045045774213120
47,882045046105563136
48,882045046793428992
49,882045047162527744
50,882045047577763840');

    Storage::put('snowflakes/applications.csv', '
60,882045051503632384
61,882045051881119744
62,882045052367659008
63,882045052707397632
64,882045053084884992
65,882045053433012224
66,882045053772750848
67,882045054108295168
68,882045054477393920
69,882045054846492672
70,882045055328837632');
});

describe('MapIdToSnowflake', function () {
    it('maps old user id to snowflakes', function () {
        expect((new MapIdToSnowflake())->__invoke('user', 22))
            ->toBe(882045035728855040);
    });

    it('maps old group id to snowflakes', function () {
        expect((new MapIdToSnowflake())->__invoke('group', 46))
            ->toBe(882045045774213120);
    });

    it('maps old application id to snowflakes', function () {
        expect((new MapIdToSnowflake())->__invoke('application', 69))
            ->toBe(882045054846492672);
    });

    it('gracefully fails with bad data', function () {
        Storage::put('snowflakes/applications.csv', 'asjhkdgf');

        expect((new MapIdToSnowflake())->__invoke('application', 69))
            ->toBe(69);
    });

    it('gracefully handles bad data in csv', function () {
        Storage::put('snowflakes/applications.csv', '
60,fsdgasd',
        );

        expect((new MapIdToSnowflake())->__invoke('application', 60))
            ->toBe(60);
    });

    it('explodes with bad resource', function () {
        (new MapIdToSnowflake())->__invoke('notaresource', 69);
    })->expectException(RuntimeException::class);

    it('gracefully fails with bad filename', function () {
        Storage::delete('snowflakes/applications.csv');

        expect((new MapIdToSnowflake())->__invoke('application', 69))
            ->toBe(69);
    });

    it('returns a snowflake if a snowflake is given', function () {
        expect((new MapIdToSnowflake())->__invoke('user', 882045035728855040))
            ->toBe(882045035728855040);
    });
});
