@extends('layouts.app')
@section('title','The List Of Task')
@section('content')
<nav class="mb-4">
    <a href="{{route('task.create')}}" class="link">Add Task !</a>
</nav>
<div>
    @if(count($tasks))
    @foreach($tasks as $task)

    <div class="border p-2  ">
        <a href="{{ route('task.show',['task'=>$task->id]) }}"
            @class(['line-through'=>$task->completed])>{{$task->title}}</a>
    </div>
    @endforeach
    @else
    <div>There Are No Task !</div>
    @endif
</div>
@if($tasks->count())
<nav class="mt-4">
    {{$tasks->links()}}
</nav>
@endif
@endsection