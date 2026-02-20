<x-app-layout>
    <div class="p-8">
        <div class="max-w-[800px] m-auto bg-white rounded p-8">

            <div>
                <h1 class="font-bold text-[40px]">{{ $post->title }}</h1>
            </div>
            <!-- ---------------------------------------------- -->
            <!-- header -->
            <!-- ---------------------------------------------- -->
            <div class="flex gap-4 mt-8">
                <a href="">
                    <div>
                        <img class="w-[60px] h-[60px] rounded-full" src="{{ $post->user->imageUrl() }}" alt="">
                    </div>
                </a>

                <div>
                    <div>
                        <div class="flex gap-3 items-center mb-2">
                            <a href="{{ route('profile.show', ['user' => $post->user->username]) }}">
                                <h3>{{ $post->user->username }}</h3>
                            </a>

                            @if(auth()->user() && auth()->user()->id !== $post->user->id)
                                <x-follow-ctr :user="$post->user">
                                    <button @click="follow()" class="pointer  text-blue-700"
                                        x-text="following ? 'Unfollow' : 'Follow'"
                                        :class="following ? 'bg-blue-600 text-white rounded p-1' : ''"></button>
                                </x-follow-ctr>
                            @endif
                        </div>
                        <div class="text-gray-600">{{$post->readTime() }} min read .
                            {{ $post->created_at->format('M d - Y') }}
                        </div>
                    </div>
                    <div>

                    </div>
                </div>
            </div>

            <!-- ---------------------------------------------- -->
            <!-- clap -->
            <!-- ---------------------------------------------- -->
            <div class="mt-8 p-3 flex items-center gap-3 mb-8 border-b border-t" x-data="{
                hasClapped: {{ auth()->user()->hasClapped($post) ? 'true' : 'false' }},
                count:  {{ $post->claps()->count() }},
                clap() {
                    axios.post('/clap/{{ $post->id }}')
                    .then(data => {
                        this.count = data.data.count
                        this.hasClapped = data.data.count  > 0 ? true : false
                    })
                    .catch(err => console.log(err))
                }
            }">
                <button @click="clap()">
                    <svg :class="hasClapped ? 'fill-blue-600' : '' " xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                    </svg>
                </button>
                <span x-text="count"></span>
            </div>
            <!-- ---------------------------------------------- -->
            <!-- content -->
            <!-- ---------------------------------------------- -->
            <div>
                <img class="h-[400px] w-full rounded mt-4 mb-3" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">

                <div class="mt-4">{{ $post->content }}</div>

                <div class="mt-4 border-1 w-max p-3 rounded-md text-black bg-green-300 shadow-md shadow-green-500/30">
                    {{ $post->category->name }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>