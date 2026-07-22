<?php

namespace App\Services\Ai;

use Anthropic\Lib\Attributes\Constrained;
use Anthropic\Lib\Concerns\StructuredOutputModelTrait;
use Anthropic\Lib\Contracts\StructuredOutputModel;

/**
 * Схема структурированного ответа Claude для анализа обращения.
 * SDK автоматически строит JSON Schema из типов свойств.
 */
class CommentInsights implements StructuredOutputModel
{
    use StructuredOutputModelTrait;

    #[Constrained(description: "Тональность комментария: strictly one of 'positive', 'neutral', 'negative'")]
    public string $sentiment;

    #[Constrained(description: "Тип обращения: strictly one of 'question', 'job_offer', 'collaboration', 'feedback', 'complaint', 'spam', 'other'")]
    public string $category;

    #[Constrained(description: 'Краткое (1-2 предложения) резюме обращения на русском языке')]
    public string $summary;

    #[Constrained(description: 'Вежливый черновик ответа пользователю на русском языке, 2-4 предложения, без приветствия и подписи')]
    public string $suggestedReply;
}
