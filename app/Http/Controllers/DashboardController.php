<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\ChunkEmbeddingService;
use App\Services\DocumentChunkingService;
use App\Services\DocumentQueryService;
use App\Services\DocumentStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $documents = $this->documents();
        $document = $documents->first();

        if ($document) {
            return redirect()->route('documents.show', $document);
        }

        return view('dashboard', $this->viewData($documents));
    }

    public function show(Document $document): View
    {
        return view('dashboard', $this->viewData($this->documents(), $document));
    }

    public function store(Request $request, DocumentStorageService $storage): RedirectResponse
    {
        $validated = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,txt', 'max:10240'],
        ]);

        $document = $storage->store($validated['document']);

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document uploaded.');
    }

    public function destroy(Document $document, DocumentStorageService $storage): RedirectResponse
    {
        session()->forget($this->chatKey($document));
        $storage->delete($document);

        return redirect()
            ->route('home')
            ->with('status', 'Document removed.');
    }

    public function chunk(Document $document, DocumentChunkingService $chunking): RedirectResponse
    {
        try {
            $document = $chunking->chunkDocument($document);
        } catch (Throwable $exception) {
            return redirect()
                ->route('documents.show', $document)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', $document->chunks->count().' chunks stored.');
    }

    public function embed(Document $document, ChunkEmbeddingService $embeddings): RedirectResponse
    {
        try {
            $document = $embeddings->embedDocument($document);
        } catch (Throwable $exception) {
            return redirect()
                ->route('documents.show', $document)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', $document->chunks->count().' chunks embedded.');
    }

    public function ask(Request $request, Document $document, DocumentQueryService $queries): RedirectResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:1000'],
        ]);

        $history = session($this->chatKey($document), []);
        $history[] = ['role' => 'user', 'text' => $validated['query']];

        try {
            $result = $queries->ask($document, $validated['query']);
            $history[] = ['role' => 'assistant', 'text' => $result['answer']];
        } catch (Throwable $exception) {
            session([$this->chatKey($document) => $history]);

            return redirect()
                ->route('documents.show', $document)
                ->with('error', $exception->getMessage());
        }

        session([$this->chatKey($document) => $history]);

        return redirect()->route('documents.show', $document);
    }

    /**
     * @return Collection<int, Document>
     */
    private function documents()
    {
        if (! Schema::hasTable('documents')) {
            return collect();
        }

        return Document::query()
            ->withCount('chunks')
            ->latest()
            ->get();
    }

    /**
     * @param  Collection<int, Document>  $documents
     * @return array<string, mixed>
     */
    private function viewData($documents, ?Document $document = null): array
    {
        $document?->load('chunks');

        return [
            'documents' => $documents,
            'document' => $document,
            'chunks' => $document?->chunks ?? collect(),
            'messages' => $document ? session($this->chatKey($document), []) : [],
            'readyToChat' => $document?->isEmbedded() ?? false,
        ];
    }

    private function chatKey(Document $document): string
    {
        return 'chat.'.$document->id;
    }
}
