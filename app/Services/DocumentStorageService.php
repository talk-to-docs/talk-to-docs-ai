<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentStorageService
{
    public function store(UploadedFile $file): Document
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs(
            'documents',
            Str::uuid().'.'.$extension,
        );

        return Document::query()->create([
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
        ]);
    }

    public function delete(Document $document): void
    {
        $document->chunks()->delete();

        if ($document->path && Storage::exists($document->path)) {
            Storage::delete($document->path);
        }

        $document->delete();
    }
}
