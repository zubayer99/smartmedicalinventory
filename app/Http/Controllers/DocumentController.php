<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    // Upload Document
    public function store(Request $request, $itemId)
    {
        $request->validate([
            'document' => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png', // 10MB Limit
            'description' => 'nullable|string|max:255',
        ]);

        $item = InventoryItem::findOrFail($itemId);

        try {
            $file = $request->file('document');
            $fileName = $file->getClientOriginalName();
            $fileType = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();

            // Store file
            $path = $file->store('documents/' . $itemId, 'public');

            // Create record
            Document::create([
                'inventory_item_id' => $item->id,
                'user_id' => Auth::id(),
                'file_name' => $fileName,
                'file_path' => $path,
                'file_type' => $fileType,
                'file_size' => $fileSize,
                'description' => $request->description,
            ]);

            return back()->with('success', 'Document uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to upload document: ' . $e->getMessage());
        }
    }

    // Delete Document
    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        // Check permission (optional: only uploader or admin)
        if (!Auth::user()->hasRole(['superadmin', 'admin'])) {
            return back()->with('error', 'Unauthorized action.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Delete record
            $document->delete();

            return back()->with('success', 'Document deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete document: ' . $e->getMessage());
        }
    }

    // Download Document
    public function download($id)
    {
        $document = Document::findOrFail($id);

        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $document->file_name);
        }

        return back()->with('error', 'File not found on server.');
    }
}
