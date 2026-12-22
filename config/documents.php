<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Document Embeddings
    |--------------------------------------------------------------------------
    |
    | These settings are used whenever stored chunks are converted into
    | vectors. The dimensions must match the chunks.embedding column.
    |
    */

    'embeddings' => [
        'provider' => env('DOCUMENT_EMBEDDING_PROVIDER', 'openai'),
        'model' => env('DOCUMENT_EMBEDDING_MODEL', 'text-embedding-3-small'),
        'dimensions' => (int) env('DOCUMENT_EMBEDDING_DIMENSIONS', 1536),
        'batch_size' => (int) env('DOCUMENT_EMBEDDING_BATCH_SIZE', 100),
        'timeout' => (int) env('DOCUMENT_EMBEDDING_TIMEOUT', 60),
    ],

    'retrieval' => [
        'top_k' => (int) env('DOCUMENT_RETRIEVAL_TOP_K', 5),
    ],

    'chat' => [
        'provider' => env('DOCUMENT_CHAT_PROVIDER', env('DOCUMENT_EMBEDDING_PROVIDER', 'openai')),
        'model' => env('DOCUMENT_CHAT_MODEL'),
    ],

];
