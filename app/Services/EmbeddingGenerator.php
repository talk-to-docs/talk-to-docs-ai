<?php

namespace App\Services;

use Laravel\Ai\Embeddings;
use RuntimeException;

class EmbeddingGenerator
{
    /**
     * @param  list<string>  $texts
     * @return list<array<int, float>>
     */
    public function generate(array $texts): array
    {
        $texts = array_values($texts);

        if ($texts === []) {
            return [];
        }

        if (! Embeddings::isFaked()) {
            $this->ensureProviderIsConfigured();
        }

        $vectors = [];
        $batchSize = max(1, (int) config('documents.embeddings.batch_size'));

        foreach (array_chunk($texts, $batchSize) as $batch) {
            $response = Embeddings::for($batch)
                ->dimensions((int) config('documents.embeddings.dimensions'))
                ->timeout((int) config('documents.embeddings.timeout'))
                ->cache()
                ->generate(
                    config('documents.embeddings.provider'),
                    config('documents.embeddings.model'),
                );

            array_push($vectors, ...$response->embeddings);
        }

        if (count($vectors) !== count($texts)) {
            throw new RuntimeException('The embedding provider returned an unexpected number of vectors.');
        }

        return $vectors;
    }

    private function ensureProviderIsConfigured(): void
    {
        $provider = (string) config('documents.embeddings.provider');
        $key = config("ai.providers.{$provider}.key");

        if ($provider !== 'ollama' && blank($key)) {
            throw new RuntimeException("Add the API key for embedding provider [{$provider}] to your .env file.");
        }
    }
}
