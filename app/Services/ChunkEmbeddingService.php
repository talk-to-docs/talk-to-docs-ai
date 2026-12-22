<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ChunkEmbeddingService
{
    public function __construct(
        private EmbeddingGenerator $generator,
    ) {}

    public function embedDocument(Document $document): Document
    {
        $chunks = $document->chunks()->orderBy('position')->get();

        if ($chunks->isEmpty()) {
            throw new RuntimeException('Chunk the document before creating embeddings.');
        }

        $vectors = $this->generator->generate(
            $chunks->pluck('content')->all(),
        );

        DB::transaction(function () use ($chunks, $vectors): void {
            foreach ($chunks as $index => $chunk) {
                $chunk->update([
                    'embedding' => $vectors[$index],
                ]);
            }
        });

        return $document->load('chunks');
    }
}
