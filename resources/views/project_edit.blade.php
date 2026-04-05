<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('project.update', $project->id) }}">
                        @csrf
                        @method('PUT')
                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="$project->title" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" class="block mt-1 w-full" rows="4" required>{{ $project->description }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Team Size -->
                        <div class="mt-4">
                            <x-input-label for="team_size" :value="__('Team Size (3-6)')" />
                            <x-text-input id="team_size" class="block mt-1 w-full" type="number" name="team_size" :value="$project->team_size" required />
                            <x-input-error :messages="$errors->get('team_size')" class="mt-2" />
                        </div>

                        <!-- Trimester -->
                        <div class="mt-4">
                            <x-input-label for="trimester" :value="__('Trimester (1-3)')" />
                            <x-text-input id="trimester" class="block mt-1 w-full" type="number" name="trimester" :value="$project->trimester" required />
                            <x-input-error :messages="$errors->get('trimester')" class="mt-2" />
                        </div>

                        <!-- Year -->
                        <div class="mt-4">
                            <x-input-label for="year" :value="__('Year')" />
                            <x-text-input id="year" class="block mt-1 w-full" type="number" name="year" :value="$project->year" required />
                            <x-input-error :messages="$errors->get('year')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Update Project') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <div class="flex items-center justify-end mt-4">
                        <form action="{{ route('project.destroy', $project->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-primary-button>
                                {{ __('Delete Project') }}
                            </x-primary-button>
                        </form>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>