<div class="min-h-screen flex items-center justify-center bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-lg border border-gray-100">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-primary">
                Praedixia
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Early Warning System for Disease Outbreaks
            </p>
        </div>

        <form wire:submit.prevent="login" class="mt-8 space-y-6">
            @if($errorMessage)
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    {{ $errorMessage }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email Address
                </label>
                <input wire:model="email" id="email" type="email" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>
                <input wire:model="password" id="password" type="password" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
                @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-200">
                    Sign in
                </button>
            </div>

            <div class="text-sm text-center text-gray-500 border-t border-gray-100 pt-4 mt-4">
                <p>Demo Credentials:</p>
                <p class="mt-1"><span class="font-medium">CHW:</span> chw@praedixia.com / password</p>
                <p><span class="font-medium">Official:</span> official@praedixia.com / password</p>
            </div>
        </form>
    </div>
</div>
