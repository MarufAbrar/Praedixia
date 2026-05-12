@extends('layouts.app')

@section('title', 'Submit Report')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-2">
            <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Submit New Report</h1>
        </div>
        <p class="text-gray-500 dark:text-gray-400 ml-13">Record symptoms and observations from your community</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 rounded-lg p-4 flex items-start space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="text-emerald-800 dark:text-emerald-300 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-lg p-4">
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-red-800 dark:text-red-300 font-medium">Please fix the following errors:</p>
                    <ul class="mt-1 text-sm text-red-700 dark:text-red-400 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @csrf

        <!-- Progress Steps -->
        <div class="bg-gray-50 dark:bg-gray-900/50 px-6 py-4 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between max-w-md">
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-xs font-bold">1</div>
                    <span class="text-sm text-gray-600 dark:text-gray-400">Details</span>
                </div>
                <div class="flex-1 h-px bg-gray-300 dark:bg-gray-600 mx-3"></div>
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400 rounded-full flex items-center justify-center text-xs font-bold">2</div>
                    <span class="text-sm text-gray-400 dark:text-gray-500">Review</span>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Location -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Location <span class="text-red-500">*</span>
                </label>
                <select name="location" required
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    <option value="">Select location</option>
                    <option value="Amhara">Amhara Region</option>
                    <option value="Oromia">Oromia Region</option>
                    <option value="SNNPR">SNNPR Region</option>
                    <option value="Tigray">Tigray Region</option>
                </select>
                @error('location') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Symptom Selection - MULTI-SELECT with Checkboxes -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                    Symptoms <span class="text-red-500">*</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-normal ml-2">(Select all that apply)</span>
                </label>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <!-- Diarrhea -->
                    <label class="symptom-option cursor-pointer">
                        <input type="checkbox" name="symptoms[]" value="diarrhea" class="hidden symptom-checkbox">
                        <div class="text-center py-3 px-2 border-2 border-gray-200 dark:border-gray-600 rounded-xl transition-all symptom-box">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Diarrhea</span>
                        </div>
                    </label>

                    <!-- Fever -->
                    <label class="symptom-option cursor-pointer">
                        <input type="checkbox" name="symptoms[]" value="fever" class="hidden symptom-checkbox">
                        <div class="text-center py-3 px-2 border-2 border-gray-200 dark:border-gray-600 rounded-xl transition-all symptom-box">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Fever</span>
                        </div>
                    </label>

                    <!-- Vomiting -->
                    <label class="symptom-option cursor-pointer">
                        <input type="checkbox" name="symptoms[]" value="vomiting" class="hidden symptom-checkbox">
                        <div class="text-center py-3 px-2 border-2 border-gray-200 dark:border-gray-600 rounded-xl transition-all symptom-box">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Vomiting</span>
                        </div>
                    </label>

                    <!-- Rash -->
                    <label class="symptom-option cursor-pointer">
                        <input type="checkbox" name="symptoms[]" value="rash" class="hidden symptom-checkbox">
                        <div class="text-center py-3 px-2 border-2 border-gray-200 dark:border-gray-600 rounded-xl transition-all symptom-box">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Rash</span>
                        </div>
                    </label>

                    <!-- Cough -->
                    <label class="symptom-option cursor-pointer">
                        <input type="checkbox" name="symptoms[]" value="cough" class="hidden symptom-checkbox">
                        <div class="text-center py-3 px-2 border-2 border-gray-200 dark:border-gray-600 rounded-xl transition-all symptom-box">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Cough</span>
                        </div>
                    </label>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Select all symptoms observed in your community</p>
                @error('symptoms') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Cases -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Number of Cases <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center space-x-4">
                    <input type="number" name="cases" min="1" required
                           class="w-32 px-4 py-2.5 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition text-center">
                    <span class="text-gray-500 dark:text-gray-400">people affected</span>
                </div>
                @error('cases') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Additional Notes
                </label>
                <textarea name="notes" rows="4"
                          placeholder="Describe environmental conditions, affected age groups, recent weather events..."
                          class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition resize-none"></textarea>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 flex items-center space-x-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Include details like flooding, water sources, or mosquito activity</span>
                </p>
            </div>

            <!-- Image Upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Supporting Evidence
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl hover:border-primary transition-colors">
                    <div class="space-y-2 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m-2-2l4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                            <label for="image" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-primary hover:text-primary-dark focus-within:outline-none">
                                <span>Upload a photo</span>
                                <input id="image" type="file" name="image" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-500">PNG, JPG, GIF up to 5MB</p>
                    </div>
                </div>
                @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
            <a href="{{ route('chw.dashboard') }}"
               class="px-5 py-2.5 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                Cancel
            </a>
            <button type="submit"
                    class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primary-dark transition shadow-sm hover:shadow-md font-medium">
                Submit Report
            </button>
        </div>
    </form>

    <!-- Info Card -->
    <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-100 dark:border-blue-800 rounded-xl p-5">
        <div class="flex items-start space-x-3">
            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 text-sm">Why your reports matter</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Your observations help our AI predict outbreaks before they spread. Combined with climate data, we can alert health officials to take preventive action — saving lives in your community.</p>
                <div class="mt-3 flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-500">
                    <span class="flex items-center space-x-1">✓ Early detection</span>
                    <span class="flex items-center space-x-1">→ Faster response</span>
                    <span class="flex items-center space-x-1">♥ Protect families</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Multi-Select Symptom Checkboxes -->
<script>
    // Handle multi-select symptom checkboxes with clear visual indication
    document.querySelectorAll('.symptom-option').forEach(option => {
        const checkbox = option.querySelector('.symptom-checkbox');
        const box = option.querySelector('.symptom-box');

        // Initialize - check if already checked
        if (checkbox.checked) {
            box.classList.add('border-primary', 'bg-primary/5');
            box.classList.remove('border-gray-200', 'dark:border-gray-600');
            const span = box.querySelector('span');
            span.classList.add('text-primary');
            span.classList.remove('text-gray-700', 'dark:text-gray-300');
        }

        checkbox.addEventListener('change', function() {
            if (this.checked) {
                // Add selected class
                box.classList.remove('border-gray-200', 'dark:border-gray-600');
                box.classList.add('border-primary', 'bg-primary/5');
                const span = box.querySelector('span');
                span.classList.remove('text-gray-700', 'dark:text-gray-300');
                span.classList.add('text-primary');
            } else {
                // Remove selected class
                box.classList.remove('border-primary', 'bg-primary/5');
                box.classList.add('border-gray-200', 'dark:border-gray-600');
                const span = box.querySelector('span');
                span.classList.remove('text-primary');
                span.classList.add('text-gray-700', 'dark:text-gray-300');
            }
        });
    });

    // Preview image on select
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    // Remove existing preview if any
                    const existingPreview = document.querySelector('.image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }

                    const preview = document.createElement('div');
                    preview.className = 'mt-4 relative inline-block image-preview';
                    preview.innerHTML = `
                        <img src="${ev.target.result}" class="h-32 w-auto rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                        <button type="button" onclick="this.parentElement.remove()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    `;
                    document.querySelector('.border-dashed').parentElement.appendChild(preview);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
</script>

<style>
    /* Ensure smooth transitions */
    .symptom-box {
        transition: all 0.2s ease;
    }
    .symptom-option:hover .symptom-box {
        border-color: #ff5757;
        background-color: rgba(255, 87, 87, 0.05);
    }
    /* Dark mode hover */
    .dark .symptom-option:hover .symptom-box {
        background-color: rgba(255, 87, 87, 0.15);
    }
</style>
@endsection
