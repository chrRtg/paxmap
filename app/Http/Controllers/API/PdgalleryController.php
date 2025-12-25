<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdgalleryStoreRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

use Illuminate\Support\Facades\Log;

class PdgalleryController extends BaseController
{
    /**
     * Handle multiple file uploads and return metadata.
     */
    public function store(PdgalleryStoreRequest $request)
    {

 Log::debug('###################### PDgalleryController store called');
 Log::debug($request->all());

             return response()->json([
                'message' => 'Thank you!',
            ], 200);


//         // Prefer an array field named 'files', but gracefully accept any uploaded files
//         $files = [];


//         if ($request->hasFile('files')) {
//             $files = $request->file('files');
//             if ($files instanceof UploadedFile) {
//                 $files = [$files];
//             }
//         } else {
//             // Fall back to all uploaded files in the request (flatten nested arrays)
//             foreach ($request->allFiles() as $value) {
//                 if (is_array($value)) {
//                     foreach ($value as $f) {
//                         if ($f instanceof UploadedFile) {
//                             $files[] = $f;
//                         }
//                     }
//                 } elseif ($value instanceof UploadedFile) {
//                     $files[] = $value;
//                 }
//             }
//         }

//         if (empty($files)) {
//             return response()->json([
//                 'message' => 'No files provided. Send files as an array field (files[]) or include files in the form.',
//             ], 422);
//         }

//         $saved = [];
//         foreach ($files as $file) {
//             $originalName = $file->getClientOriginalName();
//             $extension = $file->getClientOriginalExtension();
//             $basename = pathinfo($originalName, PATHINFO_FILENAME);

//             // Generate a unique, safe filename keeping original extension
//             $filename = Str::uuid()->toString() . '.' . $extension;

//             // Store on the public disk under gallery/
//             $path = $file->storeAs('gallery', $filename, 'public');

//             $saved[] = [
//                 'original_name' => $originalName,
//                 'stored_path' => $path,
//                 'url' => Storage::disk('public')->url($path),
//                 'mime_type' => $file->getClientMimeType(),
//                 'size' => $file->getSize(),
//             ];
//         }

// Log::debug('###################### PDgalleryController store image saved');
// Log::debug("#### file path: " . print_r($path, true) );
// Log::debug("#### file name: " . print_r($filename, true) );
// Log::debug(print_r($saved, true) );

//         return response()->json([
//             'count' => count($saved),
//             'files' => $saved,
//             ], 201);
     }
}
