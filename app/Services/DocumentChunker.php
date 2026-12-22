<?php

namespace App\Services;

use RuntimeException;
use Smalot\PdfParser\Parser;

class DocumentChunker
{
    public function __construct(
        private int $maxChars = 1500,
    ) {}

    /**
     * @return list<string>
     */
    public function chunkFile(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Document not found: {$path}");
        }

        return $this->chunkText($this->extractText($path));
    }

    /**
     * @return list<string>
     */
    public function chunkText(string $text): array
    {
        $chunks = [];

        foreach ($this->paragraphs($text) as $paragraph) {
            foreach ($this->splitLongParagraph($paragraph) as $part) {
                $chunks[] = $part;
            }
        }

        return $chunks;
    }

    private function extractText(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => $this->extractPdfText($path),
            'txt' => (string) file_get_contents($path),
            default => throw new RuntimeException("Unsupported document type: {$extension}"),
        };
    }

    private function extractPdfText(string $path): string
    {
        $combined = '';

        foreach ((new Parser)->parseFile($path)->getPages() as $page) {
            $text = trim($page->getText());

            if ($text === '') {
                continue;
            }

            if ($combined === '') {
                $combined = $text;

                continue;
            }

            $combined .= $this->pageJoiner($combined, $text).$text;
        }

        return $combined;
    }

    private function pageJoiner(string $previous, string $next): string
    {
        $previousEndsParagraph = (bool) preg_match('/[.!?]["\']?$/u', rtrim($previous));
        $nextStartsLowercase = (bool) preg_match('/^\p{Ll}/u', $next);

        return (! $previousEndsParagraph || $nextStartsLowercase) ? ' ' : "\n\n";
    }

    /**
     * @return list<string>
     */
    private function paragraphs(string $text): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $text);
        $normalized = preg_replace("/[ \t]+/u", ' ', $normalized) ?? $normalized;
        $blocks = preg_split("/\n\s*\n/u", $normalized) ?: [];

        $paragraphs = [];

        foreach ($blocks as $block) {
            $paragraph = trim(preg_replace("/\s+/u", ' ', $block) ?? $block);

            if ($paragraph !== '') {
                $paragraphs[] = $paragraph;
            }
        }

        return $paragraphs;
    }

    /**
     * @return list<string>
     */
    private function splitLongParagraph(string $paragraph): array
    {
        if (mb_strlen($paragraph) <= $this->maxChars) {
            return [$paragraph];
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', $paragraph) ?: [$paragraph];
        $parts = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);

            if ($sentence === '') {
                continue;
            }

            if (mb_strlen($sentence) > $this->maxChars) {
                if ($current !== '') {
                    $parts[] = $current;
                    $current = '';
                }

                foreach ($this->hardSplit($sentence) as $piece) {
                    $parts[] = $piece;
                }

                continue;
            }

            $candidate = $current === '' ? $sentence : $current.' '.$sentence;

            if ($current !== '' && mb_strlen($candidate) > $this->maxChars) {
                $parts[] = $current;
                $current = $sentence;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $parts[] = $current;
        }

        return $parts;
    }

    /**
     * @return list<string>
     */
    private function hardSplit(string $text): array
    {
        $parts = [];
        $length = mb_strlen($text);

        for ($offset = 0; $offset < $length; $offset += $this->maxChars) {
            $parts[] = mb_substr($text, $offset, $this->maxChars);
        }

        return $parts;
    }
}
