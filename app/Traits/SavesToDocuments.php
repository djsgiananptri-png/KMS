<?php
namespace App\Traits;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;

trait SavesToDocuments
{
    public function saveToDocuments(
        string $title,
        string $category,
        ?int $userId = null,
        $file = null,
        ?string $referenceType = null,
        ?int $referenceId = null
    ) {
        $filePath = null;

        if ($file) {
            $filePath = $file->store('documents');
        }

        return Document::create([
            'title' => $title,
            'category' => $category,
            'file_path' => $filePath,
            'user_id' => $userId ?? auth()->id(),
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }
}