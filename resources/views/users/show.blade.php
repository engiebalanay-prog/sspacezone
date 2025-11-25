<x-app-layout>
    <div style="max-width:700px;margin:40px 0 40px 40px;padding:0;background:#f0fdf4;border-radius:22px;box-shadow:0 6px 32px #0001;overflow:hidden;">
        <!-- Profile Bar -->
        <div style="background:#047857;padding:28px 32px 18px 32px;display:flex;flex-direction:column;">
            <h2 style="font-size:2.1rem;font-weight:600;color:#fff;letter-spacing:1px;margin-bottom:4px;">{{ $user->name }}</h2>
            <span style="color:#d1fae5;font-size:1rem;font-style:italic;">Joined {{ $user->created_at->format('F Y') }}</span>
        </div>
        <!-- Stats -->
        <div style="display:flex;gap:48px;padding:24px 32px 0 32px;align-items:center;">
            <div>
                <div style="font-size:1.3rem;font-weight:600;color:#047857;">{{ $totalTweets }}</div>
                <div style="color:#222;font-size:0.95rem;">Tweets</div>
            </div>
            <div>
                <div style="font-size:1.3rem;font-weight:600;color:#047857;">{{ $totalLikesReceived }}</div>
                <div style="color:#222;font-size:0.95rem;">Likes Received</div>
            </div>
        </div>
        <!-- Tweets Section -->
        <div style="padding:24px 32px 32px 32px;">
            <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:16px;color:#047857;text-transform:uppercase;letter-spacing:2px;">Tweets</h3>
            @forelse ($tweets as $tweet)
                <div style="border:1px solid #047857;border-radius:10px;padding:18px 16px 14px 16px;margin-bottom:18px;background:#e6fffa;box-shadow:0 2px 8px #0001;">
                    <div style="font-size:1rem;font-weight:500;color:#047857;letter-spacing:0.5px;">{{ $tweet->content }}</div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top:10px;">
                        <div style="font-size:0.95rem;color:#222;font-style:italic;">
                            {{ $tweet->created_at->format('M d, Y') }} &middot; Likes: {{ $tweet->likes_count }}
                        </div>
                        @if ($tweet->user->is(auth()->user()))
                            <div>
                                <a href="{{ route('tweets.edit', $tweet) }}" style="background:#047857;color:#fff;padding:6px 18px;border-radius:6px;text-decoration:none;font-weight:500;font-size:0.95rem;box-shadow:0 1px 4px #0001;cursor:pointer;letter-spacing:1px;">
                                    Edit
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div style="text-align:center;color:#047857;padding:28px;font-style:italic;">This user hasn't tweeted yet.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>