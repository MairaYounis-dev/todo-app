@extends('app')
@section('title','Todos')
@section('content')
<div class="md:flex md:gap-6">
  @include('components.sidebar')

  <div class="flex-1">
    <div class="mb-6 flex items-center justify-between gap-4">
      <h2 class="text-2xl font-semibold">Hello, {{ auth()->user()->name }}</h2>
      <div class="flex items-center gap-3">
        <form class="flex items-center" method="GET" action="{{ route('todos.index') }}">
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Search todos..." class="px-3 py-2 rounded-md border focus:ring-2 focus:ring-indigo-200" />
          @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}" />
          @endif
        </form>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-4 mb-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold">Quick Add</h3>
      </div>
        <form method="POST" action="{{ route('todos.store') }}" class="flex gap-3">
        @csrf
        <input type="text" name="title" placeholder="Add a new todo" class="flex-1 px-3 py-2 rounded-md border" />
         <button class="px-4 py-2 rounded-md bg-slate-700 text-white">Add</button>
      </form>
    </div>

    @if($todos->isEmpty())
      <div class="text-center py-12">
        <img src="https://undraw.co/illustrations/illustration.svg" class="mx-auto mb-4 max-w-xs" alt="empty" />
        <h3 class="text-lg font-semibold">No tasks yet</h3>
        <p class="text-sm text-slate-500">Create your first task to get started.</p>
      </div>
    @else
      <ul class="space-y-3">
        @foreach($todos as $todo)
            @include('components.todo-item',['todo'=>$todo])
        @endforeach
      </ul>
    @endif
  </div>
</div>

@component('components.modal', ['id' => 'add-task'])
  <h4 class="text-lg font-semibold mb-3">Add New Task</h4>
  <form method="POST" action="{{ route('todos.store') }}" x-data="{loading:false}">
    @csrf
    <div class="mb-3">
      <label class="text-sm text-slate-600">Title</label>
        <div>
          <h2 class="text-2xl font-semibold">Hello, {{ auth()->user()->name }}</h2>
          <p class="text-sm text-slate-400">Here's what's happening with your tasks</p>
        </div>
        <div class="flex items-center gap-3">
          <form class="flex items-center bg-slate-100 dark:bg-slate-800 rounded-lg px-3 py-2" method="GET">
            <svg class="w-5 h-5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35"></path></svg>
            <input type="search" name="q" placeholder="Search todos..." class="bg-transparent outline-none text-sm" />
          </form>
        </div>
          <option value="low">Low</option>
          <option value="medium">Medium</option>
      <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl bg-slate-100">
          <h4 class="text-sm text-slate-500">Tasks</h4>
          <div class="text-2xl font-bold">{{ $todos->count() }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-slate-700">
          <h4 class="text-sm text-slate-500">Completed</h4>
          <div class="text-2xl font-bold">{{ $todos->where('is_completed',1)->count() }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-slate-700">
          <h4 class="text-sm text-slate-500">Pending</h4>
          <div class="text-2xl font-bold">{{ $todos->where('is_completed',0)->count() }}</div>
        </div>
      </div>

      <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-4 mb-6">
        </select>
      </div>
      <div>
        <label class="text-sm text-slate-600">Due date</label>
        <input type="date" name="due_date" class="w-full px-3 py-2 rounded-md border mt-1" />
      </div>
    </div>
    <div class="flex justify-end gap-3">
      <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-modal',{detail:''}))" class="px-4 py-2 rounded-md border">Cancel</button>
      <button type="submit" x-on:click="loading=true" class="btn-primary">Add Task</button>
    </div>
  </form>
@endcomponent

@endsection

<script>
$(document).on('click', '.button', function (e) {
    e.preventDefault();
    var id = $(this).data('id');
    swal({
            title: "Are you sure!",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes!",
            showCancelButton: true,
        },
        function() {
            $.ajax({
                type: "POST",
                url: "{{url('/destroy')}}",
                data: {id:id},
                success: function (data) {
                              //
                    }         
            });
    });
});
</script>
</body>
</html>