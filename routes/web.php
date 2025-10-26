<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Models\Job;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;
// $jobs = [
//     1 => ['title' => 'CEO', 'salary' => '$58,000', 'description' => 'Responsible for overall company direction and vision.'],
//     2 => ['title' => 'Programmer', 'salary' => '$8,000', 'description' => 'Develops and maintains software systems.'],
//     3 => ['title' => 'Teacher', 'salary' => '$28,000', 'description' => 'Teaches and guides students to learn effectively.'],
// ];

// Route::get('/', function () {
//     return view('home');
// });
// Route::get('/jobs',[JobController::class,'index']);
// // Route::get('/jobs', function () {
// //     return view('jobs',[
// //         'jobs'=>[
// //             [
// //                 'title'=>'CEO',
// //                 'salary'=>'$58,000',
// //             ],
// //             [
// //                 'title'=>'Programmer',
// //                 'salary'=>'$8,000',
// //             ],
// //             [
// //                 'title'=>'Teacher',
// //                 'salary'=>'$28,000',
// //             ],
// //         ]
// //     ]);
// // });
// Route::get('jobs/create', function () {
//     return view('create-job');
// });


// Route::get('/jobs/{id}', function ($id) {
//     $job = Job::findOrFail($id); 
//     return view('job-detail', ['job' => $job]);
// });

// Route::post('/jobs',function (){

//     //validation

//     request()->validate([
//         'title'=>['required','min:3'],
//         'salary'=>['required']
//     ]);

//     Job::create(
//         [
//             'title'=> request('title'),
//              'salary'=>request('salary'),
//              'employer_id'=>1
//              ]
//         );
//         return redirect('/jobs')->with('success', 'Job created successfully!');;
// });

// //edit
// Route::get('/jobs/{id}/edit',function($id)
// {   $job=Job::find($id);  
//     return view('edit-job',['job'=>$job]);
// });

// //Update
// Route::patch('/jobs/{id}',function($id){
//     //validate
//     request()->validate([
//         'title'=>['required','min:3'],
//         'salary'=>['required'],
        
//     ]);
//     //Autorized(on hold.....)
//     //Update
//     $job=Job::findOrFail($id);

//     $job->update([
//         'title'=>request('title'),
//         'salary'=>request('salary'),
//     ]);

//     //redirect
//     return redirect('/jobs')->with('success','Has beeen Updated');
    
// });
// Route::delete('/jobs/{id}',function($id){
//     //Autorize on hold

//     //Delete the job
//     $job=Job::findOrFail($id);
//     $job->delete();
//     return redirect('/jobs');
// });

// Route::get('/', function () {
//      return view('home');
// });


Route::view('/','home');

// Route::get('/jobs',[JobController::class,'index']);

// Route::get('/jobs/create',[JobController::class,'create']);

// Route::get('/jobs/{job}',[JobController::class,'show']);

// Route::post('/jobs',[JobController::class,'store']);
// Route::get('/jobs/{job}/edit',[JobController::class,'edit']);
// Route::patch('/jobs/{job}',[JobController::class,'update']);
// Route::delete('/jobs/{job}',[JobController::class,'destroy']);

Route::resource('jobs',JobController::class)->middleware('auth');





// Route::get('/contact', function () {
//     return view('contact');
// });
Route::view('/contact','contact');

Route::get('/register',[RegisterUserController::class,'create']);
Route::post('/register',[RegisterUserController::class,'store']);

Route::get('/login',[SessionController::class,'create'])->name('login');
Route::post('/login',[SessionController::class,'store']);
Route::post('/logout',[SessionController::class,'destroy']);



//mail 
Route::get('test',function(){
    Mail::to('laracast@gmail.com')->send(new JobPosted());
    return 'done';
});