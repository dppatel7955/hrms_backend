<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $parentId = $request->input('folder_id', null);
        $search = $request->input('search', '');

        $query = Document::with(['user', 'children'])
            ->where('parent_id', $parentId)
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('is_folder', 'desc')
            ->orderBy('name', 'asc');

        if (!Auth::user()->can('manage settings') && !Auth::user()->hasRole('admin')) {
            $query->where(function($q) {
                $q->where('user_id', Auth::id())
                  ->orWhereNull('user_id');
            });
        }

        $currentFolder = $parentId ? Document::find($parentId) : null;

        return Inertia::render('Documents/Index', [
            'documents' => $query->get(),
            'currentFolder' => $currentFolder,
            'filters' => ['search' => $search, 'folder_id' => $parentId],
        ]);
    }

    public function createFolder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:documents,id',
        ]);

        Document::create([
            'name' => $validated['name'],
            'is_folder' => true,
            'parent_id' => $validated['parent_id'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Folder created successfully!');
    }

    public function uploadFile(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240', // 10MB
            'parent_id' => 'nullable|exists:documents,id',
        ]);

        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        Document::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'is_folder' => false,
            'parent_id' => $validated['parent_id'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    public function destroy(Document $document)
    {
        if ($document->is_folder && $document->children()->count() > 0) {
            return back()->with('error', 'Cannot delete non-empty folder.');
        }

        if ($document->path) {
            Storage::disk('public')->delete($document->path);
        }

        $document->delete();
        return back()->with('success', 'Document deleted successfully!');
    }
}
