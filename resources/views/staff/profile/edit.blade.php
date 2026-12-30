@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="__('Profile')" />

    <div class="space-y-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            @include('staff.profile.partials.update-profile-information-form')
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            @include('staff.profile.partials.update-password-form')
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            @include('staff.profile.partials.delete-user-form')
        </section>
    </div>
@endsection
