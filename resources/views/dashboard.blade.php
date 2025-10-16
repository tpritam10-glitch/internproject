<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
        @section('main')
        <div class="table-header-controls">
                    <h3>Social (3)</h3>
                    <button class="create-btn">
                        <i class="ri-add-line"></i><a href="{{route('admin.create')}}"> Create</a>
                    </button>
                </div>
            
        @endsection
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
