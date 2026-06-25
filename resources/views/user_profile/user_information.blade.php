@extends('layouts.app')

@section('content')

<section class="profile">
    <div class="container-fluid">
        <div class="row py-5">
            <div class="col-md-4">
                <div class="text-center">
                    @if ($account->profile_picture_url)
                        <img class="rounded rounded-circle profile-picture" src="{{ $account->profile_picture_url }}" alt="{{ $account->username }}">
                    @endif
                    <h4 class="text-monospace text-center pt-3">{{ $account->full_name ?: $account->username }}</h4>
                    <p class="text-center">&#64;{{ $account->username }}</p>

                    <ul class="text-center py-3 list-unstyled">
                        <li class="py-2">
                            <span>Followers: <strong>{{ $account->followers()->count() }}</strong></span>
                        </li>
                    </ul>

                    @auth
                        @if ($following)
                            <span class="badge bg-secondary">You follow this user{{ $muted ? ' · muted' : '' }}</span>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
