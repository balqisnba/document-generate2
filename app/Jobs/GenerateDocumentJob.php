<?php

namespace App\Jobs;

use App\Models\Documents;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $documentId;

    public function __construct(int $documentId)
    {
        $this->documentId = $documentId;
    }

    public function handle(): void
    {
        $document = Documents::find($this->documentId);

        if (!$document) {
            return;
        }

        // processing
        $document->update([
            'status' => 'PROCESSING',
        ]);

        // simulate heavy work
        sleep(5);

        // completed
        $document->update([
            'status' => 'DOWNLOAD',
        ]);

        // DownloadDocumentJob::dispatch($this->documentId);
    }
}