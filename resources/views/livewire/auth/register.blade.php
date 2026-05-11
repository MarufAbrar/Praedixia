<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-md">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">
                Create Account
            </h2>
        </div>

        <form wire:submit.prevent="register" class="mt-8 space-y-6">
            @if($errorMessage)
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ $errorMessage }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input wire:model="name" type="text" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input wire:model="email" type="email" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <select wire:model="role" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="chw">Community Health Worker (CHW)</option>
                    <option value="official">Health Official</option>
                </select>
                @error('role') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input wire:model="password" type="password" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input wire:model="password_confirmation" type="password" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <button type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md text-white bg-blue-600 hover:bg-blue-700">
                Register
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-500">
                    Already have an account? Login
                </a>
            </div>
        </form>
    </div>
</div>
