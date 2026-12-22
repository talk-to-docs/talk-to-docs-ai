<?php

namespace App\Services;

use App\Models\Document;

class DocumentIngestionService
{
    public function __construct(
        private DocumentChunkingService $chunking,
        private ChunkEmbeddingService $embeddings,
    ) {}

    public function ingest(Document $document): Document
    {
        $document = $this->chunking->chunkDocument($document);

        return $this->embeddings->embedDocument($document);
    }
}
