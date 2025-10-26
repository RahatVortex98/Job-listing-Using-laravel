<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;



class JobController extends Controller
{
    use AuthorizesRequests;

    public function index(){

        $jobs = Job::with('employer')->paginate(5);
        return view('jobs',['jobs'=>$jobs]);

    }
    public function show(Job $job){
        return view('job-detail',['job'=>$job]);
        
    }
    public function create(){
        return view('create-job');

    }
    public function store(){
        //validate
        request()->validate([
            'title'=>['required','min:3'],
            'salary'=>['required'],
        ]);
        //request
        Job::create(
            [
                'title'=>request('title'),
                'salary'=>request('salary'),
            ]
            );
        return redirect('/jobs');

    }
    public function edit(Job $job){

        $this->authorize('edit',$job);

        if(Auth::guest()){
            return redirect('/login');
        }

        return view('edit-job',['job'=>$job]);

    }
    public function update(Job $job){
        //validate
        request()->validate([
            'title'=>['required','min:3'],
            'salary'=>['required'],
        ]);
        //request
        $job->update([
            'title'=>request('title'),
            'salary'=>request('salary'),
        ]);
        return redirect('/jobs');

    }
    public function destroy(Job $job){
         $job->delete();
         return redirect('/jobs');
    }
}
