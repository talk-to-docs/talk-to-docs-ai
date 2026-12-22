# talk-to-docs

**talk-to-docs** is a Laravel application for chatting with uploaded documents. Upload a PDF or text file, prepare it for search, then ask questions in a three-pane dashboard. Answers are generated from the document itself.

The app uses retrieval-augmented generation (RAG):

1. Split a document into chunks
2. Store vector embeddings for those chunks
3. Retrieve the closest matches for a question
4. Ask a language model to write a clear answer from those matches

## Features

- Upload and remove PDF or TXT documents
- Chunk a selected document on demand
- Create embeddings after chunking
- Chat with one document at a time
- Inspect stored chunks in the dashboard

## Requirements

- PHP 8.2 or higher
- Composer
- PostgreSQL with the [pgvector](https://github.com/pgvector/pgvector) extension
- An API key for the configured AI provider

## Installation

Clone the repository and install PHP dependencies:

```bash
git clone <repository-url> talk-to-docs
cd talk-to-docs
composer install
cp .env.example .env
php artisan key:generate
```

Create a PostgreSQL database, then update `.env`:

```env
APP_NAME="talk-to-docs"
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=talk_to_docs
DB_USERNAME=postgres
DB_PASSWORD=secret
```

Add your AI credentials. The default provider is OpenAI:

```env
OPENAI_API_KEY=your-openai-key
DOCUMENT_EMBEDDING_PROVIDER=openai
DOCUMENT_EMBEDDING_MODEL=text-embedding-3-small
DOCUMENT_EMBEDDING_DIMENSIONS=1536
DOCUMENT_CHAT_PROVIDER=openai
```

To use Gemini instead:

```env
GEMINI_API_KEY=your-gemini-key
DOCUMENT_EMBEDDING_PROVIDER=gemini
DOCUMENT_EMBEDDING_MODEL=gemini-embedding-001
DOCUMENT_EMBEDDING_DIMENSIONS=1536
DOCUMENT_CHAT_PROVIDER=gemini
```

Run the migrations and start the app:

```bash
php artisan migrate
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000).

## Usage

1. Upload a `.pdf` or `.txt` file from the sidebar.
2. Select the document.
3. Click **Start chunking**.
4. Click **Start embedding**.
5. Ask a question in the chat pane.

Chat stays locked until the selected document has been chunked and embedded.

## Configuration

| Variable | Purpose |
| --- | --- |
| `DOCUMENT_EMBEDDING_PROVIDER` | Provider used to embed chunks and questions |
| `DOCUMENT_EMBEDDING_MODEL` | Embedding model name |
| `DOCUMENT_EMBEDDING_DIMENSIONS` | Vector size; must match the database column |
| `DOCUMENT_RETRIEVAL_TOP_K` | Number of chunks retrieved for each question |
| `DOCUMENT_CHAT_PROVIDER` | Provider used to write the final answer |
| `DOCUMENT_CHAT_MODEL` | Optional chat model override |

Uploads are limited to 10 MB.

## Stack

- Laravel 12
- Laravel AI SDK
- PostgreSQL + pgvector
- Smalot PDF Parser
