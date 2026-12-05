<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdgalleryStoreRequest;
use App\Http\Requests\Admin\PdgalleryVoteStoreRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\Pdgallerycategory;
use App\Models\Pdgalleryvoting;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

use Illuminate\Support\Facades\Log;

class PdgalleryController extends BaseController
{

    private const IMAGES_PER_PAGE = 50;

    /**
     * Display a listing of the gallery images,
     * optionally filtered by location ID.
     * Paginated using offset-based pagination.
     * @param Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, $id = null)
    {
        $query = Pdgalleryimage::query();

        if ($id) {
            $location = Pdlocation::find($id);
            if (!$location) {
                return $this->sendError('Failure', 'Location ID not found');
            }
            $query->where('pdgalleryimages.pdlocation_id', $id);
        }


        // Order by newsest or highestrated
        $order_searchmode = $request->query('searchmode');

        // apply filters to the query
        // if $filter_searchmode == "newest" sort by created_at desc (default)
        if ($order_searchmode === 'newest') {
            $query->orderBy('pdgalleryimages.created_at', 'desc');
        } else if ($order_searchmode === 'highestrated') {
            Log::debug('Gallery: applying highestrated sorting');
            $query->orderByRaw('(plusvotes - minusvotes) DESC, pdgalleryimages.created_at DESC');
        }

        // filter by PdGalleryCategories if provided
        $filter_gallerycat = $request->query('filterpiccategory');

        if (is_numeric($filter_gallerycat)) {
            $query->whereHas('categories', function ($q) use ($filter_gallerycat) {
                $q->where('pdgallerycategories.id', (int) $filter_gallerycat);
            });
        }


        // offset-based pagination
        $offset = (int) $request->query('offset', 0);
        $limit = (self::IMAGES_PER_PAGE);
        $skip = $offset * $limit;

        // resolve UserID from Sanctum token or Bearer token for vote info
        $user_id = null;
        $token = PersonalAccessToken::findToken($request->cookie('pdtok'));
        if (!$token) {
            $token = PersonalAccessToken::findToken($request->bearerToken());
        }

        if ($token) {
            $user_id = $token->tokenable_id;
        }


        // total count before pagination
        $cnt = (clone $query)->count();

        $images = $this->galleryQuery(clone $query, $user_id)
            ->skip($skip)
            ->take($limit)
            ->get();

        return response()->json([
            'cnt' => $cnt,
            'pos' => $skip,
            'data' => $images,
        ], 200);

    }

    /**
     * Get all image categories.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function PdimageCategories(Request $request)
    {
        $query = Pdgallerycategory::query();

        $imagecategories = $query
            ->select('id', 'slug', 'name_en', 'name_de', 'name_fr', 'name_es', 'name_pl')
            ->orderBy('pdgallerycategories.order', 'asc')
            ->get();

        return response()->json($imagecategories, 200);

    }

    /**
     * Handle single file upload and return metadata.
     * Images are automatically resized if they exceed 2048px in width or height.
     */
    public function store(PdgalleryStoreRequest $request)
    {
        if (!auth()->user()->can('create_pdgalleryimage')) {
            return $this->sendError('Failure', 'you are not allowed to create images');
        }

        $file = $request->file('file');
        $userId = $request->input('user_id');
        $pdlocationId = $request->input('pdlocation_id');

        // Generate subdirectory name in MMYY format (e.g., 1225 for December 2025)
        $subdir = now()->format('my'); // my = month (01-12) + year (last 2 digits)

        // Generate filename: <user_id><uuid>.webp (always save as webp)
        $filename = $userId . '_' . Str::uuid()->toString() . '.webp';

        // Resize image if necessary (max 2048px width/height, maintain aspect ratio)
        $image = Image::decodePath($file->path());
        $image->scaleDown(width: 2048, height: 2048);

        // Create directory if it doesn't exist
        $directory = 'gallery/' . $subdir;
        Storage::disk('public')->makeDirectory($directory);

        // Store the resized image as WebP
        $fullPath = storage_path('app/public/' . $directory . '/' . $filename);
        $image->encodeUsingFormat(Format::WEBP, quality: 80)->save($fullPath);

        if (!file_exists($fullPath)) {
            return response()->json([
                'message' => 'File upload failed',
            ], 500);
        }

        $path = $directory . '/' . $filename;

        // after we successfully store the file, we can create the database record
        $galleryImage = Pdgalleryimage::create([
            'user_id' => $userId,
            'pdserver_id' => $request->input('pdserver_id'),
            'pdlocation_id' => $pdlocationId,
            'filename' => $filename,
            'path' => $path,
            'description' => $request->input('description')
        ]);

        // Attach categories if provided as an array
        if ($request->has('pdgallerycategory_id')) {
            $categoryIds = $request->input('pdgallerycategory_id', []);
            // Deduplicate and cast to integers
            $categoryIds = array_values(array_unique(array_map('intval', $categoryIds)));
            // Filter out zeros or invalids
            $categoryIds = array_filter($categoryIds, fn($v) => $v > 0);
            if (!empty($categoryIds)) {
                $galleryImage->categories()->syncWithoutDetaching($categoryIds);
            }
        }

        // Ensure the user has no more than 4 images for this location; remove older ones if necessary
        $images = Pdgalleryimage::where('user_id', $userId)
            ->where('pdlocation_id', $pdlocationId)
            ->orderBy('created_at', 'desc')  // Newest first
            ->get();

        if ($images->count() > 4) {
            $toDelete = $images->skip(4);  // Older images beyond the 4 newest
            foreach ($toDelete as $oldImage) {
                // Delete the file from storage
                Storage::disk('public')->delete($oldImage->path);
                // Delete the database record
                $oldImage->delete();
            }
        }

        return response()->json([
            'message' => 'File uploaded successfully',
        ], 201);
    }

