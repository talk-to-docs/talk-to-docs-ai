@props(['documents', 'document'])


<aside class="sidebar">
    

    <form class="upload" action="{{ route('documents.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <label>
            Upload document
            <input type="file" name="document" accept=".pdf,.txt" required>
        </label>
        @error('document')
            <div class="error">{{ $message }}</div>
        @enderror
        <button type="submit">Upload</button>
    </form>

    <div class="sidebar-label">Documents</div>

    <div class="doc-list">
        @forelse ($documents as $item)
            <div class="doc-item {{ $document?->id === $item->id ? 'active' : '' }}">
                <a href="{{ route('documents.show', $item) }}">
                    <strong>{{ $item->filename }}</strong>
                    <span>{{ $item->chunks_count }} chunks</span>
                </a>
                <form action="{{ route('documents.destroy', $item) }}" method="post" onsubmit="return confirm('Remove this document?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link-danger">Remove</button>
                </form>
            </div>
        @empty
            <p class="muted">No documents yet.</p>
        @endforelse
    </div>
</aside>
