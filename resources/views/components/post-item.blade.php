<a href="{{ route('post.show', ['username' => $post->user->username, 'post' => $post->slug]) }}"
    class="flex  items-center pr-8 pl-8 w-[800px] bg-white p-6 border border-gray-900 shadow-xs rounded shadow-md">

    <div class="flex flex-col justify-between  leading-normal p-2 flex-grow">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-heading">{{ $post->title }}</h5>
        <div class="mb-6 text-body">{{ Str::words($post->content, 15) }}</div>
        <div class=" ">
            <x-primary-button type="button"
                class="inline-flex items-center w-auto text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                Read more
                <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 12H5m14 0-4 4m4-4-4-4" />
                </svg>
            </x-primary-button>
        </div>
    </div>

    <img class="block object-cover   rounded w-[200px] h-[200px]" src="{{ $post->imageUrl() }}" alt="" />
</a>