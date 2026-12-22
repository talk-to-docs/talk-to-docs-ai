@props(['document', 'messages', 'readyToChat'])

<section class="chat-pane">
    <header class="pane-header">
        <h2>Chat</h2>
        <p>{{ $document?->filename ?? 'Select a document to start' }}</p>
    </header>

    <div class="messages">
        @if (! $document)
            <div class="empty">Upload or select a document from the sidebar.</div>
        @elseif (! $readyToChat)
            <div class="empty">Chunk and embed this document before chatting.</div>
        @elseif ($messages === [])
            <div class="empty">Ask a question about {{ $document->filename }}.</div>
        @else
            @foreach ($messages as $message)
                <div class="bubble {{ $message['role'] }}">
                    {{ $message['text'] }}
                </div>
            @endforeach
        @endif
    </div>

    <form class="composer" action="{{ $document ? route('documents.ask', $document) : '#' }}" method="post">
        @csrf
        <input
            type="text"
            name="query"
            placeholder="{{ $readyToChat ? 'Ask about this document...' : 'Chat unlocks after embeddings' }}"
            value="{{ old('query') }}"
            @disabled(! $readyToChat)
            required
        >
        <button type="submit" @disabled(! $readyToChat)>Send</button>
    </form>
</section>
