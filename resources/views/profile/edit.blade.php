@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">
            Edit Profile
        </h1>

        <p class="text-slate-500 mt-2">
            Update your personal information and account settings.
        </p>
    </div>

    <!-- Profile Information -->

    <div class="bg-white rounded-3xl shadow-lg p-8 mb-6">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-2 h-8 bg-slate-900 rounded-full"></div>

            <h2 class="text-xl font-bold text-slate-800">
                Profile Information
            </h2>

        </div>

        @include('profile.partials.update-profile-information-form')

    </div>

    <!-- Password -->

    <div class="bg-white rounded-3xl shadow-lg p-8 mb-6">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-2 h-8 bg-blue-600 rounded-full"></div>

            <h2 class="text-xl font-bold text-slate-800">
                Change Password
            </h2>

        </div>

        @include('profile.partials.update-password-form')

    </div>

    <!-- Delete Account -->

    <div class="bg-white rounded-3xl shadow-lg p-8 border border-red-200">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-2 h-8 bg-red-500 rounded-full"></div>

            <h2 class="text-xl font-bold text-red-600">
                Delete Account
            </h2>

        </div>

        @include('profile.partials.delete-user-form')

    </div>

</div>

@endsection