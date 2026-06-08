<nav class="sticky top-4 z-40 bg-white dark:bg-slate-900 rounded-2xl py-3 transition-transform transform-gpu">
  <div class="container mx-auto px-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <a href="/" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-slate-700 flex items-center justify-center text-white font-bold">TF</div>
        <div class="leading-tight">
          <div class="text-lg font-semibold">TaskFlow</div>
          <div class="text-xs text-slate-400 hidden md:block">Smart Todo App</div>
        </div>
      </a>
    </div>

    <div class="flex items-center gap-4">

      @guest
        <a href="{{ route('login') }}" class="px-4 py-2 text-sm rounded-lg hover:bg-indigo-50 dark:hover:bg-slate-700">Login</a>
        <a href="{{ route('register-user') }}" class="px-4 py-2 text-sm rounded-lg bg-slate-700 text-white">Sign up</a>
      @else
        <div x-data="{open:false}" class="relative">
          <button x-on:click="open = !open" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
            <span class="text-sm text-indigo-600 font-semibold">{{ auth()->user()->name }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>
          <div x-show="open" x-on:click.outside="open=false" x-cloak class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-md shadow-lg py-2 text-sm">
         
            <a href="{{ route('signout') }}" class="block px-4 py-2 text-red-600 hover:bg-red-50">Sign out</a>
          </div>
        </div>
      @endguest
    </div>
  </div>
</nav>
