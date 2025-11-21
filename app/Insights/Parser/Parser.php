<?php

declare(strict_types=1);

namespace App\Insights\Parser;

class Parser
{
    private const START_TAG = '<';

    private const START_SCRATCHPAD = '<scratchpad>';

    private const END_SCRATCHPAD = '</scratchpad>';

    private const START_RESPONSE = '<response>';

    private const END_RESPONSE = '</response>';

    public string $buffer = '';

    public string $outputBuffer = '';

    public string $scratchpadBuffer = '';

    private string $tagBuffer = '';

    private ParserState $state = ParserState::AWAITING_TAG;

    private string $currentParsedChunk = '';

    public function __construct() {}

    public function parse(string $chunk): string
    {
        $this->currentParsedChunk = '';

        for ($i = 0; $i < strlen($chunk); $i++) {
            $char = $chunk[$i];
            $this->buffer .= $char;

            $this->processCharacter($char);
        }

        return $this->currentParsedChunk;
    }

    private function processCharacter(string $char): void
    {
        match ($this->state) {
            ParserState::AWAITING_TAG => $this->handleAwaitingTag($char),
            ParserState::IN_SCRATCHPAD => $this->handleInTag(
                char: $char,
                endTag: self::END_SCRATCHPAD,
                appendToBuffer: fn ($content) => $this->scratchpadBuffer .= $content
            ),
            ParserState::IN_RESPONSE => $this->handleInTag(
                char: $char,
                endTag: self::END_RESPONSE,
                appendToBuffer: function ($content) {
                    $this->outputBuffer .= $content;
                    $this->currentParsedChunk .= $content;
                }
            ),
        };
    }

    private function handleAwaitingTag(string $char): void
    {
        if ($this->tagBuffer !== '' || $char === self::START_TAG) {
            $this->tagBuffer .= $char;
        }

        match ($this->tagBuffer) {
            self::START_SCRATCHPAD => $this->transitionTo(ParserState::IN_SCRATCHPAD),
            self::START_RESPONSE => $this->transitionTo(ParserState::IN_RESPONSE),
            default => function () {
                $partialMatch = str_starts_with($this->tagBuffer, self::START_SCRATCHPAD) || str_starts_with($this->tagBuffer, self::START_RESPONSE);

                if (! $partialMatch) {
                    $this->clearAndRestartTagBuffer('');
                }
            },
        };
    }

    private function handleInTag(string $char, string $endTag, callable $appendToBuffer): void
    {
        if ($this->tagBuffer !== '' || $char === self::START_TAG) {
            $this->tagBuffer .= $char;

            if ($this->tagBuffer === $endTag) {
                $this->transitionTo(ParserState::AWAITING_TAG);
            } elseif (! str_starts_with($endTag, $this->tagBuffer)) {
                $appendToBuffer($this->tagBuffer);
                $this->clearAndRestartTagBuffer($char);
            }
        } else {
            $appendToBuffer($char);
        }
    }

    private function transitionTo(ParserState $newState): void
    {
        $this->state = $newState;
        $this->tagBuffer = '';
    }

    private function clearAndRestartTagBuffer(string $char): void
    {
        $this->tagBuffer = '';

        if ($char === self::START_TAG) {
            $this->tagBuffer = self::START_TAG;
        }
    }
}
