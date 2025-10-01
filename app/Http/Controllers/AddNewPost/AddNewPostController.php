<?php

namespace App\Http\Controllers\AddNewPost;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddNewPost\AddNewPostRequest;
use App\Models\AddNewPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddNewPostController extends Controller
{
    public function AddNewPost(AddNewPostRequest $request):JsonResponse
    {
        $AllDataAddNewPost = $request->validated();

        $isExisting = AddNewPost::where('register_number', $AllDataAddNewPost['register_number'])->exists();

      if($isExisting)
      {
          return response()->json(['message' => 'This Vehicle is already registered with this register_number'], 409);
      }
      else
      {
          AddNewPost::create([
              'vehicle_category' => $AllDataAddNewPost['vehicle_category'],
              'vehicle_type' => $AllDataAddNewPost['vehicle_type'],
              'vehicle_brand' => $AllDataAddNewPost['vehicle_brand'],
              'vehicle_model' => $AllDataAddNewPost['vehicle_model'],
              'manufacture_year' => $AllDataAddNewPost['manufacture_year'],
              'register_year' => $AllDataAddNewPost['register_year'],
              'register_number' => $AllDataAddNewPost['register_number'],
              'mileage' => $AllDataAddNewPost['mileage'],
              'previous_owners_count' => $AllDataAddNewPost['previous_owners_count'],
              'document_type' => $AllDataAddNewPost['document_type'],
          ]);
        return response()->json(['message' => 'Advertisement is successfully created'], 201);
      }
   }
}
