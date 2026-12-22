<?php

namespace Tests\Unit;

use App\Services\DocumentChunker;
use PHPUnit\Framework\TestCase;

class DocumentChunkerTest extends TestCase
{
    public function test_it_splits_text_into_paragraph_chunks(): void
    {
        $chunker = new DocumentChunker;

        $chunks = $chunker->chunkText(<<<'TEXT'
        First answer stays together even when it wraps
        onto the next line.

        Second answer is its own chunk.
        TEXT);

        $this->assertSame([
            'First answer stays together even when it wraps onto the next line.',
            'Second answer is its own chunk.',
        ], $chunks);
    }

    public function test_it_splits_long_paragraphs_on_sentence_boundaries(): void
    {
        $chunker = new DocumentChunker(maxChars: 50);

        $chunks = $chunker->chunkText('One short sentence. Another short sentence. Third short sentence.');

        $this->assertSame([
            'One short sentence. Another short sentence.',
            'Third short sentence.',
        ], $chunks);
    }

    public function test_it_chunks_the_project_pdf_without_page_break_fragments(): void
    {
        $chunks = (new DocumentChunker)->chunkFile(dirname(__DIR__, 2).'/public/docs/BUYING_GROUP_FAQS.pdf');

        $this->assertNotEmpty($chunks);
        $this->assertEmpty(array_filter(
            $chunks,
            fn (string $chunk) => str_starts_with($chunk, 'all have free returns)'),
        ));
        $this->assertNotEmpty(array_filter(
            $chunks,
            fn (string $chunk) => str_contains($chunk, '(almost all have free returns)'),
        ));
    }
}
