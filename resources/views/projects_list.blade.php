<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Projects List
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @foreach ($projects as $year => $trimesters)
                        <h2 class="h3">Year: {{ $year }}</h2>
                        @foreach ($trimesters as $trimester => $groupedProjects)
                            <h3 class="h3">Trimester: {{ $trimester }}</h3>
                            <ul class="mt-4">
                                @foreach ($groupedProjects as $project)
                                    <li class="mt-2"><a class="hover-link" href="{{ route('project_details', $project->id) }}">{{ $project->title }}</a></li>
                                @endforeach
                            </ul>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>