<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 w-max">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg w-max mx-auto">
                <div class="p-2 text-gray-900">
                    <x-categories-tabs />
                </div>
            </div>
        </div>





    </div>


    <div class="flex flex-col items-center justify-center w-full mt-2 gap-4">

        @forelse ($posts as $post)

            <x-post-item :post="$post"></x-post-item>

        @empty

            <div class="flex items-center justify-center size-7 w-[300px] rounded mt-9 border-blue-500">No
                Posts Found</div>

        @endforelse


    </div>
    <div class="flex items-center justify-center flex-wrap w-full mt-8 mb-8 gap-4">
        {{ $posts->onEachSide(1)->links() }}
    </div>
</x-app-layout>