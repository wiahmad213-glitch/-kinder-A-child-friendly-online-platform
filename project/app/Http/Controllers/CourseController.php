<?php

namespace App\Http\Controllers;

use App\Models\ChildCourse;
use App\Models\ChildCourseExerciseContent;
use App\Models\ChildCourseFinishLevel;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\CourseLevelExercise;
use App\Models\ExerciseContent;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function index($id = null)
    {
        if ($id)
            $data['courses'] = Course::where('state_id', $id)->get();
        else
            $data['courses'] = Course::all();
        $data['sggCourses'] = Course::inRandomOrder()->where('state_id', Auth::user()->Child->state_id)->limit(4)->get();
        return view('courses', $data);
    }

    public function course($id)
    {
        $course = Course::findOrFail($id);
        return view('course', compact('course'));
    }

    public function start_course(Request $request, $id, $level = null)
    {
        DB::beginTransaction();
        try {
            $course = Course::with(['Levels', 'Levels.Exercises'])->findOrFail($id);
            $childCourse = ChildCourse::firstOrCreate([
                'child_id' => Auth::id(),
                'course_id' => $id,
            ], [
                'child_id' => Auth::id(),
                'course_id' => $id,
            ]);
            $exercise = null;
            if ($level) {
                if (Auth::user()->ChildCourses->where('course_id', $course->id)->first()->first()->level < $level)
                    return redirect()->back()->with('err', 'Level Not Available..');
                $level = $course->Levels->where('level', $level)->first();
                // dd($level->level);
            } else
                $level = $course->Levels()->where('level', $childCourse->level)->first();
            DB::commit();
            return view('course', compact('course', 'level', 'exercise'));
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('err', 'Error, ' . $e->getMessage());
        }
    }
    public function course_exercise($id)
    {
        $ex = CourseLevelExercise::with(['Level', 'Level.Course'])->findOrFail($id);
        $ids = $ex->Exercises->pluck('id')->toArray();
        Auth::user()->ChildCourseExerciseContent()->whereIn('ex_con_id', $ids)->delete();
        return view('course_exercise', compact('ex'));
    }

    public function getExercise($id, $last_ex_content = null, $answer = null)
    {
        DB::beginTransaction();
        $ex = CourseLevelExercise::with(['Level', 'Level.Course'])->findOrFail($id);
        $count_ex = Count($ex->Exercises);

        if (Auth::user()->ChildCourses->where('course_id', $ex->Level->course_id)->first()->level < $ex->Level->level)
            return redirect()->back()->with('err', 'Level Not Available..');

        $ex_ids = $ex->Exercises->pluck('id')->toArray();
        $child_count_ex = Auth::user()->ChildCourseExerciseContent()->whereIn('ex_con_id', $ex_ids)->count();
        $ids = Auth::user()->ChildCourseExerciseContent->pluck('ex_con_id')->toArray();
        $exercise = $ex->Exercises()->with(['Content'])->inRandomOrder()->whereNotIn('id', $ids)->first();
        if (!$exercise and $count_ex == $child_count_ex) {
            $childAnswered =  Auth::user()->ChildCourseExerciseContent;
            $lastRes = Auth::user()->ChildCourseExercise()->where('exercise_id', $ex->id)->first();
            $res = 0;
            foreach ($childAnswered as $key => $value) {
                if ($value->answer == 1) $res = $res + 1;
            }
            $result = $res / count($ex->Exercises) * 100;
            if ($result >= $ex->done_percent) $state = 1;
            else $state = 0;
            if ($lastRes) {
                $lastRes->update([
                    'answer' => $state,
                    'repetition' => $lastRes->repetition + 1,
                ]);
            } else {
                Auth::user()->ChildCourseExercise()->create([
                    'exercise_id' => $ex->id,
                    'answer' => $state,
                    'repetition' => 1,
                ]);
            }

            if ($state == 1) {
                $level = $ex->Level;
                $exercises = $level->Exercises->pluck('id')->toArray();
                $test_if_child_finished_level = Auth::user()->ChildCourseExercise()->whereIn('exercise_id', $exercises)->where('answer', 1)->count();
                if ($test_if_child_finished_level == count($level->Exercises)) {
                    ChildCourseFinishLevel::firstOrCreate([
                        'child_id' => Auth::id(),
                        'level_id' => $level->id,
                    ], [
                        'child_id' => Auth::id(),
                        'level_id' => $level->id,
                    ]);
                };
                $next_level = CourseLevel::where('course_id', $level->course_id)->where('level', '>', $level->level)->first();
                if ($next_level) {
                    Auth::user()->ChildCourses()->where('course_id', $level->course_id)->first()->update([
                        'level' => $next_level->level,
                    ]);
                }
            }
            DB::commit();
            $state = $state == 1 ? 'Passed' : 'Feiled';
            return redirect()->route('course.start', ['id' => $ex->Level->course_id])->with('err', "Result: $state, Your Result is $result / 100");
        }

        DB::commit();
        return view('course_exercise', compact('ex', 'exercise', 'count_ex', 'child_count_ex'));
        // return response()->json([
        //     'msg' => 'Success',
        //     'status' => 'success',
        //     'exercise' => $,
        //     'count_ex' => $,
        //     'child_count_ex' => $,
        // ]);
    }

    public function answerQS($id, $answer)
    {
        // if ($answer == 1 or $answer == 0) {
        $con = ExerciseContent::findOrFail($id);
        Auth::user()->ChildCourseExerciseContent()->updateOrCreate([
            'ex_con_id' => $id,
        ], [
            'ex_con_id' => $id,
            'answer' => $answer,
        ]);
        // }
        return response()->json(
            [
                'msg' => 'Success',
            ],
            200
        );
    }
}
