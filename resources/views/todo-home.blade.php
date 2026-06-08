@extends('app')
@section('title','Welcome')
@section('content')

<div class="min-h-[90vh] flex flex-col justify-between">
    <!-- Hero Section -->
    <div class="py-12 md:py-20">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-12">
                <div class="inline-block px-4 py-2 mb-6 bg-slate-100 dark:bg-slate-800 rounded-full">
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Welcome to TaskFlow</span>
                </div>
                <h1 class="text-6xl md:text-7xl font-black leading-tight mb-6 text-slate-900 dark:text-white">
                    Work smarter,<br/>ship faster
                </h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-8 leading-relaxed">
                    A clean, focused task management experience built for teams and individuals. Organize your work, track progress, and ship with confidence.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register-user') }}" class="px-8 py-4 rounded-lg btn-primary font-semibold transition-colors hover:bg-slate-800 active:bg-slate-900">
                        Get Started — It's Free
                    </a>
                    <a href="{{ route('todos.index') }}" class="px-8 py-4 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white font-semibold border border-slate-200 dark:border-slate-700 transition-colors hover:bg-slate-200 dark:hover:bg-slate-700">
                        Explore Dashboard
                    </a>
                </div>
            </div>

           
        </div>
    </div>


</div>

@endsection