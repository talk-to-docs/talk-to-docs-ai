<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;
use Stringable;

class DocumentAnswerAgent implements Agent
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'TXT'
You answer questions using only the provided document excerpts.
Write a clear, polished answer in plain language.
If the excerpts do not contain enough information, say you could not find the answer in the document.
Do not invent facts or mention the excerpts unless it helps the user.
TXT;
    }
}
