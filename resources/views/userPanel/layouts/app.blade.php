<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title Meta -->
    <meta charset="utf-8" />
    <title>{{ FIRM_NAME }} @if (isset($title) && !empty($title))
            | {{ $title }}
        @endif
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ assets_url('images', 'favicon.ico') }}" />

    <!-- Google Font Family link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">

    <!-- Vendor css -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('userPanel/css', 'vendor.min.css') }}" />

    <!-- Icons css -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('userPanel/css', 'icons.min.css') }}" />

    <!-- App css -->
    <link rel="stylesheet" type="text/css" href="{{ assets_url('userPanel/css', 'style.css') }}" />

    <!-- Theme Config js -->
    <script src="{{ assets_url('userPanel/js', 'config.js') }}"></script>
</head>

<body>

    <!-- START Wrapper -->
    <div class="app-wrapper">

        @include('userPanel.includes.header')
        @include('userPanel.includes.sidebar')
        <div class="page-content hero_payment_solutions">
            @yield('content')
            @include('userPanel.includes.footer')
        </div>

    </div>
    <!-- END Wrapper -->

    <!-- Vendor Javascript -->
    <script src="{{ assets_url('userPanel/js', 'vendor.min.js') }}"></script>

    <!-- App Javascript -->
    <script src="{{ assets_url('userPanel/js', 'app.js') }}"></script>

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

    {{-- sorting --}}
    <script>
        document.querySelectorAll("#sortableTable th").forEach((th, index) => {
            th.addEventListener("click", function() {
                const table = th.closest("table");
                const tbody = table.querySelector("tbody");
                const rows = Array.from(tbody.querySelectorAll("tr"));
                const isAsc = !th.classList.contains("sort-asc");

                // Clear existing sort classes
                table.querySelectorAll("th").forEach(thEl => thEl.classList.remove("sort-asc",
                    "sort-desc"));

                rows.sort((a, b) => {
                    let aText = a.children[index].innerText.trim();
                    let bText = b.children[index].innerText.trim();

                    // Check if numbers
                    if (!isNaN(aText) && !isNaN(bText)) {
                        return isAsc ? aText - bText : bText - aText;
                    }
                    return isAsc ?
                        aText.localeCompare(bText) :
                        bText.localeCompare(aText);
                });

                rows.forEach(row => tbody.appendChild(row));
                th.classList.add(isAsc ? "sort-asc" : "sort-desc");
            });
        });
    </script>
    @yield('scripts')

</body>

</html>
