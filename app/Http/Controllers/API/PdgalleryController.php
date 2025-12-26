<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdgalleryStoreRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Laravel\Facades\Image;

class PdgalleryController extends BaseController
{
    /**
     * Handle single file upload and return metadata.
     * Images are automatically resized if they exceed 2048px in width or height.
     */
    public function store(PdgalleryStoreRequest $request)
    {
        $file = $request->file('file');
        $userId = $request->input('user_id');

        // Generate subdirectory name in MMYY format (e.g., 1225 for December 2025)
        $subdir = now()->format('my'); // my = month (01-12) + year (last 2 digits)

        // Generate filename: <user_id><uuid>.webp (always save as webp)
        $filename = $userId . '_' . Str::uuid()->toString() . '.webp';

        // Resize image if necessary (max 2048px width/height, maintain aspect ratio)
        $image = Image::read($file->path());
        $image->scaleDown(width: 2048, height: 2048);

        // Create directory if it doesn't exist
        $directory = 'gallery/' . $subdir;
        Storage::disk('public')->makeDirectory($directory, 0755, true);

        // Store the resized image as WebP
        $fullPath = storage_path('app/public/' . $directory . '/' . $filename);
        $image->toWebp(quality: 80)->save($fullPath);

        if (!file_exists($fullPath)) {
            return response()->json([
                'message' => 'File upload failed',
            ], 500);
        }

        $path = $directory . '/' . $filename;

        return response()->json([
            'message' => 'File uploaded successfully',
            'file' => [
                'original_name' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'url' => Storage::disk('public')->url($path),
                'mime_type' => $file->getClientMimeType(),
                'size' => filesize($fullPath),
            ],
            'metadata' => [
                'user_id' => $request->input('user_id'),
                'pdserver_id' => $request->input('pdserver_id'),
                'pdlocation_id' => $request->input('pdlocation_id'),
                'description' => $request->input('description'),
            ],
        ], 201);
    }
}
