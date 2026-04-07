<div>
    <h2 class="text-2xl font-bold text-center mb-2">Two-Factor Authentication</h2>
    <p class="text-sm text-gray-600 text-center mb-6">
        @if ($recovery)
            Please enter one of your emergency recovery codes.
        @else
            Please enter the authentication code from your authenticator app.
        @endif
    </p>

    <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-4">
        @csrf

        @if ($recovery)
            <div>
                <label for="recovery_code" class="block text-sm font-medium text-gray-700">Recovery Code</label>
                <input id="recovery_code" type="text" name="recovery_code" required autofocus autocomplete="one-time-code"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            </div>
        @else
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                <input id="code" type="text" name="code" required autofocus inputmode="numeric" autocomplete="one-time-code"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            </div>
        @endif

        @error('code')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('recovery_code')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            @if ($recovery) Log in @else Verify @endif
        </button>

        <p class="text-center">
            <button type="button" wire:click="toggleRecovery" class="text-sm text-indigo-600 hover:text-indigo-500">
                @if ($recovery)
                    Use an authentication code
                @else
                    Use a recovery code
                @endif
            </button>
        </p>
    </form>
</div>
