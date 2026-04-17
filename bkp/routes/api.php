<?php

use App\Http\Controllers\Auth\RegisterController;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * Store a newly created authentication token in storage.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\Response
 */
Route::post('/register', [RegisterController::class, 'register']);

// Route::post('/register', function (Request $request) {
//     $request->validate([
//         'name' => 'required',
//         'username' => 'required',
//         'email' => 'required|email',
//         'password' => 'required',
//     ]);

//     $user = User::where('email', $request->email)
//         ->orWhere('username', $request->username)
//         ->first();

//     if ($user->email === $request->email) {
//         return response()->json([
//             'message' => __('Esse e-mail já está em uso.')
//         ], 409);
//     }
//     if ($user->username === $request->username) {
//         return response()->json([
//             'message' => __('Esse nome de usuário já está em uso.')
//         ], 409);
//     }

//     return response()->json([], 201);
// });

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'email|nullable',
        'phone' => 'string|nullable',
        'password' => 'required',
    ]);

    if($request->email){
        $user = User::where('email', $request->email)->first();
    } else {
        $user = User::where('phone', $request->phone)->first();
    }

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => __('As credenciais fornecidas estão incorretas.')
        ], 401);
    } 
    
    Log::info($request);

    if($request->expo_id) {
        User::where('id', $user->id)->update(['expo_id' => $request->expo_id]);
    }

    return response()->json([], 200);
});
