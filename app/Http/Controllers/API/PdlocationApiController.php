<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdlocationStoreRequest;
use App\Models\Pdlocation;
use BalajiDharma\LaravelCategory\Models\Category;
use Illuminate\Http\Request;

class PdlocationApiController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $mapname = $request->query('mapname');
        $query = Pdlocation::query();

        if ($mapname) {
            $query->where('map', '=', $mapname);

            return response()->json($query->get());
        }

        return response()->json([
            'error' => 'Parameter missing'],
            404
        );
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

    public function update(Request $request, $id)
    {
        $this->authorize('adminUpdateAny', Pdlocation::class);

        // on update set userID of the updating user
        $request->merge([
            'user_id' => auth()->user()->id,
        ]);

        $validatedData = $request->validate([
            'map' => 'required',
            'lon' => 'required',
            'lat' => 'required',
            'user_id' => 'nullable',
            'category_id' => 'nullable',
        ]);

        $pdlocation = Pdlocation::findOrFail($id);
        $pdlocation->update($validatedData);

        return response()->json($pdlocation);
    }

    public function categories(Request $request)
    {
        // fetch list of categories and their category types to create ta dropdown for selection
        $categories = Category::join('category_types', 'category_types.id', '=', 'categories.category_type_id')
            ->orderBy('category_types.name')
            ->orderBy('categories.name')
            ->get(["categories.id as catid", "categories.name as catname", "categories.category_type_id as ctid", "category_types.name as ctname"]);

        return response()->json($categories);
    }
}
