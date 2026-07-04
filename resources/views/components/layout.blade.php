@props(
['title' => 'Default Title']
/*
anything passed to component and not defined explicitly in the $props is
considered as an attribute
can be accessed using $attributes variable (which is an instance of Illuminate\View\ComponentAttributeBag
*/
)

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::after {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #333;
            color: #fff;
            padding: 1rem;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 1rem;
        }

        .card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        .max-w-7xl {
            max-width: 80rem;
            margin: 0 auto;
        }

        main {
            padding: 2rem;
        }
    </style>
</head>

<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
        <a href="/ideas">Ideas</a>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>

</html>