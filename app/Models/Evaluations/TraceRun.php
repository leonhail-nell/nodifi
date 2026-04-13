<?php

declare(strict_types=1);

namespace App\Models\Evaluations;

use App\Insights\Data\TraceInputData;
use App\Insights\Data\TraceInputs\ConverseWithBedrockInputData;
use App\Insights\Data\TraceInputs\DecomposeQueryInputData;
use App\Insights\Data\TraceInputs\RetrieveQueriesInputData;
use App\Insights\Data\TraceInputs\UserQueryInputData;
use App\Insights\Data\TraceOutputData;
use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Data\TraceOutputs\DecomposeQueryOutputData;
use App\Insights\Data\TraceOutputs\RetrieveQueriesOutputData;
use App\Insights\Enums\TraceStepType;
use App\Models\Concerns\StoresFiles;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

/**
 * @property TraceInputData $input_data
 * @property TraceOutputData $output_data
 */
class TraceRun extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use StoresFiles;

    protected $table = 'insights_trace_runs';

    protected $guarded = [
        'id',
        'created_at',
        'deleted_at',
    ];

    /**
     * @return BelongsTo<EvaluationRun, $this>
     */
    public function evaluationRun()
    {
        return $this->belongsTo(EvaluationRun::class);
    }

    /**
     * @return BelongsTo<Example, $this>
     */
    public function example()
    {
        return $this->belongsTo(Example::class);
    }

    /**
     * @return BelongsTo<Turn, $this>
     */
    public function turn()
    {
        return $this->belongsTo(Turn::class);
    }

    public function isQueryDecomposition(): bool
    {
        return $this->step_type === TraceStepType::QueryDecomposition;
    }

    public function isRetrieval(): bool
    {
        return $this->step_type === TraceStepType::Retrieval;
    }

    public function isLlmGeneration(): bool
    {
        return $this->step_type === TraceStepType::LlmGeneration;
    }

    public function isUserQuery(): bool
    {
        return $this->step_type === TraceStepType::UserQuery;
    }

    public function asDecomposeQueryInput(): DecomposeQueryInputData
    {
        if ($this->step_type !== TraceStepType::QueryDecomposition) {
            throw new RuntimeException("Cannot cast input_data to DecomposeQueryInputData when step_type is {$this->step_type->value}");
        }

        if (! $this->input_data instanceof DecomposeQueryInputData) {
            throw new RuntimeException('Expected input_data to be DecomposeQueryInputData but got '.get_class($this->input_data));
        }

        return $this->input_data;
    }

    public function asDecomposeQueryOutput(): DecomposeQueryOutputData
    {
        if ($this->step_type !== TraceStepType::QueryDecomposition) {
            throw new RuntimeException("Cannot cast output_data to DecomposeQueryOutputData when step_type is {$this->step_type->value}");
        }

        if (! $this->output_data instanceof DecomposeQueryOutputData) {
            throw new RuntimeException('Expected output_data to be DecomposeQueryOutputData but got '.get_class($this->output_data));
        }

        return $this->output_data;
    }

    public function asRetrieveQueriesInput(): RetrieveQueriesInputData
    {
        if ($this->step_type !== TraceStepType::Retrieval) {
            throw new RuntimeException("Cannot cast input_data to RetrieveQueriesInputData when step_type is {$this->step_type->value}");
        }

        if (! $this->input_data instanceof RetrieveQueriesInputData) {
            throw new RuntimeException('Expected input_data to be RetrieveQueriesInputData but got '.get_class($this->input_data));
        }

        return $this->input_data;
    }

    public function asRetrieveQueriesOutput(): RetrieveQueriesOutputData
    {
        if ($this->step_type !== TraceStepType::Retrieval) {
            throw new RuntimeException("Cannot cast output_data to RetrieveQueriesOutputData when step_type is {$this->step_type->value}");
        }

        if (! $this->output_data instanceof RetrieveQueriesOutputData) {
            throw new RuntimeException('Expected output_data to be RetrieveQueriesOutputData but got '.get_class($this->output_data));
        }

        return $this->output_data;
    }

    public function asConverseWithBedrockInput(): ConverseWithBedrockInputData
    {
        if ($this->step_type !== TraceStepType::LlmGeneration) {
            throw new RuntimeException("Cannot cast input_data to ConverseWithBedrockInputData when step_type is {$this->step_type->value}");
        }

        if (! $this->input_data instanceof ConverseWithBedrockInputData) {
            throw new RuntimeException('Expected input_data to be ConverseWithBedrockInputData but got '.get_class($this->input_data));
        }

        return $this->input_data;
    }

    public function asConverseWithBedrockOutput(): ConverseWithBedrockOutputData
    {
        if ($this->step_type !== TraceStepType::LlmGeneration) {
            throw new RuntimeException("Cannot cast output_data to ConverseWithBedrockOutputData when step_type is {$this->step_type->value}");
        }

        if (! $this->output_data instanceof ConverseWithBedrockOutputData) {
            throw new RuntimeException('Expected output_data to be ConverseWithBedrockOutputData but got '.get_class($this->output_data));
        }

        return $this->output_data;
    }

    public function asUserQueryInput(): UserQueryInputData
    {
        if ($this->step_type !== TraceStepType::UserQuery) {
            throw new RuntimeException("Cannot cast input_data to UserQueryInputData when step_type is {$this->step_type->value}");
        }

        if (! $this->input_data instanceof UserQueryInputData) {
            throw new RuntimeException('Expected input_data to be UserQueryInputData but got '.get_class($this->input_data));
        }

        return $this->input_data;
    }

    public function scopeRetrieval(Builder $query): void
    {
        $query->where('step_type', TraceStepType::Retrieval);
    }

    public function scopeQueryDecomposition(Builder $query): void
    {
        $query->where('step_type', TraceStepType::QueryDecomposition);
    }

    public function scopeLlmGeneration(Builder $query): void
    {
        $query->where('step_type', TraceStepType::LlmGeneration);
    }

    public function scopeUserQuery(Builder $query): void
    {
        $query->where('step_type', TraceStepType::UserQuery);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'evaluation_run_id' => 'string',
            'example_id' => 'string',
            'turn_id' => 'string',
            'step_type' => TraceStepType::class,
            'input_data' => TraceInputData::class,
            'output_data' => TraceOutputData::class,
            'started_at' => 'datetime:Y-m-d H:i:s.u',
            'finished_at' => 'datetime:Y-m-d H:i:s.u',
            'interaction_message_id' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
