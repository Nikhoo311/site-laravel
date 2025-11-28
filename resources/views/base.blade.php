<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>@yield('title')</title>
</head>
<body>
    <div class="container">
        @if (session('success'))
            <div style="background-color:#a3e4d7; border: 1px solid #16a085; width:100%;">
                <p style="margin-left:15px;">{{session("success")}}</p>
            </div>
        @endif
        @yield('content')
    </div>
</body>
</html>