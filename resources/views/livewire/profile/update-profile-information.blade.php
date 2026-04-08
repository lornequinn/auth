<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-1">Profile Information</h3>
    <p class="text-sm text-gray-600 mb-4">Update your name and email address.</p>

    <form wire:submit="updateProfileInformation" class="space-y-4 max-w-xl">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input id="name" type="text" wire:model="name"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" wire:model="email"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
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
