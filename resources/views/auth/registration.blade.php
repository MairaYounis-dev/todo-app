@extends('app')
@section('title','Register')
@section('content')

<div class="min-h-[85vh] flex items-center justify-center py-12">
  <div class="w-full max-w-2xl">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-8 md:p-12">
      
      <!-- Header -->
      <div class="mb-10 text-center">
        <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-3">Create your account</h1>
        <p class="text-slate-600 dark:text-slate-400">Join TaskFlow and start organizing your tasks</p>
      </div>

      @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
          @foreach ($errors->all() as $error)
            <div class="text-sm text-red-700 dark:text-red-400">{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form action="{{ route('register.custom') }}" method="POST" x-data="{password:'', showPassword:false, showConfirm:false}">
        @csrf

        <!-- Name & Email Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
          <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Full name</label>
            <input 
              type="text"
              name="name" 
              required 
              placeholder="John Doe"
              class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email address</label>
            <input 
              type="email"
              name="email" 
              required 
              placeholder="you@example.com"
              class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
            />
          </div>
        </div>

        <!-- Password Field -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Password</label>
          <div class="relative">
            <input 
              x-model="password"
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

       

        <!-- Confirm Password -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Confirm password</label>
          <div class="relative">
            <input 
              :type="showConfirm ? 'text' : 'password'" 
              name="password_confirmation" 
              required 
              placeholder="••••••••"
              class="w-full px-4 py-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
            />
            <button 
              type="button" 
              @click="showConfirm = !showConfirm"
              class="absolute right-3 top-3 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300 transition"
            >
              <svg v-if="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-4.753 4.753m4.753-4.753L3 4.5M9.172 9.172L21 21"></path>
              </svg>
            </button>
          </div>
        </div>

     

        <!-- Submit Button (Centered) -->
        <button 
          type="submit" 
          class="w-full py-3 rounded-lg btn-primary font-semibold transition-all mb-6 text-center"
        >
          Create account
        </button>

        <!-- Sign In Link -->
        <div class="text-center text-sm text-slate-600 dark:text-slate-400">
          Already have an account?
          <a href="{{ route('login') }}" class="font-semibold text-slate-900 dark:text-white hover:underline">Sign in</a>
        </div>
      </form>
    </div>

    <!-- Footer Note -->
    <p class="text-center text-xs text-slate-500 dark:text-slate-500 mt-6">
      We'll never share your information with anyone else
    </p>
  </div>
</div>

@endsection