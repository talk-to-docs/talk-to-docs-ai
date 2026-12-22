<?php

namespace App\Services;

use App\Ai\Agents\DocumentAnswerAgent;
use App\Models\Chunk;
use App\Models\Document;
use Illuminate\Support\Collection;

class DocumentQueryService
{
    public function __construct(
        private DocumentRetriever $retriever,
    ) {}

    /**
     * @return array{answer: string, matches: Collection<int, Chunk>}
     */
    public function ask(Document $document, string $query): array
    {
        $matches = $this->retriever->topK($document, $query);

        $excerpts = $matches
            ->values()
            ->map(fn (Chunk $chunk, int $index) => '['.($index + 1).'] '.$chunk->content)
            ->implode("\n\n");

        $response = DocumentAnswerAgent::make()->prompt(
            "Question:\n{$query}\n\nDocument excerpts:\n{$excerpts}",
            provider: config('documents.chat.provider'),
            model: config('documents.chat.model') ?: null,
        );

        return [
            'answer' => trim((string) $response),
            'matches' => $matches,
        ];
    }
}
