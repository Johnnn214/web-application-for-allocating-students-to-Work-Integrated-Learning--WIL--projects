<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{$user->name}}'s Projects
        </h2>
        <p>{{$user->email}}</p>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="mt-4">
                    @if (auth()->check() && auth()->user()->usertype === 'Industry Partner' && auth()->user()->name === $user->name)
                        <a href="{{ route('project_create') }}" class="ml-4">
                            <x-primary-button>
                                {{ __('Create Project') }}
                            </x-primary-button>
                        </a>
                    @endif
                    </div>
                    <div class="p-6 text-gray-900">
                        <ul >
                            @foreach ($user->industryPartner->projects as $project)
                            <li class="mt-4"><a class="hover-link" href="{{ route('project_details', $project->id) }}">{{$project->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
