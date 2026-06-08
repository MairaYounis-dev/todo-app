@if(session('success') || session('error'))
  <div x-data="{show:true}" x-init="setTimeout(()=>show=false,4000)" x-show="show" x-cloak class="fixed right-4 bottom-6 z-50">
    <div class="max-w-sm w-full bg-white dark:bg-slate-800 rounded-lg shadow p-4">
      @if(session('success'))
        <div class="text-sm text-emerald-600">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="text-sm text-red-600">{{ session('error') }}</div>
      @endif
    </div>
  </div>
@endif
