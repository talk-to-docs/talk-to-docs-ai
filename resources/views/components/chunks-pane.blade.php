@props(['document', 'chunks'])

<section class="chunks-pane">
    <header class="pane-header">
        <h2>Chunks</h2>
        <p>
            @if (! $document)
                No document selected
            @elseif ($chunks->isEmpty())
                Not chunked yet
            @else
                {{ $chunks->count() }} chunks
            @endif
        </p>
    </header>

    @if ($document && ($chunks->isEmpty() || ! $document->isEmbedded()))
        <div class="chunk-actions">
            @if ($chunks->isEmpty())
                <form action="{{ route('documents.chunk', $document) }}" method="post">
                    @csrf
                    <button type="submit">Start chunking</button>
                </form>
            @else
                <form action="{{ route('documents.embed', $document) }}" method="post">
                    @csrf
                    <button type="submit">Start embedding</button>
                </form>
            @endif
        </div>
    @endif

    <div class="chunk-list">
        @if (! $document)
            <div class="empty">Select a document to inspect its chunks.</div>
        @elseif ($chunks->isEmpty())
            <div class="empty">Chunks will appear here after you start chunking.</div>
        @else
            @foreach ($chunks as $chunk)
                <article class="chunk">
                    <strong>Chunk {{ $chunk->position + 1 }}</strong>
                    <span>{{ filled($chunk->embedding) ? 'Embedded' : 'Waiting for embedding' }}</span>
                    <p>{{ $chunk->content }}</p>
                </article>
            @endforeach
        @endif
    </div>
</section>
