@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="flex">
    <!-- Sidebar -->
    @include('layouts.pelanggan-sidebar')

    <!-- Main Content -->
    <div class="flex-1 p-8 bg-gray-100">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profile</h1>
            <p class="text-gray-600 mt-2">Kelola informasi akun dan keamanan Anda</p>
        </div>

        <!-- Update Profile Information -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Informasi Profil</h2>
            </div>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Ubah Password</h2>
            </div>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Hapus Akun</h2>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
