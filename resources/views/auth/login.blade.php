@extends('app')
@section('title','Login')
@section('content')

<div class="min-h-[85vh] flex items-center justify-center py-12">
  <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
    
    <!-- Left: Welcome Section -->
    <div class="hidden lg:flex flex-col justify-center">
      <div class="mb-8">
        <h1 class="text-5xl font-black leading-tight text-slate-900 dark:text-white mb-4">
          Welcome back
        </h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
          Sign in to continue to TaskFlow and get back to managing your tasks with focus and clarity.
        </p>
      </div>

      <div class="grid grid-cols-1 gap-4 mt-8">
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center flex-shrink-0 mt-1">
            <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-slate-900 dark:text-white">Quick & Secure</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400">Sign in securely with your email and password.</p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center flex-shrink-0 mt-1">
            <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-slate-900 dark:text-white">Your Data Safe</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400">All your tasks and data are encrypted and secure.</p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center flex-shrink-0 mt-1">
            <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-slate-900 dark:text-white">Always Synced</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400">Access your tasks from any device, anytime.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Login Form -->
    <div class="flex items-center justify-center">
      <div class="w-full max-w-md">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-8">
          <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Sign in</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400">Enter your email to continue</p>
          </div>

          @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
              @foreach ($errors->all() as $error)
                <div class="text-sm text-red-700 dark:text-red-400">{{ $error }}</div>
              @endforeach
            </div>
          @endif

          <form method="POST" action="{{ route('login.custom') }}" x-data="{loading:false}" @submit.prevent="loading=true; $el.submit()">
            @csrf

            <!-- Email Field -->
            <div class="mb-5">
              <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email address</label>
              <input 
                type="email" 
                name="email" 
                required 
                placeholder="you@example.com"
                class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
              />
            </div>

            <!-- Password Field -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Password</label>
              <div class="relative" x-data="{showPassword: false}">
                <input 
                  :type="showPassword ? 'text' : 'password'" 
                  name="password" 
                  required 
                  placeholder="••••••••"
                  class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
                />
                <button 
                  type="button" 
                  @click="showPassword = !showPassword"
                  class="absolute right-3 top-3 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300 transition"
                >
                  <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-4.753 4.753m4.753-4.753L3 4.5M9.172 9.172L21 21"></path>
                  </svg>
                </button>
              </div>
            </div>

         

            <!-- Submit Button -->
            <button 
              type="submit" 
              :disabled="loading"
              class="w-full py-3 rounded-lg btn-primary font-semibold transition-all mb-6 disabled:opacity-50 text-center"
            >
              <span x-show="!loading">Sign in</span>
              <span x-show="loading">Signing in…</span>
            </button>
          </form>

          <!-- Sign Up Link -->
          <div class="text-center text-sm text-slate-600 dark:text-slate-400">
            Don't have an account?
            <a href="{{ route('register-user') }}" class="font-semibold text-slate-900 dark:text-white hover:underline">Create one</a>
          </div>
        </div>

       
      </div>
    </div>
  </div>
</div>

@endsection