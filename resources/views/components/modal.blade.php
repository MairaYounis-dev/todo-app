@props(['id'])
<div x-data="{open:false}" x-show="open" x-cloak @open-modal.window="open = ($event.detail === '{{ $id }}')" class="fixed inset-0 z-50 flex items-center justify-center">
  <div class="absolute inset-0 bg-black/40" x-show="open" x-transition.opacity @click="open = false"></div>
  <div x-show="open" x-transition @click.outside="open = false" class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl w-full max-w-lg p-6">
    {{ $slot }}
  </div>
</div>
