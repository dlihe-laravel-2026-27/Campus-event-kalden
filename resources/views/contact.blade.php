<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Campus Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Campus Events</a>
            {{-- One div holds both links, so they stay together on the right. gap-3 puts space between them. --}}
            <div class="d-flex gap-3">
                <a class="text-white" href="{{ route('about') }}">About</a>
                <a class="text-white" href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <h1>Contact us</h1>
        <p class="lead text-muted mb-4">A question about an event, or want your club on Campus Events? Get in touch.</p>
    </main>
</body>
</html>