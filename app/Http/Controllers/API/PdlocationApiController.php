<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdlocationStoreRequest;
use App\Models\Pdlocation;
use BalajiDharma\LaravelCategory\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PdlocationApiController extends BaseController
{
    /**
     * Display a listing of the Pdlocation resources.
     *
     * This method retrieves a list of Pdlocations with their associated categories and category types.
     * It allows filtering by map name and orders the results by category type name and category name.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return \Illuminate\Http\JsonResponse A JSON response containing the list of Pdlocations.
     */
    public function index(Request $request)
    {
        // Get the 'mapname' query parameter from the request
        $mapname = $request->query('mapname');

        // Build the query to fetch Pdlocations with their associated categories and category types
        $query = Pdlocation::join('categories', 'categories.id', '=', 'pdlocations.category_id')
            ->join('category_types', 'category_types.id', '=', 'categories.category_type_id')
            ->orderBy('category_types.machine_name')
            ->orderBy('categories.slug');

        // Apply map filter if 'mapname' is provided
        if ($mapname) {
            $query
                ->where('map', '=', $mapname)
                ->Where('categories.enabled', '=' , '1')
                ->get();
        }

        // Execute the query and retrieve the results
        $locations = $query->get([
            "pdlocations.id as pd_id",
            "pdlocations.map as pd_map",
            "pdlocations.lon",
            "pdlocations.lat",
            "pdlocations.user_id",
            "pdlocations.description",
            "pdlocations.pdserver_id",
            "categories.id as cat_id",
            "categories.name as cat_name",
            "categories.slug as cat_slug",
            "categories.category_type_id as cattype_id",
            "category_types.machine_name as cattype_slug",
            "category_types.mapspecific as cattype_mapspec"
        ]);

        // Return the locations as a JSON response
        return response()->json($locations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(PdlocationStoreRequest $request)
    {
        $this->authorize('adminCreate', Pdlocation::class);

        $pdlocation = Pdlocation::create($request->validated());
        return response()->json($pdlocation, 201);
    }

    /**
     * Update an existing Pdlocation resource.
     *
     * This method updates a Pdlocation resource with the provided data.
     * It authorizes the user, sets the user_id to the current authenticated user,
     * validates the input data, and updates the Pdlocation record in the database.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object containing the update data.
     * @param int $id The ID of the Pdlocation to be updated.
     * @return \Illuminate\Http\JsonResponse A JSON response containing the updated Pdlocation.
     * @throws \Illuminate\Auth\Access\AuthorizationException If the user is not authorized to update Pdlocations.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the Pdlocation with the given ID is not found.
     */
    public function update(Request $request, $id)
    {
        $this->authorize('adminUpdateAny', Pdlocation::class);

        // on update set userID of the updating user
        //$request->merge([
        //    'user_id' => auth()->user()->id,
        //]);

        $validatedData = $request->validate([
            'map' => 'required',
            'lon' => 'required',
            'lat' => 'required',
            'user_id' => 'nullable',
            'description' => 'nullable'
        ]);

        $pdlocation = Pdlocation::findOrFail($id);
        $pdlocation->update($validatedData);

        return response()->json($pdlocation);
    }


    /**
     * delete a PdLocation
     * access only if user role has permission 'pdlocation delete' or the user owns the entry
     *
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $id)
    {
        $pdlocation=Pdlocation::findOrFail($request->id);

        if(auth()->user()->can('pdlocation delete') || auth()->user()->id === $pdlocation->user_id) {
            $pdlocation->delete();
        } else {
            return response()->json([
                'error' => 'Forbidden',
                'message' => 'You do not have permission to delete this resource.',
                'code' => 'FORBIDDEN_ACCESS'
            ], 403);
        }

        return response()->json(['message' => 'PDLocation deleted successfully'], 200);
    }

    /**
     * fetch list of categories and their category types to create ta dropdown for selection
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function categories(Request $request)
    {
        // fetch list of categories and their category types to create ta dropdown for selection
            $categories = DB::table('categories')
            ->join('category_types', 'category_types.id', '=', 'categories.category_type_id')
            ->select(["categories.id as cat_id", "categories.name as cat_name", "categories.name_de as cat_name_de", "categories.name_fr as cat_name_fr", "categories.slug as cat_slug", "categories.category_type_id as cattype_id", "category_types.name as cattype_name", "category_types.name_de as cattype_name_de", "category_types.name_fr as cattype_name_fr", "category_types.machine_name as cattype_slug", "category_types.mapspecific as cattype_mapspec"])
            ->where('categories.enabled', 1)
            ->orderBy('category_types.machine_name')
            ->orderBy('categories.name')
            ->get();

        return response()->json($categories);
    }
}
