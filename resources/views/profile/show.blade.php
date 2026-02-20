<x-app-layout>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profile Header -->
            <section class="flex flex-col md:flex-row md:items-center gap-8 mb-10">

                <img src="{{ $user->imageUrl() }}" class="w-[100px] h-[100px] rounded-full object-cover" />

                <x-follow-ctr :user="$user">

                    <h1 class="text-3xl font-semibold mb-2">{{$user->name}}</h1>

                    <p class="text-gray-500 mb-3">
                        {{$user->bio}}
                    </p>

                    <div class="text-sm text-gray-500 space-x-4 mb-4">
                        <span> <span x-text="followersCount"></span> Followers</span>
                        <span>{{$user->following()->count()}} Following</span>
                    </div>

                    @if(auth()->user() && auth()->user()->id !== $user->id)
                        <button x-text="following ? 'Unfollow' : 'Follow'" @click="follow()"
                            class="px-5 py-1.5 border border-green-600 text-green-600 rounded-full hover:bg-green-600 hover:text-white transition"
                            :class="following ? 'bg-blue-600 text-white' : ''">

                        </button>
                    @endif
                </x-follow-ctr>


            </section>

            <!-- Tabs -->
            <!-- <div class="border-b border-gray-200 mb-10">
                <div class="flex space-x-6">
                    <button class="pb-3 border-b-2 border-black text-sm font-medium">
                        Home
                    </button>
                    <button class="pb-3 text-sm text-gray-500 hover:text-black">
                        About
                    </button>
                </div>
            </div> -->

            <!-- Content -->
            <section class="flex flex-col lg:flex-row gap-16 mt-8">

                <!-- Posts -->
                <div class="flex-1 space-y-10">

                    <!-- Post Card -->
                    @forelse ($posts as $post)
                        <x-post-item :post="$post" />
                    @empty
                        <p class="mt-8">no posts</p>
                    @endforelse



                </div>

                <!-- Sidebar -->
                <aside class="hidden lg:block w-80">
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="font-semibold mb-3">About</h3>
                        <p class="text-sm text-gray-600">
                            Passionate developer building modern applications using
                            TypeScript, Electron, and React.
                        </p>
                    </div>
                </aside>

            </section>
        </div>
    </div>

</x-app-layout>