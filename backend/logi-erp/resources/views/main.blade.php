<!DOCTYPE html>
<html>

<head>
    <title>Welcome to Tik Truck</title>
    <meta name="description" content="Tik Truck is a platform for booking trucks on demand.">
    <meta name="keywords" content="Trucking App, Trucking Platform, Trucking System">
    <meta name="author" content="Dash and Dots">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&family=Roboto+Mono:wght@500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.lineicons.com/5.1/line/lineicons.css" />
    <link rel="stylesheet" href="https://cdn.lineicons.com/5.1/solid/lineicons-solid.css" />
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/4.0.0/uicons-brands/css/uicons-brands.css'>
    <link rel='stylesheet'
        href='https://cdn-uicons.flaticon.com/4.0.0/uicons-thin-straight/css/uicons-thin-straight.css'>
    <link rel="stylesheet" href="{{ asset('styles/css/colors.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/css/styles.css') }}">
</head>

<body>
    @include('partials.header')
    <div class="erp-shell">
        @include('partials.sidebar')
        <main class="erp-content" role="main">
            @yield('content')
            @include('partials.footer')
        </main>
    </div>
    <script>
        (function () {
            var toggle = document.getElementById('erp-sidebar-toggle');
            var shell = document.querySelector('.erp-shell');
            if (!toggle || !shell) return;

            function setState(hidden) {
                shell.classList.toggle('is-sidebar-hidden', hidden);
                toggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                toggle.setAttribute('aria-label', hidden ? 'Open navigation menu' : 'Close navigation menu');
            }

            toggle.addEventListener('click', function () {
                setState(!shell.classList.contains('is-sidebar-hidden'));
            });
        })();
        (function () {
            var triggers = document.querySelectorAll('.erp-sidebar__accordion-trigger');
            if (!triggers.length) return;

            function closeAll() {
                triggers.forEach(function (btn) {
                    var panel = document.getElementById(btn.getAttribute('aria-controls') || '');
                    btn.setAttribute('aria-expanded', 'false');
                    btn.classList.remove('is-open');
                    if (panel) panel.hidden = true;
                });
            }

            triggers.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var wasOpen = btn.getAttribute('aria-expanded') === 'true';
                    var panel = document.getElementById(btn.getAttribute('aria-controls') || '');
                    closeAll();
                    if (!wasOpen && panel) {
                        btn.setAttribute('aria-expanded', 'true');
                        btn.classList.add('is-open');
                        panel.hidden = false;
                    }
                });
            });
        })();
    </script>
</body>

</html>