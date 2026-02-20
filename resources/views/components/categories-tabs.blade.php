<ul class="flex flex-wrap gap-4 items-center justify-center text-sm font-medium text-center text-body w-max">

    <li class="">
        <a href="#"
            class="inline-block px-4 py-3 rounded-base hover:text-heading hover:bg-neutral-secondary-soft text-white bg-blue-600 rounded shadow-md shadow-blue-200"
            aria-current="page">All</a>
    </li>
    @foreach ($categories as $category)
        <li class="">
            <a href="#"
                class="inline-block px-4 py-3 rounded-base hover:text-heading hover:bg-neutral-secondary-soft">{{ $category->name }}</a>
        </li>
    @endforeach


</ul>