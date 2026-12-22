<?php

namespace Tests\Feature;

use App\Services\EmbeddingGenerator;
use Illuminate\Support\Facades\Cache;
use Laravel\Ai\Embeddings;
use Tests\TestCase;

class EmbeddingGeneratorTest extends TestCase
{
    public function test_it_returns_one_embedding_vector_per_chunk(): void
    {
        Cache::flush();
        Embeddings::fake();

        $vectors = app(EmbeddingGenerator::class)->generate([
            'First chunk of document text.',
            'Second chunk of document text.',
        ]);

        $this->assertCount(2, $vectors);
        $this->assertCount((int) config('documents.embeddings.dimensions'), $vectors[0]);
        $this->assertCount((int) config('documents.embeddings.dimensions'), $vectors[1]);

        Embeddings::assertGenerated(fn ($prompt) => $prompt->contains('First chunk of document text.'));
    }
}
