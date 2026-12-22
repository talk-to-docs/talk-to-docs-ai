<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Services\DocumentIngestionService;
use Illuminate\Console\Command;
use Throwable;

class IngestDocument extends Command
{
    protected $signature = 'documents:ingest {filename=BUYING_GROUP_FAQS.pdf}';

    protected $description = 'Chunk a document and store embeddings for each chunk';

    public function handle(DocumentIngestionService $ingestion): int
    {
        $document = Document::query()
            ->where('filename', $this->argument('filename'))
            ->first();

        if (! $document) {
            $this->error('Document not found.');

            return self::FAILURE;
        }

        try {
            $document = $ingestion->ingest($document);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info($document->chunks->count().' chunks ingested for '.$document->filename);

        return self::SUCCESS;
    }
}
