<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Services\DocumentChunkingService;
use Illuminate\Console\Command;

class ChunkDocument extends Command
{
    protected $signature = 'documents:chunk {filename=BUYING_GROUP_FAQS.pdf}';

    protected $description = 'Extract a document, split it into chunks, and store the chunks';

    public function handle(DocumentChunkingService $chunking): int
    {
        $document = Document::query()
            ->where('filename', $this->argument('filename'))
            ->first();

        if (! $document) {
            $this->error('Document not found.');

            return self::FAILURE;
        }

        $document = $chunking->chunkDocument($document);

        $this->info($document->chunks->count().' chunks stored for '.$document->filename);

        return self::SUCCESS;
    }
}
