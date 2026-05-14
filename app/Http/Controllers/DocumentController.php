<?php

namespace App\Http\Controllers;
use App\Jobs\BeginProcessJob;
use Illuminate\Http\Request;
use App\Models\Documents;
use App\Jobs\GenerateDocumentJob;
use App\Models\Student;



class DocumentController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role?->name;

        if ($role === 'SUPER ADMIN') {
            $documents = Documents::with('student')->get();
        }
        elseif ($role === 'UG ADMIN') {
            $documents = Documents::whereHas('student', function ($q) {
                $q->where('student_type_id', 1); // UG
            })->get();
        }
        elseif ($role === 'UG SEPARA ADMIN') {
            $documents = Documents::whereHas('student', function ($q) {
                $q->where('student_type_id', 2); // UG SEPARA
            })->get();
        }
        elseif ($role === 'PG ADMIN') {
            $documents = Documents::whereHas('student', function ($q) {
                $q->where('student_type_id', 3); // PG
            })->get();
        }
        else {
            $documents = collect();
        }

        return view('documents.index', compact('documents'));
    }

    public function show($id)
    {
        $documents = Documents::findOrFail($id);

        return view('documents.show', [
            'documents' => $documents
        ]);
    }
    
    // public function generate()
    // {
    //     // ✅ create document immediately
    //     $document = Documents::create([
    //         'name' => 'Test Document',
    //         'status' => 'PENDING',
    //         'student_type_id' => 1
    //     ]);

    //     // ✅ dispatch job
    //     GenerateDocumentJob::dispatch($document->id);

    //     // ✅ return immediately
    //     return redirect('/documents');
    // }


}
