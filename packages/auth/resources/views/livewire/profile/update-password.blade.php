<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-1">Update Password</h3>
    <p class="text-sm text-gray-600 mb-4">Ensure your account is using a long, random password.</p>

    <form wire:submit="updatePassword" class="space-y-4 max-w-xl">
        <div>
            <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
            <input id="current_password" type="password" wire:model="current_password"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            @error('current_password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
            <input id="password" type="password" wire:model="password"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Save
            </button>

            <div x-data="{ shown: false }" x-on:saved.window="shown = true; setTimeout(() => shown = false, 2000)">
                <p x-show="shown" x-transition class="text-sm text-gray-600">Saved.</p>
            </div>
        </div>
    </form>
</div>
