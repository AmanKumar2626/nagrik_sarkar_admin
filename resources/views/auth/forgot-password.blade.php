@extends('layouts/blankLayout')

@section('title', 'Forgot Password Basic - Pages')

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Forgot Password -->
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mb-6">

                            <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>

                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-1">Forgot Password? </h4>
                    <p class="mb-6">Enter your email and we'll send you instructions to reset your password</p>
                       <x-auth-session-status class="mb-4" :status="session('status')" />

                         <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                        <div class="mb-6">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                            <x-primary-button>
                                {{ __('Email Password Reset Link') }}
                            </x-primary-button>
                    </form>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="d-flex ">
                            <i class="icon-base bx bx-chevron-left me-1"></i>
                            Back to login
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Forgot Password -->
        </div>
    </div>
</div>
@endsection
