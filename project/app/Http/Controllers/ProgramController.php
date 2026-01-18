<?php

namespace App\Http\Controllers;

use App\Models\ChildEpisodeExercise;
use App\Models\ChildProgram;
use App\Models\ChildProgramEpisode;
use App\Models\EpisodeExercise;
use App\Models\Program;
use App\Models\ProgramEpisode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        return view('programs', compact('programs'));
    }
    public function program($p_id, $e_id = null)
    {
        $data['program'] = Program::with('Episodes', 'Episodes.Exercises')->findOrFail($p_id);

        $ageRange = explode('-', $data['program']->age);
        if (count($ageRange) == 2) {
            if (Auth::user()->ChildAge >= $ageRange[0] and Auth::user()->ChildAge <= $ageRange[1]) {
                $age = true;
            } else $age = false;
        } else $age = true;
        if (!$age) {
            abort(404);
        }

        DB::beginTransaction();
        if ($e_id) {
            $child_last_qs = Auth::user()->ChildEpisodeExercises->pluck('exercise_id')->toArray();
            $data['episode'] = $data['program']->Episodes()->where('id', $e_id)->first();
            $data['question'] = $data['episode']->Exercises()->inRandomOrder()->whereNotIn('id', $child_last_qs)->first();

            ChildProgramEpisode::firstOrCreate([
                'child_id' => Auth::id(),
                'episode_id' => $e_id,
            ], [
                'child_id' => Auth::id(),
                'episode_id' => $e_id,
            ]);

            $nextEp = $data['program']->Episodes()->orderByDesc('number')->where('number', '>', $data['episode']->number)->first();
            $prevEp = $data['program']->Episodes()->orderByDesc('number')->where('number', '<', $data['episode']->number)->first();
            $nextEp ? $data['nextEp'] = $nextEp->id : null;
            $prevEp ? $data['prevEp'] = $prevEp->id : null;
        }
        // dd($nextEp, $prevEp);
        DB::commit();
        return view('program', $data);
    }
    public function addProgramToFav($id)
    {
        $programs = Program::findOrFail($id);
        ChildProgram::firstOrCreate([
            'child_id' => Auth::id(),
            'program_id' => $id,
        ], [
            'child_id' => Auth::id(),
            'program_id' => $id,
        ]);
        return response()->json('success', 200);
    }
    public function answerProgramEpisodeQs($id, $state)
    {
        $qs = EpisodeExercise::findOrFail($id);
        ChildEpisodeExercise::updateOrCreate([
            'child_id' => Auth::id(),
            'exercise_id' => $id,
        ], [
            'child_id' => Auth::id(),
            'exercise_id' => $id,
            'state' => $state,
        ]);
        return response()->json('success', 200);
    }
}
