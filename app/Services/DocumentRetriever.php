<?php

namespace App\Services;

use App\Models\Chunk;
use App\Models\Document;
use Illuminate\Support\Collection;
use RuntimeException;

class DocumentRetriever
{
    public function __construct(
        private EmbeddingGenerator $generator,
    ) {}

    /**
     * @return Collection<int, Chunk>
     */
    public function topK(Document $document, string $query, ?int $topK = null): Collection
    {
        $topK ??= (int) config('documents.retrieval.top_k', 5);

        if (! $document->isEmbedded()) {
            throw new RuntimeException('Create embeddings before asking a question.');
        }

        $vector = $this->generator->generate([$query])[0];

        return Chunk::query()
            ->where('document_id', $document->id)
            ->whereNotNull('embedding')
            ->select(['id', 'document_id', 'position', 'content'])
            ->selectVectorDistance('embedding', $vector, as: 'distance')
            ->orderByVectorDistance('embedding', $vector)
            ->limit(max(1, $topK))
            ->get();
    }
}
