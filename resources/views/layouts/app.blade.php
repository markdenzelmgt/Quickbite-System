<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QuickBite Website</title>
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    
    <!-- Auth Page CSS -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
    
    <!-- Additional page-specific CSS -->
    @stack('styles')
    
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/4d37930b61.js" crossorigin="anonymous"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght,YOPQ@100..900,300&display=swap" rel="stylesheet">
</head>

<body>

    @yield('content')

    <!-- JS -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
