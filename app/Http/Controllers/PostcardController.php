<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostcardRequest;
use App\Models\Postcard;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostcardController extends Controller
{
    public function store(PostcardRequest $request, Postcard $postcard)
    {
        //If updating existing postcard
        $type = ($postcard->id) ? "updated" : "created";
        $randomStr = ($postcard->id) ? $postcard->shared_link : Str::random(50);

        //To handle file uploading
        $path = '/postcards/images';
        if (!file_exists(storage_path('app/' . $path))) {
            Storage::makeDirectory($path);
        }
        $file = $request->file('file');

        //Create / Update postcard details
        $postcard->recipient_name = $request->recipient_name;
        $postcard->street_1 = $request->street_1;
        $postcard->street_2 = $request->street_2;
        $postcard->city = $request->city;
        $postcard->state = $request->state;
        $postcard->zip_code = $request->zip_code;
        $postcard->message = $request->message;
        $postcard->cover_text = $request->cover_text;
        if ($file) {
            $postcard->file = is_string($request->file) ? $postcard->file : $file->storeAs('/postcards/images', $randomStr . '.' . $file->extension(), 'public');
        }
        if (!$postcard->id) {
            $postcard->shared_link = $randomStr;
        }
        $postcard->save();

        //Return response
        return response()->json(["postcard" => $postcard, "message" => "Postcard has been $type successfully!"]);
    }

    public function show(Postcard $postcard)
    {
        return response()->json(["postcard" => $postcard]);
    }
}
