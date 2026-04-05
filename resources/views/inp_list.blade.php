<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Industry Partner') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <ul>
                        @foreach ($users as $user)
                        <li id="inp_list" class="mt-4" ><a  class="hover-link" href="inp/{{$user->id}}">{{ $user->name }}</a>
                            @if($user->industryPartner->approved == true)
                            <span class="ml-4">Approved</span>
                            @endif

                            @if(auth()->user()->usertype != 'Teacher' && $user->industryPartner->approved == false)
                            <span class="ml-4">Not Approved</span>
                            @endif

                            @if(auth()->user()->usertype === 'Teacher' && !$user->industryPartner->approved == true)
                            <form action="{{ route('teacher.approve-inp', $user->id) }}" method="POST">
                                @csrf
                                <div class="flex items-center justify-end ml-4">
                                    <x-primary-button class="ml-4">
                                        {{ __('Approve InP') }}
                                    </x-primary-button>
                                </div>
                            </form>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                
                </div>
                <div class="pagination">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
