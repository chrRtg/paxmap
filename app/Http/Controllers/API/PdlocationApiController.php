<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Requests\Admin\PdlocationStoreRequest;
use App\Models\Categorie;
use App\Models\Pdlocation;
use App\Models\Pddiscoveredlocation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PdlocationApiController extends BaseController
{
    private const DUP_DISTANCE = 4; // distance to look for duplicates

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
        // get the get parameters from the request
        $map_id = $request->query('mapid');
        $loc_id = $request->query('l');
        $scope = $request->query('scope');
        $clan_id = $request->query('clan_id');

        // Return the locations as a JSON response
        return response()->json(
            $this->getLocations($map_id, $loc_id, $request->user('sanctum'), $clan_id, $scope)
        );
    }

 /**
     * Get a list of Pdlocations with their associated categories and category types.
     *
     * This method builds a query to fetch Pdlocations, applying filters based on the provided parameters.
     * It supports filtering by map ID, location ID, user ID, and clan ID, and orders the results accordingly.
     *
     * @param mixed $map_id The ID of the map to filter by.
     * @param mixed $loc_id The ID of the location to filter by.
     * @param User|null $viewer The logged in user, if any.
     * @param mixed $clan_id The ID of the clan to filter by (for clan scope).
     * @param string|null $scope The scope of the request ('me' for personal, 'clan' for clan).
     * @return \Illuminate\Database\Eloquent\Collection A collection of Pdlocations with their associated data.
     */
    private function getLocations($map_id = null, $loc_id = null, ?User $viewer = null, $clan_id = null, $scope = null)
    {
        $user_id = $viewer?->id;

        // Build the query to fetch Pdlocations with their associated categories and category types
        $query = Pdlocation::join('categories', 'categories.id', '=', 'pdlocations.categorie_id')
            ->join('categorytypes', 'categorytypes.id', '=', 'categories.categorytype_id')
            ->join('maps', 'maps.id', '=', 'pdlocations.map_id')
            ->leftJoin('pdgalleryimages', 'pdgalleryimages.pdlocation_id', '=', 'pdlocations.id')
            ->orderBy('categorytypes.machine_name')
            ->orderBy('categories.slug')
            ->Where('categories.enabled', '=', '1');

        $query->select([
            "pdlocations.id as pd_id",
            "pdlocations.map_id",
            "maps.machinename as mapname",
            "pdlocations.lon",
            "pdlocations.lat",
            "pdlocations.user_id",
            "pdlocations.description",
            "pdlocations.pdserver_id",
            "pdlocations.created_at",
            "categories.id as cat_id",
            "categories.name as cat_name",
            "categories.type as loc_type",
            "categories.slug as cat_slug",
            "categories.categorytype_id as cattype_id",
            "categorytypes.machine_name as cattype_slug",
            "categorytypes.mapspecific as cattype_mapspec",
            \DB::raw($user_id ? "IF(pdlocations.user_id = $user_id, 1, 0) as iamowner" : "0 as iamowner"), // is this location created by the current user?
            \DB::raw('COUNT(pdgalleryimages.id) as gimg_cnt'),
            \DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(pdgalleryimages.path ORDER BY pdgalleryimages.created_at DESC SEPARATOR ','), ',', 1) as gimg"),
        ])
        ->groupBy(
            'pdlocations.id',
            'pdlocations.map_id',
            'pdlocations.lon',
            'pdlocations.lat',
            'pdlocations.user_id',
            'pdlocations.description',
            'pdlocations.pdserver_id',
            'pdlocations.created_at',
            'maps.machinename',
            'categories.id',
            'categories.name',
            'categories.type',
            'categories.slug',
            'categories.categorytype_id',
            'categorytypes.machine_name',
            'categorytypes.mapspecific'
        );

        // Apply map filter if 'mapid' is provided
        if ($map_id) {
            $query
                ->where('map_id', '=', $map_id);
        }

        // get a single location
        if ($loc_id) {
            $query
                ->where('pdlocations.id', '=', $loc_id);
        }

        //get only locations created or discovered by the user
        if ($scope == 'me' && $user_id) {
            $query
                ->join('pddiscoveredlocations', 'pddiscoveredlocations.location_id', '=', 'pdlocations.id')
                ->where(function ($query) use ($user_id) {
                    $query->where('pddiscoveredlocations.user_id', '=', $user_id)
                        ->orWhere('pdlocations.user_id', '=', $user_id)
                        ->orWhere('categories.public', '=', '1');
                });
        }

        // get only locations created or discovered by someone in the clan
        if ($scope == 'clan' && $clan_id) {
            $query
                ->join('pddiscoveredlocations', 'pddiscoveredlocations.location_id', '=', 'pdlocations.id')
                ->where(function ($query) use ($clan_id) {
                    $query->where('pddiscoveredlocations.clan_id', '=', $clan_id)
                        ->orWhere('categories.public', '=', '1');
                });
        }

        // Execute the query and retrieve the results
        $locations = $query->get();

        if (!$this->maySeeCreators($viewer)) {
            $locations->makeHidden('user_id');
        }

        return $locations;
    }


    /**
     * Create a new Pdlocation resource.
     *
     * This method creates a new Pdlocation resource with the provided data.
     * It authorizes the user, sets the user_id to the current authenticated user,
     * validates the input data, and stores the new Pdlocation in the database.
     *
     * If the location already exists, it retrieves the existing one instead of creating a new entry.
     *
     * @param \App\Http\Requests\Admin\PdlocationStoreRequest $request The request object containing the data for the new Pdlocation.
     * @return \Illuminate\Http\JsonResponse A JSON response containing the created Pdlocation.
     */
    public function create(PdlocationStoreRequest $request)
    {
        if (!auth()->user()->can('create_pdlocation')) {
            return $this->sendError('Failure', 'you are not allowed to create locations');
        }

        if ($this->isTextCategory($request->validated('categorie_id')) && !$this->mayManageTextLocations()) {
            return $this->sendError('Failure', 'you are not allowed to create text locations');
        }

        $method = '';

        // check for duplicate location
        $location_original = $this->checkDuplicate($request);
        if (!$location_original->isEmpty()) {
            // we have a duplicate location
            $location_id = $location_original->first()->id;
            $method = 'discovered';
        } else {
            // store the location if never seen by anyone
            $pdlocation = Pdlocation::create(
                ['user_id' => auth()->id()] + $request->safe()->except('clan_id')
            );
            $location_id = $pdlocation->id;
            $method = 'created';
        }

        // store location-discovered with clan and userid
        $this->savePddiscoveredlocation($location_id, auth()->user()->id, $request->validated('clan_id'));

        // fetch the resulting location with all its relations
        $pdlocation = $this->getLocations(null, $location_id, $request->user());

        return response()->json([
            'location' => $pdlocation->first(),
            'method' => $method,
            'status' => 'success'
        ], 201);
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
        $pdlocation = Pdlocation::findOrFail($id);

        // text locations (e.g. region names) belong to the moderators, whoever created them
        $allowed = $this->isTextCategory($pdlocation->categorie_id)
            ? $this->mayManageTextLocations()
            : auth()->user()->can('update_pdlocation') || auth()->user()->id === $pdlocation->user_id;

        if (!$allowed) {
            return $this->sendError('Failure', 'you are not allowed to edit existing locations');
        }

        $validatedData = $request->validate([
            'lon' => ['required', 'numeric'],
            'lat' => ['required', 'numeric'],
            'description' => ['nullable', 'string', 'max:' . PdlocationStoreRequest::DESCRIPTION_MAX],
        ]);

        $pdlocation->update($validatedData);

        if (!$this->maySeeCreators($request->user())) {
            $pdlocation->makeHidden('user_id');
        }

        return response()->json($pdlocation);
    }


    /**
     * delete a PdLocation
     * access only if the user has permission 'delete_any_pdlocation' or owns the entry
     *
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $id)
    {
        $pdlocation = Pdlocation::findOrFail($request->id);

        if (auth()->user()->can('delete_any_pdlocation') || auth()->user()->id === $pdlocation->user_id) {
            // the model removes gallery images and "discovered" entries as well
            $pdlocation->delete();
        } else {
            return $this->sendError('Failure', 'you are not allowed to delete this locations');
        }

        return response()->json([
            'id' => $id,
            'message' => 'PDLocation deleted successfully'
        ], 200);
    }




    private function isTextCategory($categorie_id): bool
    {
        return Categorie::whereKey($categorie_id)->where('type', 'text')->exists();
    }

    private function mayManageTextLocations(): bool
    {
        return auth()->user()->can('delete_any_pdlocation');
    }

    /**
     * Only moderators get to know who created a location, everybody else just
     * learns whether it is their own ("iamowner").
     */
    private function maySeeCreators(?User $viewer): bool
    {
        return (bool) $viewer?->can('delete_any_pdlocation');
    }

    /**
     * Check for duplicate locations based on latitude, longitude, category, and map ID.
     *
     * This method checks if a location with the same latitude, longitude, category ID,
     * and map ID already exists within a specified distance (DUP_DISTANCE).
     *
     * @param \Illuminate\Http\Request $request The HTTP request object containing the location data.
     * @return \Illuminate\Database\Eloquent\Collection The collection of duplicate locations found.
     */
    private function checkDuplicate($request)
    {

        $input_lat = (float) $request->input('lat');
        $input_lon = (float) $request->input('lon');

        $query = Pdlocation::selectRaw(
            'id, SQRT((? - pdlocations.lat) * (? - pdlocations.lat) + (? - pdlocations.lon) * (? - pdlocations.lon)) AS distance',
            [$input_lat, $input_lat, $input_lon, $input_lon]
        )
            ->where('categorie_id', $request->input('categorie_id'))
            ->where('map_id', $request->input('map_id'))
            ->having('distance', '<', self::DUP_DISTANCE)
            ->orderBy('distance')
            ->limit(1); // one is enogh, cause it's the closest

        if ($request->input('map_id')) {
            $query->where('map_id', '=', $request->input('map_id'));
        }

        return $query->get();
    }

    /**
     * If a location has been discovered by the user or clan,
     * store the discovery in the Pddiscoveredlocation table.
     * @param mixed $location_id
     * @param mixed $user_id
     * @param mixed $clan_id
     * @return bool true if the discovery was saved, false if it already exists
     */
    private function savePddiscoveredlocation($location_id, $user_id, $clan_id = null)
    {
        // Check for existing record with same location_id and (user_id or clan_id)
        $exists = Pddiscoveredlocation::where('location_id', $location_id)
            ->where('user_id', $user_id)
            ->exists();

        if ($exists) {
            return false;
        }

        // Create new record
        $pdlocation = Pddiscoveredlocation::create([
            'location_id' => $location_id,
            'clan_id' => $clan_id,
            'user_id' => $user_id
        ]);

        return true;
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
            ->join('categorytypes', 'categorytypes.id', '=', 'categories.categorytype_id')
            ->select([
                "categories.id as cat_id",
                "categories.name as cat_name",
                "categories.name_de as cat_name_de",
                "categories.name_fr as cat_name_fr",
                "categories.name_es as cat_name_es",
                "categories.name_pl as cat_name_pl",
                "categories.slug as cat_slug",
                "categories.file as cat_icon",
                "categories.categorytype_id as cattype_id",
                "categories.type as loc_type",
                "categorytypes.name as cattype_name",
                "categorytypes.order as cattype_order",
                "categorytypes.name_de as cattype_name_de",
                "categorytypes.name_fr as cattype_name_fr",
                "categorytypes.name_es as cattype_name_es",
                "categorytypes.name_pl as cattype_name_pl",
                "categorytypes.machine_name as cattype_slug",
                "categorytypes.mapspecific as cattype_mapspec"])
            ->where('categories.enabled', 1)
            ->orderBy('categorytypes.machine_name')
            ->orderBy('categories.name')
            ->get();

        return response()->json($categories);
    }
}
