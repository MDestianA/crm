@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Edit User')" />
    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h3 class="mb-1 text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Edit User') }}</h3>
        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">{{ __('Update the user information below.') }}</p>
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('pages.users.partials.form', ['user' => $user, 'submitLabel' => __('Save User')])
        </form>
    </div>
@endsection
