<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>{{ FIRM_NAME }} @if (isset($title) && !empty($title))
            | {{ $title }}
        @endif
    </title>
    <link rel="shortcut icon" href="{{ assets_url('images', 'favicon.ico') }}" />

    <!-- Fraimwork - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'bootstrap.min.css') }}">

    <!-- Icon - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'fontawesome.css') }}">

    <!-- Animation - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'animate.min.css') }}">

    <!-- Carousel - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'swiper-bundle.min.css') }}">

    <!-- Video & Image Popup - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'magnific-popup.min.css') }}">

    <!-- Counter - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'odometer.min.css') }}">

    <!-- Custom - CSS Include -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('front/css', 'style.css?v=3.5') }}">

</head>


<body class="payment_solutions">
    <div class="page_wrapper">

        <!-- Back To Top - Start -->
        <div class="backtotop">
            <a href="#" class="scroll">
                <i class="fa-solid fa-arrow-up"></i>
            </a>
        </div>

        @include('includes.header')
        @yield('content')
        @if (isset($isLogin) && $isLogin == 1)
            {{-- @include('includes.login-footer') --}}
        @else
            @include('includes.footer')
        @endif

    </div>

    <!-- Fraimwork - Jquery Include -->
    <script src="{{ assets_url('front/js', 'jquery.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'popper.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'bootstrap.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'bootstrap-dropdown-ml-hack.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'swiper-bundle.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'parallaxie.js') }}"></script>
    <script src="{{ assets_url('front/js', 'parallax-scroll.js') }}"></script>
    <script src="{{ assets_url('front/js', 'wow.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'magnific-popup.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'appear.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'odometer.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'ticker.min.js') }}"></script>
    <script src="{{ assets_url('front/js', 'main.js') }}"></script>

    <script>
        const canvas = document.querySelector('.particles');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        let particlesArray = [];
        const numberOfParticles = 50;

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 5 + 1;
                this.speedX = Math.random() * 1 - 0.5;
                this.speedY = Math.random() * 1 - 0.5;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                if (this.x > canvas.width || this.x < 0) this.speedX *= -1;
                if (this.y > canvas.height || this.y < 0) this.speedY *= -1;
            }

            draw() {
                ctx.fillStyle = 'rgba(255, 255, 255, 0.5)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function init() {
            for (let i = 0; i < numberOfParticles; i++) {
                particlesArray.push(new Particle());
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particlesArray.length; i++) {
                particlesArray[i].update();
                particlesArray[i].draw();
            }
            requestAnimationFrame(animate);
        }

        init();
        animate();

        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>

    @yield('scripts')

</body>

</html>
