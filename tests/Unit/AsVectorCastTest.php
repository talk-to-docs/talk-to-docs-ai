<?php

namespace Tests\Unit;

use App\Casts\AsVector;
use App\Models\Chunk;
use PHPUnit\Framework\TestCase;

class AsVectorCastTest extends TestCase
{
    public function test_it_stores_and_reads_embedding_vectors(): void
    {
        $cast = new AsVector;
        $chunk = new Chunk;

        $stored = $cast->set($chunk, 'embedding', [0.25, -0.5, 1], []);

        $this->assertSame('[0.25,-0.5,1]', $stored);
        $this->assertSame([0.25, -0.5, 1.0], $cast->get($chunk, 'embedding', $stored, []));
        $this->assertNull($cast->get($chunk, 'embedding', null, []));
    }
}
