@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Create Contact')" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h3 class="mb-1 text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Create Contact') }}</h3>
        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">{{ __('Enter the contact information below.') }}</p>

        <form method="POST" action="{{ route('karyawan.contacts.store') }}">
            @csrf
            @include('pages.contacts.partials.form')
        </form>
    </div>
@endsection
