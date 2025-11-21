<?php
namespace App\Http\Controllers;

use App\Models\MoodScore;
use App\Models\User;
use Illuminate\Http\Request;

class MoodScoreController extends Controller {
    public function index(){
        $moods = MoodScore::with('user')->get();
        return view('moods.index', compact('moods'));
    }

    public function create(){
        $users = User::all();
        return view('moods.create', compact('users'));
    }

    public function store(Request $request){
        $request->validate([
            'user_id'=>'required',
            'date'=>'required|date',
            'mood_level'=>'required|integer|min:1|max:10',
            'notes'=>'nullable'
        ]);
        MoodScore::create($request->all());
        return redirect()->route('moods.index');
    }

    public function destroy(MoodScore $mood){
        $mood->delete();
        return redirect()->route('moods.index');
    }
}
