<div>
    <h2 class="text-2xl font-bold text-center mb-2">Verify Email</h2>
    <p class="text-sm text-gray-600 text-center mb-6">
        Thanks for signing up! Please verify your email address by clicking the link we sent you.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm text-green-600">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Resend Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                Log out
            </button>
        </form>
    </div>
</div>
