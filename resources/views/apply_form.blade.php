<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Application for:') }} {{$project->title}}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('apply.store', $project->id) }}">
                        @csrf

                        <div class="mt-4">
                            <x-input-label for="justification" :value="__('Justification:')" />
                            <textarea id="justification" name="justification" class="block mt-1 w-full" rows="4">{{ old('justification') }}</textarea>
                            <x-input-error :messages="$errors->get('justification')" class="mt-2" />
                        </div>
                        
                        <input type="hidden" class="form-control" id="project_id" name="project_id" value = "{{$project->id}}" required>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Submit Application') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
