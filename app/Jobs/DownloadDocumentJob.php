<?php

namespace App\Jobs;

use App\Models\Documents;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DownloadDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $documentId;

    public function __construct(int $documentId)
    {
        $this->documentId = $documentId;
    }

    public function handle(): void
    {
        $document = Documents::find($this->documentId);

        if (!$document) return;

        // Simulate waiting + downloading
        sleep(5);

        $document->update([
            'status' => 'DOWNLOAD',
        ]);
        
    }

}
