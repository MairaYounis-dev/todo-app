@extends('app')
@section('title','Welcome')
@section('content')

<section class="min-h-[80vh] flex items-center">
  <div class="w-full max-w-4xl mx-auto text-center py-24">
    <div class="mb-6 inline-block px-4 py-2 bg-slate-100 rounded-full">
      <span class="text-sm text-slate-600">Welcome to TaskFlow</span>
    </div>

    <h1 class="text-7xl md:text-8xl font-extrabold leading-tight text-slate-900 dark:text-white mb-6">
      <span id="typed"></span>
      <span class="ml-2 text-slate-500" id="typed-cursor">|</span>
    </h1>

    <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-10">
      A clean, focused task manager — add todos, track progress and ship more.
    </p>

    <div class="flex justify-center gap-4">
      <a href="{{ route('register-user') }}" class="px-8 py-4 rounded-lg btn-primary font-semibold">Get Started — It's Free</a>
      <a href="{{ url('/home') }}" class="px-8 py-4 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white font-semibold border border-slate-200 dark:border-slate-700">Explore Dashboard</a>
    </div>
  </div>
</section>

<!-- Debug banner: remove after troubleshooting -->
<div id="landing-debug" class="fixed left-4 bottom-4 bg-amber-500 text-white px-3 py-2 rounded-md text-sm shadow-lg z-50">
  Loading landing view...
</div>

@push('scripts')
<script>
  console.log('Landing view script injected');
  try{ document.getElementById('landing-debug').textContent = 'Landing loaded: ' + new Date().toLocaleTimeString(); }catch(e){}
  // Simple typing animation that starts even if DOMContentLoaded already fired
  (function(){
    const phrases = ['Work smarter,', 'ship faster'];
    const el = document.getElementById('typed');
    const cursor = document.getElementById('typed-cursor');
    let p = 0, i = 0, forward = true;
    function tick(){
      const str = phrases[p];
      if(forward){
        i++;
        el.textContent = str.slice(0,i);
        if(i === str.length){ forward = false; setTimeout(tick,1000); return; }
      } else {
        i--;
        el.textContent = str.slice(0,i);
        if(i === 0){ forward = true; p = (p+1)%phrases.length; }
      }
      setTimeout(tick, 90);
    }

    function initTyping(){
      if(!el) return;
      tick();
      setInterval(()=>{ cursor.style.opacity = cursor.style.opacity==1?0.1:1 },500);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initTyping);
    } else {
      initTyping();
    }
  })();
</script>
@endpush

@endsection
