<?php
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('task',function() {
    $task=Task::latest()->paginate(10);
    return view('index',[
        'tasks'=>$task
    ]);
})->name('task.index');
Route::view('task/create/','create')->name('task.create');
Route::get('task/{task}/edit',function(Task $task) {
    return view('edit',[
        'task'=>$task
    ]);
})->name('task.edit');
Route::get('task/{task}',function(Task $task) {
    return view('show',[
        'task'=>$task
    ]);
})->name('task.show');
Route::post('task/save/',function(Task $task,TaskRequest $request){
    // $data=$request->validate();
    // $task->title=$request->title;
    // $task->description=$request->description;
    // $task->long_description=$request->long_description;
    // $task->save();
    // dd($request);
    $task=Task::create($request->validated());
    return redirect()->route('task.show',['task'=>$task->id])
    ->with('success','Task Created Successfuly !');

})->name('task.store');
Route::put('task/update/{task}',function(TaskRequest $request,Task $task){
    // $task->title=$request->title;
    // $task->description=$request->description;
    // $task->long_description=$request->long_description;
    $task->update($request->validated());
    return redirect()->route('task.show',['task'=>$task->id])
    ->with('success','Task Updated Successfuly !');

})->name('task.update');
Route::delete('task/{task}/delete',function(Task $task){
    $task->delete();
     return redirect()->route('task.index')
    ->with('success','Task Deleted Successfuly !');
})->name('task.delete');
Route::put('task/{task}/toggle-complete',function(Task $task){
    $task->toggleComplete();
    return redirect()->back()->with('success','Task Updated Successfuly !');
})->name('task.toggle');

// class Task
// {
//     public function __construct(
//         public int $id,
//         public string $title,
//         public string $description,
//         public ?string $long_description,
//         public bool $completed,
//         public string $created_at,
//         public string $updated_at
//     ) {
//     }
// }

// $tasks = [
//     new Task(
//         1,
//         'Buy groceries',
//         'Task 1 description',
//         'Task 1 long description',
//         false,
//         '2023-03-01 12:00:00',
//         '2023-03-01 12:00:00'
//     ),
//     new Task(
//         2,
//         'Sell old stuff',
//         'Task 2 description',
//         null,
//         false,
//         '2023-03-02 12:00:00',
//         '2023-03-02 12:00:00'
//     ),
//     new Task(
//         3,
//         'Learn programming',
//         'Task 3 description',
//         'Task 3 long description',
//         true,
//         '2023-03-03 12:00:00',
//         '2023-03-03 12:00:00'
//     ),
//     new Task(
//         4,
//         'Take dogs for a walk',
//         'Task 4 description',
//         null,
//         false,
//         '2023-03-04 12:00:00',
//         '2023-03-04 12:00:00'
//     ),
// ];
// Route::get('task',function() use($tasks){
//     return view('index',[
//         'tasks'=>$tasks
//     ]);
// })->name('task.index');
// Route::get('task/{id}',function($id) use($tasks){
//     $task=collect($tasks)->firstWhere('id',$id);
//     if (!$task) {
//         abort(Response::HTTP_NOT_FOUND);
//     }
//     return view('show',[
//         'task'=>$task
//     ]);
// })->name('task.show');