<div class="p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Submit Report</h1>

        @if($successMessage)
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ $successMessage }}
            </div>
        @endif

        <form wire:submit.prevent="submitReport">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Location</label>
                <select wire:model="location" class="w-full border rounded p-2">
                    <option value="">Select...</option>
                    <option>Amhara</option>
                    <option>Oromia</option>
                    <option>SNNPR</option>
                    <option>Tigray</option>
                </select>
                @error('location') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Symptom</label>
                <select wire:model="symptom" class="w-full border rounded p-2">
                    <option value="">Select...</option>
                    <option>diarrhea</option>
                    <option>fever</option>
                    <option>vomiting</option>
                    <option>rash</option>
                    <option>cough</option>
                </select>
                @error('symptom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Number of Cases</label>
                <input type="number" wire:model="cases" class="w-full border rounded p-2">
                @error('cases') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Notes</label>
                <textarea wire:model="notes" rows="3" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Photo</label>
                <input type="file" wire:model="image" accept="image/*">
                @if($image)
                    <img src="{{ $image->temporaryUrl() }}" class="mt-2 h-32 w-auto">
                @endif
                @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Submit Report
            </button>
        </form>
    </div>
</div>
