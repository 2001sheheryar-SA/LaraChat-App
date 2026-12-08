<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLibraryItemRequest;
use App\Http\Requests\UpdateLibraryItemRequest;
use App\Http\Resources\LibraryItemResource;
use App\Models\LibraryItem;
use App\Services\LibraryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class LibraryController extends Controller
{
    public function __construct(private readonly LibraryService $library)
    {
    }

    public function index(Request $request): JsonResponse
    {   
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        $libraryitems = $request->user()
            ->libraryItems()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return Response::success('Library Items retrieved.', [
            'items' => LibraryItemResource::collection($libraryitems->items()) ,  
            'pagination'=> [
            'current_page' => $libraryitems->currentPage(),
            'last_page' => $libraryitems->lastPage(),
            'per_page' => $libraryitems->perPage(),
            'total' => $libraryitems->total(),
        ],
        ]);
    }

    public function store(StoreLibraryItemRequest $request): JsonResponse
    {
        $item = $this->library->create($request->user(), $request->validated());

        if ($request->hasFile('attachment')) { 
          $this->library->storefile($item, $request->file('attachment'));
        }

        return Response::success( 'Saved to library.',[new LibraryItemResource($item)], 201);
    }

    public function update(UpdateLibraryItemRequest $request, int $id): JsonResponse
    {
        $item = $this->library->update($request->user(), $id, $request->validated());

        return Response::success( 'Library item updated.',[new LibraryItemResource($item)], 200);


    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->library->delete($request->user(), $id);

        return Response::success('Library item deleted.');
    }

    public function show(Request $request, LibraryItem $id)
    {
        $item = $id;
   
        abort_unless(Storage::disk('public')->exists($item->attachment), 404);

        return Storage::disk('public')->download($item->attachment);

       
      
    }
}