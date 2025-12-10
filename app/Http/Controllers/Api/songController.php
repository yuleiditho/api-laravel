<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Song;
use Illuminate\Support\Facades\Validator;

class songController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $songs = Song::all();
        if ($songs->isEmpty()) {
            return response()->json([
                "status" => "error",
                "message" => "No se encontraron canciones"
            ], 200);
        }
        return response()->json($songs, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'artist' => 'required',
            'album' => 'required',
            'video_url' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 400);
        }
        $song = Song::create([
            'title' => $request->title,
            'artist' => $request->artist,
            'album' => $request->album,
            'video_url' => $request->video_url,
        ]);

        if (!$song) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear registro de canción'
            ], 500);
        }

        return response()->json($song, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $song = Song::find($id);
        if (!$song) {
            return response()->json([
                'status' => 'error',
                'message' => 'Canción no encontrado'
            ], 404);
        }
        return response()->json($song, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $song = Song::find($id);
        if (!$song) {
            return response()->json([
                'status' => 'error',
                'message' => 'Canción no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'artist' => 'required',
            'album' => 'required',
            'video_url' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors()
            ], 400);
        }
        $song->title = $request->title;
        $song->artist = $request->artist;
        $song->album = $request->album;
        $song->video_url = $request->video_url;

        $song->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Canción actualizado con éxito',
            'data' => $song
        ], 200);
    }

    public function updatePart(Request $request, $id)
    {
        $song = Song::find($id);
        if (!$song) {
            return response()->json([
                'status' => 'error',
                'message' => 'Canción no encontrado'
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'title' => '',
            'artist' => '',
            'album' => '',
            'video_url' => ''
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors()
            ], 400);
        }

        if ($request->has('title')) {
            $song->title = $request->title;
        }
        if ($request->has('artist')) {
            $song->artist = $request->artist;
        }
        if ($request->has('album')) {
            $song->album = $request->album;
        }
        if ($request->has('video_url')) {
            $song->video_url = $request->video_url;
        }

        $song->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Canción actualizado parcialmente con éxito',
            'data' => $song
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $song = Song::find($id);
        if (!$song) {
            return response()->json([
                'status' => 'error',
                'message' => 'Canción no encontrado'
            ], 404);
        }

        $song->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Canción eliminado'
        ], 200);
    }
}
