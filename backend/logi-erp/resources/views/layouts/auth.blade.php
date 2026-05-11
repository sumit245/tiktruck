<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'Trucker ERP Login')</title>
    <meta charset="utf-8">
    <meta name="description" content="Trucker ERP secure login portal.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&family=Roboto+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.lineicons.com/5.1/line/lineicons.css" />
    <link rel="stylesheet" href="https://cdn.lineicons.com/5.1/solid/lineicons-solid.css" />
    <link rel="stylesheet" href="{{ asset('styles/css/colors.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/css/styles.css') }}">
    <link rel='stylesheet'
        href='https://cdn-uicons.flaticon.com/4.0.0/uicons-thin-straight/css/uicons-thin-straight.css'>
</head>

<body class="tt-auth-body">
    @yield('content')
</body>

</html>