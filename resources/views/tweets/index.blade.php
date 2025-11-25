<x-app-layout>
    <div class="py-12" style="display: flex; justify-content: flex-start;">
        <div style="width: 1100px; margin-left: 0;">

            <!-- PROFILE BUTTON LEFT -->
            <div class="mb-6">
                <a href="{{ route('users.show', auth()->user()) }}"
                   style="background:#047857;color:#fff;" class="px-5 py-2 rounded-lg font-semibold shadow-md transition hover:bg-green-900">
                    PROFILE
                </a>
            </div>

            <!-- CREATE TWEET CARD -->
            <div class="shadow-xl rounded-2xl mb-10 border border-green-800" style="background:#064e3b; width: 100%;">
                <div class="p-6">

                    <form method="POST" action="{{ route('tweets.store') }}">
                        @csrf

                        <div class="flex space-x-4">

                            <!-- USER INITIAL -->
                            <div class="flex-shrink-0">
                                <div class="h-12 w-12 rounded-full flex items-center justify-center text-lg font-bold"
                                     style="background:#d1fae5;color:#064e3b;">
                                     {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>

                            <div class="w-full">
                                <div x-data="{ count: 0 }">

                                    <textarea 
                                        name="content"
                                        placeholder="What's happening?"
                                        class="w-full bg-transparent border-none text-lg text-white leading-relaxed placeholder-green-200 focus:ring-0 resize-none h-28"
                                        maxlength="280"
                                        x-on:keyup="count = $el.value.length"
                                    >{{ old('content') }}</textarea>

                                    <div class="border-t border-green-700 mt-3 pt-3 flex justify-between items-center">
                                        <div class="text-xs font-semibold"
                                             :class="count > 250 ? 'text-red-400' : 'text-green-200'">
                                            <span x-text="count"></span> / 280
                                        </div>

                                        <button type="submit"
                                            class="font-semibold py-2 px-6 rounded-full shadow-md transform hover:scale-105 transition"
                                            style="background:#10b981;color:white;">
                                            Tweet
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <x-input-error :messages="$errors->get('content')" class="mt-2 text-red-300" />
                    </form>
                </div>
            </div>

            <!-- TWEETS LIST -->
            <div class="space-y-6" style="width: 100%;">

                @foreach ($tweets as $tweet)

                    <div class="shadow-xl rounded-2xl p-6 border border-green-900 transition" style="background:#064e3b; width: 100%;">

                        <div class="flex space-x-4">

                            <!-- PROFILE ICON -->
                            <a href="{{ route('users.show', $tweet->user) }}">
                                <div class="h-12 w-12 rounded-full flex items-center justify-center text-lg font-bold"
                                     style="background:#d1fae5;color:#064e3b;">
                                    {{ substr($tweet->user->name, 0, 1) }}
                                </div>
                            </a>

                            <div class="flex-1">

                                <!-- USER + TIME -->
                                <div class="flex justify-between">
                                    <div class="flex items-center space-x-2">

                                        <a href="{{ route('users.show', $tweet->user) }}"
                                           class="font-bold text-white hover:underline">
                                            {{ $tweet->user->name }}
                                        </a>

                                        <span class="text-green-200 text-sm">
                                            • {{ $tweet->created_at->diffForHumans() }}
                                        </span>

                                        @if ($tweet->created_at != $tweet->updated_at)
                                            <span class="text-green-300 text-xs italic">(edited)</span>
                                        @endif
                                    </div>

                                    <!-- DROPDOWN -->
                                    @if ($tweet->user->is(auth()->user()))
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <button class="text-green-200 hover:text-white transition">
                                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    </svg>
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <x-dropdown-link :href="route('tweets.edit', $tweet)">
                                                    Edit
                                                </x-dropdown-link>

                                                <form method="POST" action="{{ route('tweets.destroy', $tweet) }}">
                                                    @csrf @method('delete')
                                                    <x-dropdown-link :href="route('tweets.destroy', $tweet)"
                                                        onclick="event.preventDefault(); if(confirm('Delete tweet?')) this.closest('form').submit();"
                                                        class="text-red-600">
                                                        Delete
                                                    </x-dropdown-link>
                                                </form>
                                            </x-slot>
                                        </x-dropdown>
                                    @endif
                                </div>

                                <!-- CONTENT -->
                                <p class="mt-3 text-white leading-relaxed whitespace-pre-wrap text-[16px]">
                                    {{ $tweet->content }}
                                </p>

                                <!-- LIKE BUTTON -->
                                <div class="mt-4">
                                    <form method="POST" action="{{ route('tweets.like', $tweet) }}">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-2 group">
                                            <div>
                                                @if ($tweet->likes->contains('user_id', auth()->id()))
                                                    <svg class="h-6 w-6" fill="#ef4444" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                @else
                                                    <svg class="h-6 w-6 text-green-200 group-hover:text-red-500 transition"
                                                         fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                               d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <span class="text-green-200 font-medium">
                                                {{ $tweet->likes->count() }}
                                            </span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

        </div>
    </div>
</x-app-layout>
