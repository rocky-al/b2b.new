@extends('layouts.app')
@section('content')
    <main class="page_content">
        <section class="contact_section section_space hero_payment_solutions">
            <canvas class="particles"></canvas>
            <canvas class="particles"></canvas>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="comment_form p-lg-5">
                            <div class="grid">
                                <a href="{{ route('front.fetch-bill') }}">
                                    <div class="card">
                                        <h3>Bill Pay</h3>
                                        <p>Pay all your bills securely and instantly in one place.</p>
                                    </div>
                                </a>

                                <div class="card">
                                    <h3>Rent Payment</h3>
                                    <p>Pay your monthly rent easily with secure payment options.</p>
                                </div>

                                <div class="card">
                                    <h3>Vendor Payment</h3>
                                    <p>Make payments to vendors and suppliers quickly and securely.</p>
                                </div>

                                <div class="card">
                                    <h3>Finance Services</h3>
                                    <p>Manage loans, EMIs, and other financial services payments.</p>
                                </div>

                                <div class="card">
                                    <h3>Government Services</h3>
                                    <p>Pay taxes, fees, and other government service charges online.</p>
                                </div>

                                <div class="card">
                                    <h3>Travel Services</h3>
                                    <p>Book flights, hotels, and pay for travel-related services.</p>
                                </div>

                                <div class="card">
                                    <h3>Banking & Payments</h3>
                                    <p>Transfer money, pay credit cards, and manage banking services.</p>
                                </div>

                                <div class="card">
                                    <h3>Fund Transfer</h3>
                                    <p>Transfer funds between accounts quickly and securely.</p>
                                </div>

                                <div class="card">
                                    <h3>Other Financial Services</h3>
                                    <p>Insurance premiums, mutual funds, fixed deposits, and investment services.</p>
                                </div>
                            </div>

                            <div class="buttons">
                                <a href="{{ route('front.complaint') }}" class="btn btn-info">Raise Complaint</a>
                                <a href="{{ route('front.transaction') }}" class="btn btn-warning">Transactions</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <br>
@endsection
