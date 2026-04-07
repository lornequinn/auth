<div>
    <h2 class="text-2xl font-bold text-center mb-2">Forgot Password</h2>
    <p class="text-sm text-gray-600 text-center mb-6">Enter your email and we'll send you a password reset link.</p>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Send Reset Link
        </button>

        <p class="text-center text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500">Back to login</a>
        </p>
    </form>
</div>
