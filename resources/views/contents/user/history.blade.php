
<!-- History  page -->
<x-user.home.landingpage-layout>

    @vite('resources/css/contents/history.css')

    @auth
        <div class="header">
            <h1>Trade History</h1>
            <hr>
        </div>

        <div class="history-container">
            <div class="history">
                @if ($trade_history->isEmpty())
                    <div class="history-message">
                        <p>There's no trade history yet!</p>
                    </div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Trainer</th>
                                <th>Trainer's Pokémon</th>
                                <th>Trader</th>
                                <th>Trader's Pokémon</th>
                                <th>Date Traded</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trade_history as $index => $history)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($history->trainer->avatar == null)
                                            <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $history->trainer->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @else
                                            <img src="{{ asset('storage/' . $history->trainer->avatar) }}" alt="{{ $history->trainer->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @endif()
                                        <p>{{ $history->trainer->username }}</p>
                                    </td>
                                    <td>
                                        <img src="{{ asset($history->trainers_pokemon->pokemon->image) }}" alt="Trainer's Pokémon" style="width: 50px; height: 50px;">
                                        <p>{{ $history->trainers_pokemon->pokemon->pokemon_name }}</p>
                                    </td>
                                    <td>
                                        @if ($history->trader->avatar == null)
                                            <img src="{{ asset('assets/images/icons/Profile-Icon.png') }}" alt="{{ $history->trader->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @else
                                            <img src="{{ asset('storage/' . $history->trader->avatar) }}" alt="{{ $history->trader->username }}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        @endif()
                                        <p>{{ $history->trader->username }}</p>
                                    </td>
                                    <td>
                                        <img src="{{ asset($history->traders_pokemon->pokemon->image) }}" alt="{{ $history->traders_pokemon->pokemon->pokemon_name}}" style="width: 50px; height: 50px; border-radius: 50%;">
                                        <p>{{ $history->traders_pokemon->pokemon->pokemon_name }}</p>
                                    </td>
                                    <td>{{ date('F j, Y g:i A', strtotime($history->date_traded)) }}</td>
                                    <td>
                                        <button class="view-btn" onclick="window.location.href='/history/details/{{ Crypt::encrypt($history->trade_no) }}'">View</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endauth

</x-user.home.landingpage-layout>
