<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $students = Student::all();
        //its called query builder  its a way to buid query using php and laravel 
        $students = DB::table(('students'))->get();
        return view('student.index',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $validated = $request->validate([
        'name'=>'required',
        'age'=>'required',
        'email'=>'required|email'
     ]);

     Student::create($validated);
     //another way to insert the student using query builder
     // DB::table(('students'))->insert($validated);
     
     return redirect()->route('student.index')->with('success',"Student Created Successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
    //    $students =  DB::table('students')->select('id','name','age')->get();
        // $students = DB::table('students')->where('id',1)->get();
        // $students = DB::table('students')->where ('email','jhones@gmail.com')->get();
        // $students = DB::table('students')->where ('email','!=','jhones@gmail.com')->get();
        // it is the way to use And condition
    //  $students = DB::table(('students'))->where('age',5)->where('email','sasti@gmail.com')->get();
        // it is the way to use Or condition
    // $students = DB::table(('students'))->where('age',5)->orWhere('email','testing@gmail.com')->get();
    
    // $students = DB::table(('students'))->where('name','like','D%')->get();

    // it is the  way to insert multiple data using query builder

    // DB::table(('students'))->insert([
    //     ['name'=>'Test2',
    //     'age'=>7,
    //     'email'=>'test2@gmail.com'],
    //     [
    //     'name'=>'Test3',
    //     'age'=>7,
    //     'email'=>'test3@gmail.com'
    //     ]
    // ]);

    //it is the way to update the data using query builder
    // DB::table(('students'))->where('id',6)->update([
    //     'age'=>40
    // ]);
     
    // it is the way to delete the data using query builder
    // DB::table(('students'))->where('id',30)->delete();

    // $students = DB::table(('students'))->get();
    // $studentID = DB::table(('students'))->latest('id')->first();
    // return $studentID;
    // $exist = DB::table('students')->where('id',30)->exists();
    // return $exist;
    // $students = DB::table(('students'))->orderBy('id','desc')->get();
    // return view('student.queryBuild',compact('students'));

    // it is the way to join the two table using query builder
    // $students = DB::table('students')->join('courses','students.course_id','=','courses.id')
    // ->select('students.id','students.name as student','students.email','courses.name as course')->get();

    // it is the way to join the two table using query builder with left join
    // $students = DB::table("students")->leftJoin('courses','students.course_id','=','courses.id')->
    // select('students.id','students.name as student','students.email','courses.name as course')->get();

    // it is the way to join the two table using query builder with right join
    // $students = DB::table('students')->rightJoin('courses','students.course_id','=','courses.id')
    // ->select('students.id','students.name as student','students.email','courses.name as course')->get();
    // return view('student.report',compact('students'));

    // $students = DB::table('students')->count();
    // return $students;

    //   $students = DB::table('students')->
    // select(
    //     'course_id',
    //     DB::raw('COUNT(*) as total_students'),
    //     DB::raw('AVG(marks) as average_marks'),
        
    // )->groupBy('course_id')->get();
    // dd($students);

    }

    public function report()
    {
    // $students = DB::table('students')->
    // select(
    //     'course_id',
    //     DB::raw('COUNT(*) as total_students'),
    //     DB::raw('AVG(marks) as average_marks'),
        
    // )->groupBy('course_id')->get();
    // dd($students);

    //
    // $students = DB::table('students')
    // ->join('courses','students.course_id','=','courses.id')
    // ->select('students.id','students.name as student','students.email','courses.name as course','students.marks')
    // ->orderBy('students.id','asc')
    // ->paginate(10);
    // return view ('student.report',compact('students'));
    $students = Student::find(1);
    dd($students);
    }
    public function filter(Request $request)
    {
        // $students = Student::where('age','>',40)->orderBy('age','asc')->get();
        // dd($students);

        $students = Student::query()->orderBy('id','asc')
        ->join('courses','students.course_id','=','courses.id')
        ->select('students.*','courses.name as course_name')
        ->when($request->name,function($query) use ($request){
        $query->where('students.name','like','%'.$request->name.'%');
        })
  
        ->when($request->age,function ($query) use ($request){
            $query->where('students.age','>=',$request->age);
        })->latest()->paginate(10)->withQueryString();
          return view('student.filter',compact('students'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $student = Student::findOrFail($id);
        //it a another way to find the student using query builder
        // $student = DB::table(('students'))->where('id',$id)->first();
        // abort_if(!$student,404);
        return view('student.edit',compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
       $validated = $request->validate([
        'name'=>'required',
        'age'=>'required',
        'email'=>'required|email'
       ]);
       $student = Student::findOrFail($id);  //find the post
       $student->update($validated);   // Update the post with new
       //another way to update the student using query builder
        // DB::table(('students'))->where('id',$id)->update($validated);
       return redirect()->route('student.index')->with('success','Student Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        // $student = Student::findOrFail($id);   //find the post
        // $student->delete();   //delete the post

        //another way to delete the student using query builder
        DB::table('students')->where('id',$id)->delete();
        return redirect()->route('student.index')->with('success','Student Deleted Successfully');
        
    }
}
