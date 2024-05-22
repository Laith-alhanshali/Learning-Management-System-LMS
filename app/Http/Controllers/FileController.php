<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index(Subject $subject)
    {
        $this->authorize('viewAny', File::class);
        $files = $subject->files;
        return view('subjects.files', compact('subject', 'files'));
    }

    public function store(Request $request, Subject $subject)
    {
        $this->authorize('create', [File::class, $subject]);
        $request->validate([
            'file' => 'required|file|max:10240', // Example: max 10MB
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('files');

        $subject->files()->create([
            'name' => $fileName,
            'path' => $filePath,
        ]);
        session()->flash('success', 'File Uploaded successfully.');
        return redirect()->route('subjects.files.index', $subject)->with('success', 'File uploaded successfully.');
    }

    public function download(File $file)
    {
        $this->authorize('view', $file);
        return response()->download(storage_path('app/' . $file->path));
    }

    public function show($id)
    {
        $file = File::findOrFail($id);
        return response()->make($file->content, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $file->name . '"',
        ]);
    }

    public function destroy(Subject $subject, File $file)
    {
        $this->authorize('delete', $file);
        // Delete the file from storage
        Storage::delete($file->path);

        // Delete the file record from the database
        $file->delete();

        return redirect()->route('subjects.files.index', compact('file', 'subject'))->with('success', 'File deleted successfully.');
    }
}
