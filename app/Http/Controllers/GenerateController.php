<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documents;
use App\Jobs\GenerateDocumentJob;

class GenerateController extends Controller
{
    public function index()
    {
        $documentTypes = [
            'Transcript',
            'Certificate',
            'Pro Cert',
        ];

        $document = null;

        if (session()->has('document_id')) {
            $document = Documents::find(session('document_id'));
        }

        return view('generate.index', compact('documentTypes', 'document'));
    }

    public function generate(Request $request)
    {
        
        $request->validate([
            'document_type' => 'required',
        ]);

        $studentId = 7;

        $document = Documents::create([
            'student_id' => $studentId,
            'name'       => $request->document_type,
            'status'     => 'PENDING',
        ]);

            // 'name' => $request->document_type,
            // 'status' => 'PENDING',
            // 'student_id' => $student->id
            // 'student_type_id' => 1
        // ]);

        GenerateDocumentJob::dispatch($document->id);

        return redirect('/generate')->with([
            'success' => 'Generation started',
            'document_id' => $document->id
        ]);
    }
}