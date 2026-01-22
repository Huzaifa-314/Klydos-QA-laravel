<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Test Definition') }}
            </h2>
            <a href="{{ route('test-definitions.index') }}" class="text-gray-600 hover:text-gray-900">Back to Tests</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <form id="test-form" method="POST" action="{{ route('test-definitions.update', $testDefinition) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Website Selection -->
                        <div class="mb-6">
                            <x-input-label for="website_id" :value="__('Website')" />
                            <select id="website_id" name="website_id" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                @foreach($websites as $w)
                                    <option value="{{ $w->id }}" {{ ($testDefinition->website_id == $w->id) || old('website_id') == $w->id ? 'selected' : '' }}>
                                        {{ $w->url }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('website_id')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <x-input-label for="description" :value="__('Describe the test in natural language')" />
                            <textarea id="description" name="description" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., Go to login page, enter valid credentials, and verify dashboard loads." required>{{ old('description', $testDefinition->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            <p class="mt-1 text-sm text-gray-500">Describe what you want to test in plain English. The test will be executed using AI-driven execution that analyzes the website and decides actions dynamically.</p>
                        </div>

                        <!-- Current Steps Info (if exists from old execution) -->
                        @if($testDefinition->testCases->isNotEmpty() && $testDefinition->testCases->first()->steps)
                            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <h3 class="text-sm font-semibold text-blue-900 mb-2">Note</h3>
                                <p class="text-sm text-blue-700">This test definition has pre-generated steps from a previous version. When you run the test, it will use AI-driven execution instead. The existing steps are kept for reference.</p>
                            </div>
                        @endif

                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('test-definitions.index') }}" class="text-gray-600 hover:text-gray-900 underline">Cancel</a>
                            <x-primary-button type="submit" id="save-btn">
                                {{ __('Update Test Definition') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // No special JavaScript needed for edit form
    </script>
</x-app-layout>
