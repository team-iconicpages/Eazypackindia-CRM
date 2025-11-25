@extends('layouts.dashboard')

@section('title', 'Profile')
@section('page-title', 'Profile')

@section('content')
<div class="space-y-6">
    <div class="p-4 sm:p-8 rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="p-4 sm:p-8 rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="p-4 sm:p-8 rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
