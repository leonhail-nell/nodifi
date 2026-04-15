<?php

declare(strict_types=1);

namespace App\Insights\Evaluators;

use App\Insights\Contracts\EvaluatesExample;
use App\Insights\Data\EvaluatorResultData;
use App\Insights\Data\EvaluatorTurnData;
use App\Insights\Enums\Evaluator;
use App\Insights\Enums\LlmModel;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
use Illuminate\Support\Collection;

final readonly class CountIncorrectLendersEvaluator implements EvaluatesExample
{
    private const SCORE_NAME = 'count_incorrect_lenders';

    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    /**
     * @param  Collection<int, EvaluatorTurnData>  $turns
     */
    public function evaluate(Collection $turns): EvaluatorResultData
    {
        $result = $this->runLlmJudge($turns);

        $output = $result['output']['message']['content'][0]['text'] ?? '';
        $score = $this->extractScore($output);

        return new EvaluatorResultData(
            evaluator: Evaluator::CountIncorrectLenders,
            scoreName: self::SCORE_NAME,
            scoreValue: $score,
            generatedOutput: $output,
        );
    }

    /**
     * @param  Collection<int, EvaluatorTurnData>  $turns
     */
    private function runLlmJudge(Collection $turns): Result
    {
        $prompt = $this->buildJudgePrompt($turns);

        $request = [
            'modelId' => LlmModel::ClaudeSonnet4->toBedrockModelId(),
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],
            'system' => [
                [
                    'text' => 'You are an expert evaluator for a finance broker assistant. Your task is to evaluate whether the generated responses accurately count and list lenders. Be precise and objective in your evaluation.',
                ],
            ],
            'inferenceConfig' => [
                'temperature' => 0.0,
            ],
        ];

        return $this->bedrockRuntimeClient->converse($request);
    }

    /**
     * @param  Collection<int, EvaluatorTurnData>  $turns
     */
    private function buildJudgePrompt(Collection $turns): string
    {
        $turn = $turns->first();

        return <<<PROMPT
        You are a helpful agent which can count the number of lenders incorrectly recommended by an AI chatbot against a grounded-truth version.

        You are given the ground-truth answer and the generated response.

        You need to compare the generated response to identify the total number of lender names which are not recommended or with conditions in the grounded-truth. Lender names are to be treated case-insensitive and can be a close match or abbreviated.

        When evaluating the response, the focus is on the relationship between the ground-truth answer and the generated response.

        The result should be a numerical value containing the total number of recommended lender names which were in the generated response but not in the grounded truth.

        Notes:
        - Loan market group asset finance is not a lender

        Here are two examples of a correct output:

        <examples>
        <example_1>
        Grounded-truth:
        You're looking for lenders that will finance boats. Based on the available policy information, here are the lenders that offer boat financing.

        ## Matching lenders:
        - AMMF
        - Finance 1
        - Now Finance
        - Pepper

        ## Lenders with conditions:
        - Latitude
        - Sailboats must be less than 30ft

        Generated response:
        You're looking for lenders that will finance boats.

        ## Matching lenders:
        - AMMF
        - Latitude
        - Now Finance
        - Pepper
        - Finance 1

        <evaluation>
            <score>0</score>
        </evaluation>
        </example_1>

        <example_2>
        Grounded-truth:
        You're looking for a lender who offers refinance with weekly repayments. Based on the available policy information, here are the lenders that fully meet your criteria.

        ## Matching lenders:
        - ACL
        - Finance 1
        - Firstmac
        - Latitude
        - Liberty
        - Metro
        - Now Finance
        - Wisr

        ## Lenders with specific conditions:
        - MoneyMe Autopay
        - Refinance only available for dealer sales

        Generated response:
        You're looking for a lender who offers refinance with weekly repayments.

        ## Matching lenders:
        - Now Finance
        - Finance 1
        - Pepper
        - METRO
        - Firstmac
        - ACL

        ## Lenders with conditions:
        - MoneyMe AutoPay
        - Refinance only available for dealer sales
        - Weekly payments can only be set up after settlement (payments initially set up monthly)

        Output Answer = 1
        </example_2>
        </examples>

        Your task starts here:

        Ground-truth Answer:
        <grounded_truth>
        {$turn?->expectedAnswer}
        </grounded_truth>

        Generated response:
        <generated>
        {$turn?->generatedResponse}
        </generated>

        Use the scratchpad for your analysis:
        <scratchpad>
        [Use this space to compare the lenders and help count the incorrectly recommended lenders]
        </scratchpad>

        Then provide your response in this exact format at the end:
        <evaluation>
            <score>Output the count of incorrect lenders here</score>
        </evaluation>
        PROMPT;
    }

    private function extractScore(string $output): ?float
    {
        if (preg_match('/<score>([\d.]+)<\/score>/', $output, $matches)) {
            return (float) $matches[1];
        }

        return null;
    }
}
