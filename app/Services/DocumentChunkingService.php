<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Facades\DB;

class DocumentChunkingService
{
    public function __construct(
        private DocumentChunker $chunker,
    ) {}

    public function chunkDocument(Document $document): Document
    {
        $chunks = $this->chunker->chunkFile($document->absolutePath());

        return DB::transaction(function () use ($document, $chunks) {
            $document->chunks()->delete();

            foreach ($chunks as $position => $content) {
                $document->chunks()->create([
                    'position' => $position,
                    'content' => $content,
                ]);
            }

            return $document->load('chunks');
        });
    }
}
