<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/',[HomeController::class, 'home']);

Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Found requested url',
        'data' => []
    ], 200);
});

// Route::get('/', function () {
//     $usersdata = [
//         [
//             'id' => 1,
//             'name' => 'Maynul',
//             'mobile' => '01737432222'
//         ],
//         [
//             'id' => 2,
//             'name' => 'Kamal',
//             'mobile' => '01637432222'
//         ],
//         [
//             'id' => 3,
//             'name' => 'Rashed',
//             'mobile' => '01732432222'
//         ],
//     ];
//     return response()->json([
//         'status'    => 'success',
//         'message'   => 'Found requested url',
//         'data'      => $usersdata
//     ], 200);
// });

Route::get('/user/{id}', function ($id) {
    // echo $id; exit();
    $usersdata = [
        [
            'id' => 1,
            'name' => 'Maynul',
            'mobile' => '01737432222'
        ],
        [
            'id' => 2,
            'name' => 'Kamal',
            'mobile' => '01637432222'
        ],
        [
            'id' => 3,
            'name' => 'Rashed',
            'mobile' => '01732432222'
        ],
    ];
    $selected_user = '';
    foreach($usersdata as $user){
        if($user['id'] == $id){
            $selected_user = $user;
        }
    }

    return response()->json([
        'status'    => 'success',
        'message'   => 'Found requested url',
        'data'      => $selected_user
    ], 200);
});

Route::post('/registration', function(Request $request){
    $users = [
        'name' => $request->get('name'),
        'email' => $request->get('email'),
        'password' =>$request->get('password'),
        // 'mobile_no' => $request->get('mobile_no'),
    ];
    DB::table('users')->insert($users);

    return response()->json([
        'status' => 'success',
        'message' => 'User data created',
        'data' => $users
    ], Response::HTTP_CREATED);
});

Route::get('/get_csrf_token', function(Request $request){
    return response()->json([
        'status' => 'success',
        'message' => 'csrf token',
        'data' => $request->session()->token()
    ], Response::HTTP_OK);
});

Route::post('/product', function(Request $request){
    // dd($request->all());
    // if($request->isJson()){
    //     echo 'This is JSON Request';
    // }else{
    //     echo 'This is Web Request';
    // }
    // exit();
    $product_info = [
        'id' => $request->get('id'),
        'title' => $request->get('title'),
        'category' => $request->get('category'),
        'price' => $request->get('price'),
    ];
    return response()->json([
        'status'    => 'success',
        'message'   => 'product data created',
        'data'      => $product_info
    ], Response::HTTP_CREATED);
});

Route::post('/single_file', function(Request $request){
    if($request->hasFile('file')){
        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        return response()->json([
            'status'    => 'success',
            'message'   => 'product data created',
            'data'      => $path
        ], Response::HTTP_CREATED);
    }
});

Route:: get('/remember_me_cookie', function(Request $request){
    $name = $request->cookie('user_name');
    if($name){
        return response()->json([
            'status'    => 'success',
            'message'   => 'I read your cookie name '.$name
        ]);

    }else{
        return response()->json([
            'status'    => 'success',
            'message'   => 'I think you are first time here'
        ]);
    }
});

Route:: get('/set_cookie/{name}', function($name){
        return response()->json([
            'status'    => 'success',
            'message'   => 'This is '.$name.' & i want to set cookie'
        ])->cookie('user_name', $name, 60);
});

Route:: get('/login/{name}', function($name){
    return redirect('/dashboard/'.$name);
});

Route:: get('/dashboard/{name}', function($name){
    return response()->json([
        'status'    => 'success',
        'message'   => 'This is redirected for '.$name
    ]);
});


// Set header information
Route:: get('/student_info', function(){
    return response()->json([
        'status'    => 'success',
        'message'   => 'Student information',
        'data'      => [
            'name' => 'Maynul',
            'course' => 'Web Development',
            'progress' => '80%'
        ]
    ])->header('X-student-grate', 'A+')
    ->header('X-teacher-comments','Grate');
});

Route:: get('/download_certificate', function(){
    return response()->json([
        'status'    => 'success',
        'message'   => 'Student information'
    ])->header('Content Disposition', 'Attachment, filename="certificate.pdf"');
});
