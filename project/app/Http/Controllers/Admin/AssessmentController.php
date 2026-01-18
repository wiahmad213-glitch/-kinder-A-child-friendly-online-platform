<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function index()
    {
        $questions = Question::all();
        return view('admin.child_assessment', compact('questions'));
    }
    public function addType(Request $request)
    {
        QuestionType::create([
            'type' => $request->type,
            'state_id' => $request->state_id,
            'age' => $request->age,
            'qs_to' => $request->qs_to,
        ]);
        return redirect()->back()->with('msg', 'success');
    }
    public function addQs(Request $request)
    {
        DB::beginTransaction();
        $question = Question::create($request->except('keywords'));
        for ($i = 0; $i < count($request->keywords); $i++) {
            $question->Keywords()->create([
                'question_id' => $question->id,
                'key_id' => $request->keywords[$i],
                'wieght' => $request->wieght[$i],
            ]);
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteQs(Request $request)
    {
        Question::findOrFail($request->id)->delete();
        return redirect()->back()->with('msg', 'success');
    }
}
