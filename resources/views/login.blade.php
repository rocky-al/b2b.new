@extends('layouts.app')
@section('content')
    <!-- Main Body - Start
              ================================================== -->
    <main class="page_content">
        <!-- Hero Section - Start
                ================================================== -->
        <section class="hero_section hero_payment_solutions">
            <canvas class="particles"></canvas>
            <canvas class="particles"></canvas>
            <div class="login-container">
                <div class="login-card">
                    <img src="{{ assets_url('front/images/logo/my', 'KF-finallogo-02.png') }}" alt="Site Logo White"
                        style="height: 150px;">
                    <h2>Login to {{ FIRM_NAME }}</h2>
                    <form id="login-form">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Enter your email" required>
                        <label for="password">Password</label>
                        <input type="password" id="password" placeholder="Enter your password" required>
                        {{-- <button type="button" onclick="handleLogin()">Sign In</button> --}}
                       <a href="{{ route('front.dashboard') }}"> <button type="button" onclick="handleLogin()">Sign In</button></a>

                    </form>
                </div>
            </div>
            <div class="login-footer">
                © {{ date('Y') }} {{ strtoupper(FIRM_NAME) }} PVT. LTD. - ALL RIGHTS RESERVED.
            </div>
        </section>
    </main>
@endsection
