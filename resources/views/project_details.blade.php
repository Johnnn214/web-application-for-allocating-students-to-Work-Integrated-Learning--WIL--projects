<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{$project->title}}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Description: {{$project->description}}</p>
                    <br>
                    <p>Team size: {{$project->team_size}}</p>
                    <br>
                    <p>Trimester: {{$project->trimester}}</p>
                    <br>
                    <p>Year: {{$project->year}}</p>
                    <br>
                    <p>Industry Partner: {{$project->industryPartner->user->name}}</p>

                    @if ($project->projectFiles)
                    <!-- Display uploaded images -->
                    <p class="h3">Images:</p>
                    <div class="image-container">
                        @foreach ($project->projectFiles as $file)
                            @if (Str::startsWith($file->file_path, 'project_files/image'))
                                <img src="{{ url($file->file_path) }}" alt="product image" class="project-image">
                            @endif
                        @endforeach
                    </div>
                    <p class="h3"> Pdf:</p>
                        <ul>
                        @foreach ($project->projectFiles as $file)
                            @if (Str::startsWith($file->file_path, 'project_files/pdf'))
                                <li><a href="{{ url($file->file_path) }}" download="{{ $file->file_name }}">{{ $file->file_name }}</a></li>
                            @endif
                        @endforeach
                        </ul>
                    @endif

                    <div class="flex items-center mt-4">
                        @if (auth()->user()->usertype === 'Industry Partner' && auth()->user()->id === $project->industryPartner->user_id)
                            <a href="{{ route('project_edit', $project->id) }}">
                                <x-primary-button>
                                    {{ __('Edit Project') }}
                                </x-primary-button>
                            </a>
                        @endif
                    </div>
                   
                    <div class="flex items-center mt-4">
                        @if (auth()->user()->usertype === 'Student')
                            <a href="{{ route('apply_form', $project->id) }}">
                                <x-primary-button>
                                    {{ __('Apply to Project') }}
                                </x-primary-button>
                            </a>
                        @endif
                    </div>
                    @if(session('error'))
                        <div style="color: red;">{{ session('error') }}</div>
                    @endif
                    <h3 class="h3">Project Applications:</h3>
                    <ul>
                        @foreach ($project->projectApplications as $application)
                            <li>
                                <p class="mt-4">Student: {{ $application->student->user->name }}</p>
                                <p>Justification: {{ $application->justification }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>