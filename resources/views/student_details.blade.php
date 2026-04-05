<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{$user->name}}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mt-2">Email: {{$user->email}}</p>
                    <p class="mt-2">GPA: {{$user->student->gpa}}</p>
                    <div class="mt-4"><p class="h3" >Projects applied:</p> </div>
                    @foreach ($user->student->projectApplications as $projectApplication)
                    <p class="mt-3">Project: {{$projectApplication->project->title}}</p>
                    <p>Justification:{{$projectApplication->justification}}</p>
                    @endforeach

                    <div class="mt-4"><p class="h3">Roles:</p></div>
                    <div>
                        not inplemented
                    </div>
                
                @if (auth()->user()->usertype === 'Student')
                <div class="flex items-center">
                    <x-primary-button class="ml-4 mb-4">
                        {{ __('Update Info') }}
                    </x-primary-button>
                </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>