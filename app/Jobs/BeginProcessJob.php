<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BeginProcessJob implements ShouldQueue
{
    
    use Dispatchable, Queueable, SerializesModels;

    public string $jobType;
    public int $documentId;

    public function __construct(string $jobType, int $documentId)
    {
        $this->jobType = $jobType;
        $this->documentId = $documentId;
    }

    public function handle(): void
    {
        if ($this->jobType === 'generate') {
            GenerateDocumentJob::dispatch($this->documentId);
        }
    }

}
