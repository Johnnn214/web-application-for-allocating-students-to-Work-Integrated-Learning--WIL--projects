<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create a New Project
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('project.store') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Image -->
                        <div class="form-group">
                            <x-input-label for="files[]" :value="__('Upload Files:')" />
                            <x-text-input id="file" class="block mt-1 w-full" type="file" name="files[]" :value="old('file')" multiple accept="image/*,application/pdf" />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" class="block mt-1 w-full" rows="4">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Team Size -->
                        <div class="mt-4">
                            <x-input-label for="team_size" :value="__('Team Size (3-6)')" />
                            <x-text-input id="team_size" class="block mt-1 w-full" type="number" name="team_size" :value="old('team_size')" required />
                            <x-input-error :messages="$errors->get('team_size')" class="mt-2" />
                        </div>

                        <!-- Trimester -->
                        <div class="mt-4">
                            <x-input-label for="trimester" :value="__('Trimester (1-3)')" />
                            <x-text-input id="trimester" class="block mt-1 w-full" type="number" name="trimester" :value="old('trimester')" required />
                            <x-input-error :messages="$errors->get('trimester')" class="mt-2" />
                        </div>

                        <!-- Year -->
                        <div class="mt-4">
                            <x-input-label for="year" :value="__('Year')" />
                            <x-text-input id="year" class="block mt-1 w-full" type="number" name="year" :value="old('year')" required />
                            <x-input-error :messages="$errors->get('year')" class="mt-2" />
                        </div>
 
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Create Project') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>





