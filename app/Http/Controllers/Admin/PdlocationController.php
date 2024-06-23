<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use App\Models\Pdlocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\Admin\PdlocationStoreRequest;
use App\Http\Requests\Admin\PdlocationUpdateRequest;
use BalajiDharma\LaravelCategory\Models\Category;
use BalajiDharma\LaravelCategory\Models\CategoryType;

class PdlocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('adminViewAny', Pdlocation::class);
        //$pdlocations = Pdlocation::latest()->paginate(10);
        $pdlocations = Pdlocation::query()
            ->get();
          
        return view('admin.pdlocation.index', compact('pdlocations'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('adminCreate', Pdlocation::class);

        // fetch list of categories and their category types to create ta dropdown for selection
        $categories = Category::join('category_types', 'category_types.id', '=', 'categories.category_type_id')
            ->orderBy('category_types.name')
            ->orderBy('categories.name')
            ->get(["categories.name", "categories.id","categories.category_type_id"]);

        return view('admin.pdlocation.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PdlocationStoreRequest $request): RedirectResponse
    {
        $this->authorize('adminCreate', Pdlocation::class);
        Pdlocation::create($request->validated());
           
        return redirect()->route('admin.pdlocation.index')
                         ->with('success', 'Pdlocation created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pdlocation $pdlocation)
    {
        $this->authorize('adminView', $pdlocation);
        return view('admin.pdlocation.show',compact('pdlocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pdlocation $pdlocation)
    {
        $this->authorize('adminUpdate', $pdlocation);

        // fetch list of categories and their category types to create ta dropdown for selection
        $categories = Category::join('category_types', 'category_types.id', '=', 'categories.category_type_id')
            ->orderBy('category_types.name')
            ->orderBy('categories.name')
            ->get(["categories.name", "categories.id","categories.category_type_id"]);

        return view('admin.pdlocation.edit',compact('pdlocation','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PdlocationUpdateRequest $request, Pdlocation $pdlocation): RedirectResponse
    {
        $this->authorize('adminUpdate', $pdlocation);
        $pdlocation->update($request->validated());
           
        return redirect()->route('admin.pdlocation.index')
                         ->with('success', 'Pdlocation updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pdlocation $pdlocation)
    {
        $this->authorize('adminDelete', $pdlocation);
        $pdlocation->delete();
           
        return redirect()->route('admin.pdlocation.index')
                        ->with('success','PdLocation deleted successfully');
    }
}
