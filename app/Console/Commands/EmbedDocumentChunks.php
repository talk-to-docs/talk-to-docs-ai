<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Services\ChunkEmbeddingService;
use Illuminate\Console\Command;
use Throwable;

class EmbedDocumentChunks extends Command
{
    protected $signature = 'documents:embed {filename=BUYING_GROUP_FAQS.pdf}';

    protected $description = 'Create embeddings for the stored chunks of a document';

    public function handle(ChunkEmbeddingService $embeddings): int
    {
        $document = Document::query()
            ->where('filename', $this->argument('filename'))
            ->first();

        if (! $document) {
            $this->error('Document not found. Chunk it first.');

            return self::FAILURE;
        }

        try {
            $document = $embeddings->embedDocument($document);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($document->chunks->count().' chunks embedded for '.$document->filename);

        return self::SUCCESS;
    }
}
