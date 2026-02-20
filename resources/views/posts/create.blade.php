<x-app-layout>
    <div class="p-8">
        <div class="max-w-[800px] m-auto bg-white rounded p-8">

            <form action="{{ route('post.store') }}" enctype="multipart/form-data" method="post">
                @csrf

                <div class="mt-6">
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="multiple_files"
                        :value="__('image')">Upload multiple<label>
                            <input
                                class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                                id="multiple_files" type="file" name="image" value="old('image')">
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>



                <div class="mt-6">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')"
                        required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <x-input-label for="category_id" :value="__('Category')" />
                    <select name="category_id" id="category_id"
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <x-input-label for="content" :value="__('Content')" />
                    <x-text-inputarea id="content" class="block mt-1 w-full" name="content" required
                        autofocus>{{ old('content') }}</x-text-inputarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div class="mt-8">
                    <x-primary-button>Submit</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>