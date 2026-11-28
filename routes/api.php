<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::apiResource('posts', PostController::class);

Route::post('/auth/token', [AuthController::class, 'token']);
Route::get('/test', function (Request $request) {
    return response()->json([
        'has_bearer_token'   => (bool) $request->bearerToken(),
        'http_authorization' => $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? $request->header('Authorization'),
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/revoke', [AuthController::class, 'revoke']);

    Route::get('/word/{sword}', function($sword='') 
    {
        // $word = $request->input('search_word');
        $word = $sword;
        Log::info($word);
        // return mb_strpos($word, "ज़");
        $words = App\Models\Word::findWord($word);
        $data = [];
        $data['word']=$words;
        if (count($words) > 0)
        {
            $synsets = App\Models\Synset::getSynsets($words[0]->synsets);
            $data['synsets'] = $synsets;
        }
        else
        {
            // return "in else";
            // return mb_substr($word,0,1);
            // return mb_strpos($word,'ज़');
            if (mb_strpos($word,'ज़') >= 0)
            {
                $word = str_replace("ज़", "ज़", $word);
                // return $word;
                $words = App\Models\Word::findWord($word);
                if (count($words) > 0)
                {
                    $synsets = Synset::getSynsets($words[0]->synsets);
                    $data['synsets'] = $synsets;
                }
            }
        }
        return response()->json($data);        
    });
});