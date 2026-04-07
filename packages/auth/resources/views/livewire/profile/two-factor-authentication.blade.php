<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-1">Two-Factor Authentication</h3>
    <p class="text-sm text-gray-600 mb-4">Add additional security to your account using two-factor authentication.</p>

    @if (auth()->user()->two_factor_secret)
        @if ($showingQrCode)
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-3">
                    Scan this QR code with your authenticator app, then enter the code below to confirm.
                </p>
                <div class="inline-block p-2 bg-white">
                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                </div>
            </div>

            <div class="mb-4">
                <p class="text-sm font-medium text-gray-700 mb-1">Setup Key</p>
                <p class="text-sm font-mono text-gray-600">{{ decrypt(auth()->user()->two_factor_secret) }}</p>
            </div>
        @endif

        @if ($showingConfirmation)
            <div class="mb-4 max-w-xl">
                <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                <input id="code" type="text" wire:model="code" inputmode="numeric" autocomplete="one-time-code"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button wire:click="confirmTwoFactorAuthentication" class="mt-3 rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Confirm
                </button>
            </div>
        @endif

        @if ($showingRecoveryCodes)
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-3">
                    Store these recovery codes in a secure password manager. They can be used to recover access if your two-factor authentication device is lost.
                </p>
                <div class="bg-gray-100 rounded-md p-4 font-mono text-sm space-y-1">
                    @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes), true) as $code)
                        <div>{{ $code }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex items-center gap-3">
            @if (! $showingConfirmation)
                @if ($showingRecoveryCodes)
                    <button wire:click="regenerateRecoveryCodes" class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 font-medium hover:bg-gray-300">
                        Regenerate Recovery Codes
                    </button>
                @else
                    <button wire:click="showRecoveryCodes" class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 font-medium hover:bg-gray-300">
                        Show Recovery Codes
                    </button>
                @endif
            @endif

            <button wire:click="disableTwoFactorAuthentication" class="rounded-md bg-red-600 px-4 py-2 text-white font-medium hover:bg-red-500">
                Disable
            </button>
        </div>
    @else
        <p class="text-sm text-gray-600 mb-4">Two-factor authentication is not enabled.</p>
        <button wire:click="enableTwoFactorAuthentication" class="rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Enable
        </button>
    @endif
</div>
