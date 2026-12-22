<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    protected $fillable = ['filename', 'path'];

    public function chunks(): HasMany
    {
        return $this->hasMany(Chunk::class)->orderBy('position');
    }

    public function absolutePath(): string
    {
        if (is_file($this->path)) {
            return $this->path;
        }

        if (is_file(public_path($this->path))) {
            return public_path($this->path);
        }

        return Storage::path($this->path);
    }

    public function isChunked(): bool
    {
        return $this->chunks()->exists();
    }

    public function isEmbedded(): bool
    {
        return $this->isChunked()
            && ! $this->chunks()->whereNull('embedding')->exists();
    }
}
