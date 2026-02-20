@props(['user'])

<div class="flex-1" x-data="{
                        following:  {{ $user->isFollowedBy(auth()->user()) ? 'true' : 'false' }},
                        followersCount: {{ $user->followers()->count() }},
                        follow() {
                            this.following = !this.following
                            axios.post('/follow/{{ $user->id }}')
                            .then(data => {
                                this.followersCount = data.data.followers
                            })
                            .catch(err => {
                                console.log('hello')
                            })
                        }
                    }">
    {{ $slot }}
</div>