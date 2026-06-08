@props(['todo'])
<li class="p-4 rounded-2xl transition shadow-sm bg-white dark:bg-slate-800 hover:shadow-md">
  <div class="flex items-center gap-4">
    <!-- Left: title + priority -->
    <div class="flex-1 min-w-0">
      <div class="flex items-center gap-3">
        <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ $todo->title }}</p>
        @if(isset($todo->priority))
          <span class="text-xs px-2 py-0.5 rounded-full text-white" style="background: {{ $todo->priority == 'high' ? '#ef4444' : ($todo->priority=='medium' ? '#f59e0b' : '#10b981') }}">{{ ucfirst($todo->priority) }}</span>
        @endif
      </div>
      <div class="mt-2 text-xs text-slate-400">
        <span>{{ $todo->created_at }}</span>
        @if(isset($todo->due_date))
          <span class="mx-2">•</span>
          <span>Due {{ $todo->due_date }}</span>
        @endif
      </div>
    </div>

    <!-- Center: status badge -->
    <div class="flex-shrink-0">
      <span class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold {{ $todo->is_completed ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300' }}">
        {{ $todo->is_completed ? 'Completed' : 'Pending' }}
      </span>
    </div>

    <!-- Right: actions -->
    <div class="flex-shrink-0 flex items-center gap-4">
      <a href="{{ route('todos.edit',['todo'=>$todo->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Edit</a>
      <button onclick="confirmDelete('{{ route('todos.destroy',['todo'=>$todo->id]) }}')" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
    </div>
  </div>
</li>
