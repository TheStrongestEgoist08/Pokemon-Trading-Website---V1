<x-user.home.landingpage-layout>

    @vite([
        'resources/css/contents/home.css',
    ])

    @auth
        <div class="header">
            <h1>Leaderboards</h1>
            <hr>
        </div>

        <div class="content_container">
            @if ($users->isEmpty())

            @else
                <div class="user_ranking_container">
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Avatar</th>
                                <th>Username</th>
                                <th>Trade Count</th>
                                <th>Trade Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr @if (Auth::id() === $user->user_id) class="highlight" @endif>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if ($user->avatar == null)
                                            <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $user->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @else
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @endif()
                                    </td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->trade_count }}</td>
                                    <td>{{ $user->trade_points }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endauth
</x-user.home.landingpage-layout>
