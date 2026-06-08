<aside class="w-64 hidden md:block">
  <nav class="sticky top-20 space-y-2">
    <a href="{{ route('todos.index') }}" class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg hover:bg-indigo-50 dark:hover:bg-slate-700 {{ !request('status') ? 'bg-indigo-50' : '' }}">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 100-4H7a2 2 0 100 4h10z"></path></svg>
        <span class="font-semibold">All Tasks</span>
      </div>
      <span class="text-sm text-slate-500">{{ $countsAll ?? '' }}</span>
    </a>
    <a href="{{ route('todos.index', ['status' => 'active']) }}" class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 {{ request('status')=='active' ? 'bg-indigo-50' : '' }}">
      <div>Active</div>
      <span class="text-sm text-slate-500">{{ $countsActive ?? '' }}</span>
    </a>
    <a href="{{ route('todos.index', ['status' => 'completed']) }}" class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 {{ request('status')=='completed' ? 'bg-indigo-50' : '' }}">
      <div>Completed</div>
      <span class="text-sm text-slate-500">{{ $countsCompleted ?? '' }}</span>
    </a>
  </nav>
</aside>
