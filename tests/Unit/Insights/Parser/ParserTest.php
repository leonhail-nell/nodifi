<?php

declare(strict_types=1);

use App\Insights\Parser\Parser;
use Tests\TestCase;

uses(TestCase::class);

describe('Parser', function () {
    it('extracts content from response tags', function () {
        $textChunks = [
            '<response>',
            'Hello ',
            'World',
            '</response>',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->outputBuffer)->toBe('Hello World');
    });

    it('captures content in scratchpad tags to scratchpadBuffer', function () {
        $textChunks = [
            '<scratchpad>',
            'This should be captured',
            '</scratchpad>',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->scratchpadBuffer)->toBe('This should be captured');
        expect($parser->outputBuffer)->toBe('');
    });

    it('handles both scratchpad and response tags', function () {
        $textChunks = [
            '<scratchpad>',
            'Internal thinking here',
            '</scratchpad>',
            '<response>',
            'Actual response',
            '</response>',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->scratchpadBuffer)->toBe('Internal thinking here');
        expect($parser->outputBuffer)->toBe('Actual response');
    });

    it('handles tags split across chunks', function () {
        $textChunks = [
            '<scrat',
            'chpad>',
            'Skip this',
            '</scrat',
            'chpad>',
            '<res',
            'ponse>',
            'Keep this',
            '</res',
            'ponse>',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->outputBuffer)->toBe('Keep this');
    });

    it('ignores content outside any tags', function () {
        $textChunks = [
            'This is ignored',
            '<response>',
            'This is captured',
            '</response>',
            'This is also ignored',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->outputBuffer)->toBe('This is captured');
    });

    it('handles multiple response blocks', function () {
        $textChunks = [
            '<response>',
            'First',
            '</response>',
            '<response>',
            'Second',
            '</response>',
        ];

        $parser = new Parser();

        foreach ($textChunks as $chunk) {
            $parser->parse($chunk);
        }

        expect($parser->outputBuffer)->toBe('FirstSecond');
    });

    it('handles newlines and special characters in response', function () {
        $parser = new Parser();

        $parser->parse("<scratchpad>\nThinking...\n</scratchpad>\n<response>\nLine 1\nLine 2\n</response>");

        expect($parser->outputBuffer)->toBe("\nLine 1\nLine 2\n");
    });

    it('handles > and < characters in scratchpad + response', function () {
        $parser = new Parser();

        $parser->parse('<scratchpad>I am thinking >3.5 crabs and not tiny litte crabs < snip snip</scratchpad><response>Yes the answer is >3.5 crabs not little crabs < haha snip</response>');

        expect($parser->outputBuffer)->toBe('Yes the answer is >3.5 crabs not little crabs < haha snip');
    });

    it('returns newly parsed content on each parse call', function () {
        $parser = new Parser();

        $result1 = $parser->parse('<response>Hello ');
        expect($result1)->toBe('Hello ');

        $result2 = $parser->parse('World');
        expect($result2)->toBe('World');

        $result3 = $parser->parse('</response>');
        expect($result3)->toBe('');

        // Verify outputBuffer still accumulates
        expect($parser->outputBuffer)->toBe('Hello World');
    });

    it('preserves the full input in buffer', function () {
        $parser = new Parser();
        $input = '<scratchpad>Think</scratchpad><response>Answer</response>';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('Answer');
    });

    it('missing start scratchpad tag is handled correctly', function () {
        $parser = new Parser();
        $input = 'Think</scratchpad>Answer</response>';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('');
    });

    it('missing end scratchpad tag is handled correctly', function () {
        $parser = new Parser();
        $input = '<scratchpad><response>Answer</response>';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('');
    });

    it('missing start response tag is handled correctly', function () {
        $parser = new Parser();
        $input = '<scratchpad>My thinking...</scratchpad>Answer</response>';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('');
    });

    it('missing end response tag is handled correctly', function () {
        $parser = new Parser();
        $input = '<scratchpad>My thinking...</scratchpad><response>Answer';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('Answer');
    });

    it('doesnt parse scratchpad tags from repsonse content', function () {
        $parser = new Parser();
        $input = '<scratchpad>My thinking...</scratchpad><response>Ans<scratchpad></response>';

        $parser->parse($input);

        expect($parser->buffer)->toBe($input);
        expect($parser->outputBuffer)->toBe('Ans<scratchpad>');
    });
});