    /**
     * Vote on a gallery image.
     *
     * @param PdgalleryVoteStoreRequest $request
     * @param mixed $id
     * @param mixed $vote
     * @return \Illuminate\Http\JsonResponse
     */
    public function vote(PdgalleryVoteStoreRequest $request, $id, $vote)
    {
        $vote = (int) $vote;

        if ($vote < -1 || $vote > 1) {
            return $this->sendError('Failure', 'invalid vote value');
        }

        if (!auth()->user()->can('create_pdgalleryimage')) {
            return $this->sendError('Failure', 'you are not allowed to vote on images');
        }

        // get the authenticated user ID from Sanctum token or Bearer token
        $user_id = null;
        $token = PersonalAccessToken::findToken($request->cookie('pdtok'));
        if (!$token) {
            $token = PersonalAccessToken::findToken($request->bearerToken());
        }

        if ($token) {
            $user_id = $token->tokenable_id;
        }

        if (!$user_id) {
            return $this->sendError('Failure', 'no userID for voting');
        }

        $image = Pdgalleryimage::find($id);
        if (!$image) {
            return $this->sendError('Failure', 'Gallery image not found');
        }

        // write vote to database, ensure the combination of user_id and pdgalleryimage_id is unique
        $existingVote = Pdgalleryvoting::where('user_id', $user_id)
            ->where('pdgalleryimage_id', $id)
            ->first();

        $statusCode = 200;
        if ($existingVote) {
            $existingVote->vote = $vote;
            $existingVote->save();
            $message = 'Vote updated successfully';
        } else {
            Pdgalleryvoting::create([
                'user_id' => $user_id,
                'pdgalleryimage_id' => $id,
                'vote' => $vote
            ]);
            $message = 'Vote recorded successfully';
            $statusCode = 201;
        }

        $imageData = $this->galleryQuery(null, $user_id)->find($id);

        return response()->json([
            'message' => $message,
            'data' => $imageData,
        ], $statusCode);

    }

    /**
     * Base gallery query with shared selects, pgimgcnt, plusvotes, minusvotes and relations.
     */
    private function galleryQuery($builder = null, $user_id = null)
    {
        $builder = $builder ? clone $builder : Pdgalleryimage::query();

        return $builder
            ->select('pdgalleryimages.*')
            ->selectSub(function ($query) {
                // Modified to use a subquery instead of a join
                $query->selectRaw('count(*)')
                    ->from('pdgalleryimages as p2')
                    ->whereColumn('p2.pdlocation_id', 'pdgalleryimages.pdlocation_id');
            }, 'pgimgcnt')
            ->withCount(['votings as plusvotes' => function ($query) {
                $query->where('vote', 1);
            }])
            ->withCount(['votings as minusvotes' => function ($query) {
                $query->where('vote', -1);
            }])
            ->addSelect(['uservote' => function ($query) use ($user_id) {
                // Modified to use a correlated subquery
                $query->select('vote')
                    ->from('pdgalleryvotings')
                    ->whereColumn('pdgalleryimage_id', 'pdgalleryimages.id')
                    ->where('user_id', $user_id)
                    ->limit(1);
            }])
            ->with([
                'user:id,name',
                'pdserver:id,region,name',
                'pdlocation:id,categorie_id,map_id',
                'pdlocation.categorie:id,categorytype_id,name,slug',
                'pdlocation.categorie.categorytype:id,name,machine_name',
                'pdlocation.map:id,name',
                'categories:id,slug'
            ]);
    }
}
