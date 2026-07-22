<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemImage;
use App\Services\ItemImageService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemImageController extends Controller
{
    use ApiResponseTrait;

    /**
     * Add one or many images to an item
     */
    public function store(Request $request, Item $item)
    {

        $this->authorize('update',$item);
        $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB max
        ]);
        $baseUrl = config('app.url') . '/storage/';





            $uploadedImagesWithUrl = DB::transaction(function () use ($item, $request, $baseUrl) {
                $uploadedImages = ItemImageService::storeMany($item, $request->file('images'));

                return collect($uploadedImages)->map(function ($image) use ($baseUrl) {
                    return [
                        'id'   => $image->id,
                        'path' => $baseUrl . $image->path,
                    ];
                });
            });

                return $this->successResponse($uploadedImagesWithUrl, 'Images uploaded successfully', 201);

    }

    /**
     * Delete an item image (DB + file)
     */
    public function destroy(ItemImage $image)
    {
        DB::transaction(function () use ($image) {
                ItemImageService::delete($image);
        });
        return $this->successResponse(null, 'Image deleted successfully');
    }
}
