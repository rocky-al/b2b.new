@extends('layouts.app')
@section('content')
    <main class="page_content">
        <section class="hero_section hero_payment_solutions overflow-hidden section_decoratio">
            <canvas class="particles"></canvas>
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <h1 class="hero_title text-white wow fadeInUp" data-wow-delay=".3s">
                            Simplify Finance, Empower Growth. Secure, seamless payment solutions tailored for modern India.
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3">
                        <p class="text-white wow fadeInLeft" data-wow-delay=".4s">
                            In today's fast-paced world, businesses and individuals demand efficient and dependable payment
                            solutions. That's where we come in.
                        </p>
                        <ul class="btns_group unordered_list_block p-0">
                            <li class="wow fadeInLeft" data-wow-delay=".5s">
                                <a class="btn bg-primary text-dark btn-rounded" href="{{ route('front.contact') }}">
                                    <span class="btn_label">Get In Touch</span>
                                    <span class="btn_icon"><svg width="20" height="16" viewBox="0 0 20 16"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M19.7071 8.70711C20.0976 8.31658 20.0976 7.68342 19.7071 7.29289L13.3431 0.928932C12.9526 0.538408 12.3195 0.538408 11.9289 0.928932C11.5384 1.31946 11.5384 1.95262 11.9289 2.34315L17.5858 8L11.9289 13.6569C11.5384 14.0474 11.5384 14.6805 11.9289 15.0711C12.3195 15.4616 12.9526 15.4616 13.3431 15.0711L19.7071 8.70711ZM0 9H19V7H0V9Z"
                                                fill="black" />
                                        </svg></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-3 order-lg-last">
                        <ul class="btns_group unordered_list_block p-0">
                            <li class="wow fadeInRight" data-wow-delay=".4s">
                                <div class="funfact_block left_layout flex-column">
                                    <div class="funfact_icon bg-dark">
                                        <img src="{{ assets_url('front/images/icons', 'icon_medal.svg') }}"
                                            alt="Icon Medal">
                                    </div>
                                    <div class="funfact_content">
                                        <h4 class="funfact_title mb-0 text-uppercase">Our daily achievement</h4>
                                    </div>
                                </div>
                            </li>
                            <li class="wow fadeInRight" data-wow-delay=".5s">
                                <div class="funfact_block">
                                    <div class="funfact_value">
                                        <span class="odometer" data-count="5">0</span>
                                        <span>M+</span>
                                    </div>
                                    <h4 class="funfact_title mb-0">Daily Transactions</h4>
                                </div>
                            </li>
                            <li class="wow" data-wow-delay=".6s">
                                <div class="funfact_block">
                                    <div class="funfact_value">
                                        <span>+</span>
                                        <span class="odometer" data-count="7">0</span>
                                        <span>%</span>
                                    </div>
                                    <h4 class="funfact_title mb-0">Unlimited Daily Cashback</h4>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero_hand_image wow fadeInUp" data-wow-delay=".3s">
                            <img src="{{ assets_url('front/images/hero', 'hero_hand_image_2.png') }}" alt="Hand Image">
                            <div class="hand_image_overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="payment_methods_section mt-5">
            <div class="content_wrapper section_decoration overflow-hidden">
                <div class="container">
                    <div class="heading_block style_2 text-center">
                        <div class="badge text-uppercase text-primary bg-primary-subtle">CORE FEATURES</div>
                        <h2 class="heading_text mb-0">
                            Variety of Synox Payment Methods
                        </h2>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_payment_card.svg') }}"
                                        alt="Payment Card">
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">Visa</h3>
                                    <p>
                                        Providing Convenient & Secure Payment Options for Need.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_face.svg') }}" alt="Payment Card">
                                    <div class="icon_overlay"></div>
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">MasterCard</h3>
                                    <p>
                                        Simplifying Transactions with Facial Recognition.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_visa.svg') }}" alt="Payment Card">
                                    <div class="icon_overlay"></div>
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">Rupay</h3>
                                    <p>
                                        Streamlining Your Purchases with Seamless Transactions.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_pay_24.svg') }}" alt="Payment Card">
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">UPI</h3>
                                    <p>
                                        Your Trusted Partner in Secure and Seamless Transactions.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_google_pay.svg') }}"
                                        alt="Payment Card">
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">NetBanking</h3>
                                    <p>
                                        Enhancing and Efficiency in Your Financial Transactions.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="payment_method_block">
                                <div class="block_icon border-bottom-0">
                                    <img src="{{ assets_url('front/images/icons', 'icon_apple_pay.svg') }}"
                                        alt="Payment Card">
                                </div>
                                <div class="block_content border-top-0">
                                    <h3 class="block_title">Wallet</h3>
                                    <p>
                                        Seamlessly Streamlining Your Financial Transactions.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="decoration_item shape_nate_1">
                    <img src="{{ assets_url('front/images/shapes', 'shape_nate_15.svg') }}" alt="Shape Nate">
                </div>
                <div class="decoration_item shape_nate_2">
                    <img src="{{ assets_url('front/images/shapes', 'shape_nate_15.svg') }}" alt="Shape Nate">
                </div>
                <div class="decoration_item shape_nate_3">
                    <img src="{{ assets_url('front/images/shapes', 'shape_nate_16.svg') }}" alt="Shape Nate">
                </div>
            </div>
        </section>
        <section class="ps_contact_process_section section_space section_decoration">
            <div class="container">
                <div class="heading_block style_2 text-center">
                    <div class="badge text-uppercase text-primary bg-primary-subtle">Connect Process</div>
                    <h2 class="heading_text mb-0">
                        How to Connect Us
                    </h2>
                </div>
                <div class="contact_process_content"
                    style="background-image: url('assets/images/shapes/shape_pattern_3.svg');">
                    <div class="site_logo text-center">
                        <a class="site_link">
                            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" class="logo_tint"
                                alt="Site Logo White">
                        </a>
                    </div>
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-9">
                            <div class="process_line">
                                <img src="{{ assets_url('front/images/shapes', 'process_line_shape_1.webp') }}"
                                    alt="Process Line Shape">
                            </div>
                        </div>
                    </div>
                    <div class="contact_process_step row">
                        <div class="col-lg-4">
                            <div class="iconbox_block icon_left">
                                <div class="block_number">
                                    1
                                </div>
                                <div class="iconbox_content">
                                    <h3 class="iconbox_title mb-0">
                                        Reach out to our team for expert support and tailored solutions.
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="iconbox_block icon_left">
                                <div class="block_number">
                                    2
                                </div>
                                <div class="iconbox_content">
                                    <h3 class="iconbox_title mb-0">
                                        Complete your KYC to ensure secure, compliant, and seamless service access.
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="iconbox_block icon_left">
                                <div class="block_number">
                                    3
                                </div>
                                <div class="iconbox_content">
                                    <h3 class="iconbox_title mb-0">
                                        Initiate transactions effortlessly and enjoy uninterrupted service.
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="decoration_item shape_arrow_1" data-parallax='{"y" : 150, "smoothness": 10}'>
                <img src="{{ assets_url('front/images/shapes', 'shape_arrow_1.webp') }}" alt="Arrow Down">
            </div>
            <div class="decoration_item shape_arrow_2" data-parallax='{"y" : -150, "smoothness": 10}'>
                <img src="{{ assets_url('front/images/shapes', 'shape_arrow_2.webp') }}" alt="Arrow Up">
            </div>
            <div class="decoration_item shape_nate_1">
                <img src="{{ assets_url('front/images/shapes', 'shape_nate_17.svg') }}" alt="Shape Nate">
            </div>
            <div class="decoration_item shape_nate_2">
                <img src="{{ assets_url('front/images/shapes', 'shape_nate_18.svg') }}" alt="Shape Nate">
            </div>
        </section>
        <!-- Contact Process Section - End
                                    ================================================== -->

        <div class="bg-dark">

            <section class="powering_industry_section section_space section_decoration">
                <div class="container">
                    <div class="row align-items-center justify-content-lg-between">
                        <div class="col-lg-6">
                            <div class="heading_block style_2">
                                <div class="badge text-uppercase text-primary bg-primary-subtle">Payment Solution</div>
                                <h2 class="heading_text mb-0">
                                    Powering Every Industry.
                                </h2>
                            </div>
                            <div class="accordion" id="industry_accordion">
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse_one" aria-expanded="true"
                                            aria-controls="collapse_one">
                                            <span class="icon">
                                                <img src="{{ assets_url('front/images/icons', 'icon_box.svg') }}"
                                                    alt="Icon Box">
                                            </span>
                                            BBPS
                                        </button>
                                    </div>
                                    <div id="collapse_one" class="accordion-collapse collapse show"
                                        data-bs-parent="#industry_accordion">
                                        <div class="accordion-body">
                                            <p class="m-0 text-muted">
                                                Enabling seamless and secure bill payments across utilities and services.
                                                Trusted by businesses for fast, hassle-free transactions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse_two"
                                            aria-expanded="false" aria-controls="collapse_two">
                                            <span class="icon">
                                                <img src="{{ assets_url('front/images/icons', 'icon_graduation_cap.svg') }}"
                                                    alt="Icon Graduation Cap">
                                            </span>
                                            Education
                                        </button>
                                    </div>
                                    <div id="collapse_two" class="accordion-collapse collapse"
                                        data-bs-parent="#industry_accordion">
                                        <div class="accordion-body">
                                            <p class="m-0 text-muted">
                                                Simplifying fee payments and financial processes for students and
                                                institutions. Helping education thrive with efficient solutions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse_three"
                                            aria-expanded="false" aria-controls="collapse_three">
                                            <span class="icon">
                                                <img src="{{ assets_url('front/images/icons', 'icon_gadget.svg') }}"
                                                    alt="Icon Gadget">
                                            </span>
                                            Rent
                                        </button>
                                    </div>
                                    <div id="collapse_three" class="accordion-collapse collapse"
                                        data-bs-parent="#industry_accordion">
                                        <div class="accordion-body">
                                            <p class="m-0 text-muted">
                                                Streamlining rent collections with reliable, transparent, and automated
                                                payment systems. Empowering landlords and tenants alike.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse_four"
                                            aria-expanded="false" aria-controls="collapse_four">
                                            <span class="icon">
                                                <img src="{{ assets_url('front/images/icons', 'icon_devices.svg') }}"
                                                    alt="Icon Devices">
                                            </span>
                                            PAAS
                                        </button>
                                    </div>
                                    <div id="collapse_four" class="accordion-collapse collapse"
                                        data-bs-parent="#industry_accordion">
                                        <div class="accordion-body">
                                            <p class="m-0 text-muted">
                                                Delivering smooth payment access and settlement services for diverse
                                                business needs. Your partner for smarter financial workflows.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="powering_industry_image">
                                <img src="{{ assets_url('front/images/about', 'transactions_card_image_2.webp') }}"
                                    alt="Transactions Card image">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="decoration_item shape_nate_1">
                    <img src="{{ assets_url('front/images/shapes', 'shape_nate_19.svg') }}" alt="Shape Nate 19">
                </div>
                <div class="decoration_item shape_arrow_1" data-parallax='{"y" : 150, "smoothness": 10}'>
                    <img src="{{ assets_url('front/images/shapes', 'shape_arrow_1.webp') }}" alt="Arrow Down">
                </div>
            </section>
            <!-- Powering Industry Section - End
                                      ================================================== -->

            <!-- PS Policy Section - Start
                                      ================================================== -->
            <section class="ps_policy_section">
                <div class="content_wrapper section_decoration overflow-hidden bg-secondary">
                    <div class="container">
                        <div class="heading_block style_2 text-center">
                            <div class="badge text-uppercase text-primary bg-primary-subtle">Why Choose Us</div>
                            <h2 class="heading_text mb-0">
                                Elevate Your Payments with Us
                            </h2>
                        </div>

                        <ul
                            class="ps_policy_items process_steps_block text-center unordered_list justify-content-center justify-content-lg-between">
                            <li>
                                <div class="step_block_icon"
                                    style="background-image: url('{{ assets_url('front/images/shapes', 'shape_1.webp') }}');">
                                    <img src="{{ assets_url('front/images/icons', 'icon_browser.svg') }}"
                                        alt="icon Browser">
                                </div>
                                <h3 class="step_block_title">Fast & Secure</h3>
                                <p class="mb-0">
                                    Prioritizing Expediency, Safety in Every Transaction.
                                </p>
                            </li>
                            <li>
                                <div class="step_block_icon"
                                    style="background-image: url('{{ assets_url('front/images/shapes', 'shape_2.webp') }}');">
                                    <img src="{{ assets_url('front/images/icons', 'icon_chat.svg') }}" alt="icon Chat">
                                </div>
                                <h3 class="step_block_title">24/7 Live Support</h3>
                                <p class="mb-0">
                                    24/7 Live Assistance: Support Always Available
                                </p>
                            </li>
                            <li>
                                <div class="step_block_icon"
                                    style="background-image: url('{{ assets_url('front/images/shapes', 'shape_3.webp') }}');">
                                    <img src="{{ assets_url('front/images/icons', 'icon_api.svg') }}" alt="icon API">
                                </div>
                                <h3 class="step_block_title">Reliable refund support</h3>
                                <p class="mb-0">
                                    Tailored API Customized Solutions for You
                                </p>
                            </li>
                            <li>
                                <div class="step_block_icon"
                                    style="background-image: url('{{ assets_url('front/images/shapes', 'shape_2.webp') }}');">
                                    <img src="{{ assets_url('front/images/icons', 'icon_layer.svg') }}" alt="icon Layer">
                                </div>
                                <h3 class="step_block_title">Trusted Business Partner</h3>
                                <p class="mb-0">
                                    Automated Workflow Processes for Efficiency
                                </p>
                            </li>
                        </ul>
                    </div>

                    <div class="decoration_item shape_nate_1">
                        <img src="{{ assets_url('front/images/shapes', 'shape_nate_17.svg') }}" alt="Shape Nate">
                    </div>
                    <div class="decoration_item shape_nate_2">
                        <img src="{{ assets_url('front/images/shapes', 'shape_nate_18.svg') }}" alt="Shape Nate">
                    </div>
                    <div class="decoration_item shape_nate_3">
                        <img src="{{ assets_url('front/images/shapes', 'shape_nate_20.svg') }}" alt="Shape Nate">
                    </div>
                </div>
            </section>
            <!-- PS Policy Section - End
                                      ================================================== -->
        </div>
    </main>
@endsection
