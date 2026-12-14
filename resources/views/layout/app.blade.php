
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #111214;
            color: #eeeeee;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }
    </style>

</head>

<body>

    @yield('content')

</body>

</html>
