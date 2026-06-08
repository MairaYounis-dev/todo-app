@extends('app')
@section('title','Edit Todo')
@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Edit Todo</h3>

        @if ($errors->any())
            <div class="mb-3">
                @foreach ($errors->all() as $error)
                    <div class="text-sm text-red-600">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('todos.update',['todo'=>$todo->id]) }}" x-data="{loading:false}">
            @csrf
            {{ method_field('PUT') }}
            <label class="text-sm text-slate-600">Title</label>
            <input type="text" name="title" value="{{ $todo->title }}" class="w-full px-4 py-3 rounded-lg border mb-3 input-float" />

            <label class="text-sm text-slate-600">Status</label>
            <div class="mt-2 mb-4">
                <select name="is_completed" class="w-full px-3 py-2 rounded-md border">
                    <option value="1" @if($todo->is_completed==1) selected @endif>Complete</option>
                    <option value="0" @if($todo->is_completed==0) selected @endif>Not Complete</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" x-on:click="loading=true" class="px-4 py-2 rounded-lg btn-primary"> <span x-show="!loading">Update</span> <span x-show="loading">Updating…</span></button>
                <a href="{{ route('todos.index') }}" class="px-4 py-2 rounded-lg border">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection