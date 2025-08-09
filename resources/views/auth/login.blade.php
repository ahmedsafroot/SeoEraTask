@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header', __('adminlte::adminlte.login_message'))

@section('auth_body')
    <form action="{{ route('login') }}" method="post">
    @csrf

    <!-- Email Field -->
        <div class="form-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('adminlte::adminlte.email') }}" value="{{ old('email') }}" autofocus>
            @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Field -->
        <div class="form-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('adminlte::adminlte.password') }}">
            @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">{{ __('adminlte::adminlte.sign_in') }}</button>
    </form>
@stop

@section('auth_footer')
    <!-- Removed Forgot Password and Register links -->
@stop
