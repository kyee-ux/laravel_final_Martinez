<?php
namespace App\Http\Controllers;

use App\Models\Compliment;
use App\Models\User;
use Illuminate\Http\Request;

class ComplimentController extends Controller {
    public function index(){
        $compliments = Compliment::with('sender','receiver')->get();
        return view('compliments.index', compact('compliments'));
    }

    public function create(){
        $users = User::all();
        return view('compliments.create', compact('users'));
    }

    public function store(Request $request){
        $request->validate([
            'sender_id'=>'required',
            'receiver_id'=>'required',
            'message'=>'required',
            'mood_tag'=>'required'
        ]);
        Compliment::create($request->all());
        return redirect()->route('compliments.index');
    }

    public function destroy(Compliment $compliment){
        $compliment->delete();
        return redirect()->route('compliments.index');
    }
}
