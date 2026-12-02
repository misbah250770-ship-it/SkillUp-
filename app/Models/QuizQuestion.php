<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestion extends Model
{
    use HasBilingualFields;

    protected $fillable = [
        'quiz_id',
        'question',
        'question_en',
        'options',
        'options_en',
        'correct_index',
        'explanation',
        'explanation_en',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'options_en' => 'array',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
}
