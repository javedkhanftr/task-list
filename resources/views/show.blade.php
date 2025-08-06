@extends('layouts.app')
@section('title',$task->title)
@section('content')
<div class="mb-4">
    <a href="{{route('task.index')}}" class="link">
        <- Go Back The Task List !</a>
</div>
<p class="mb-4 text-slate-700">{{$task->description}}</p>
@if($task->long_description)
<p class="mb-4 text-slate-700">{{$task->long_description}} </p>
@endif
<p class="mb-4 text-sm text-slate-500">{{$task->created_at->diffForHumans()}} 💿 {{$task->updated_at->diffForHumans()}}
</p>
<p class="mb-4">
    @if($task->completed)
    <span class="font-medium text-green-500">completed</span>
    @else
    <span class="font-medium text-red-500">Not Completed</span>
    @endif
</p>
<div class="flex gap-2">
    <a class="btn" href="{{route('task.edit',['task'=>$task])}}">Edit</a>
    <form action="{{route('task.toggle',['task'=>$task])}}" method="post">
        @csrf
        @method("PUT")
        <button type="submit" class="btn">Mark as {{$task->completed ? 'not completed' : 'completed'}}</button>
    </form>

    <form action="{{route('task.delete',['task'=>$task])}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn">Delete</button>
    </form>
</div>
@endsection