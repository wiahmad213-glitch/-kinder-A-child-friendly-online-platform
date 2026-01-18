<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EpisodeExercise;
use App\Models\Program;
use App\Models\ProgramEpisode;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProgramsController extends Controller
{
    public function index(Request $request, $id = null)
    {
        $programs = Program::all();
        $statuses = Status::all();
        $program = null;
        $episode = null;
        if ($id) {
            $program = Program::with('Episodes')->where('id', $id)->first();
        }
        if ($request->get('ep')) {
            $episode = ProgramEpisode::with('Exercises')->findOrFail($request->get('ep'));
        }
        return view('admin.programs', compact('programs', 'statuses', 'program', 'episode'));
    }
    public function addProgram(Request $request)
    {
        $file = $request->file('image');
        $image = \Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('programs', $image, 'public');

        Program::create([
            'state_id' => $request->state_id,
            'title' => $request->title,
            'desc' => $request->desc,
            'details' => $request->details,
            'age' => $request->age,
            'image' => $image,
        ]);
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteProgram($id)
    {
        $p = Program::find($id);
        $p->delete();
        $imgPath = public_path('/images/programs/' . $p->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteProgramEp($id)
    {
        $p = ProgramEpisode::find($id);
        $imgPath = public_path('/images/programs_videos/' . $p->episode);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        $p->delete();
        return redirect()->back()->with('msg', 'success');
    }
    public function addprogramEp(Request $request, $id)
    {
        $p = Program::find($id);
        $episode = $request->url;
        if ($request->episode) {
            $file = $request->file('episode');
            $episode = \Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('programs_videos', $episode, 'public');
        }
        $p->Episodes()->create([
            'number' => $request->number,
            'desc' => $request->desc,
            'type' => $request->type,
            'episode' => $episode,
        ]);
        return redirect()->back()->with('msg', 'success');
    }

    public function addProgramEx(Request $request, $id)
    {
        $ex = ProgramEpisode::find($id);

        $cover = $request->cover;
        $coverName = $ex->program_id . '.' . $cover->getClientOriginalName();
        $cover->storeAs("programsEx", $coverName, 'public');

        if ($request->type == 'text') {
            $choices = $request->choices;
            $correct_answer = $request->choice;
        } else if ($request->images) {
            $choices = [];
            foreach ($request->images as $key => $value) {
                $file = $value;
                $img = $ex->program_id . '.' . $file->getClientOriginalName();
                $file->storeAs("programsEx", $img, 'public');
                $choices[] = $img;
            }
            $choices = implode('&', $choices);
            $file = $request->image;
            $correct_answer = $ex->program_id . '.' . $file->getClientOriginalName();
        } else return 0;

        $ex->Exercises()->create([
            'question' => $request->question,
            'choice_types' => $request->type,
            'image' => $coverName,
            'choices' => $choices,
            'correct_answer' => $correct_answer,
        ]);
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteProgramEpEx($id)
    {
        $p = EpisodeExercise::find($id);

        $imgPath = public_path('/images/programsEx/' . $p->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }

        if ($p->choice_types == 'images') {
            $imgs = explode('&', $p->choices);
            foreach ($imgs as $key => $value) {
                $imgPath = public_path('/images/programsEx/' . $value);
                if (File::exists($imgPath)) {
                    File::delete($imgPath);
                }
            }
        }
        $p->delete();
        return redirect()->back()->with('msg', 'success');
    }
}
