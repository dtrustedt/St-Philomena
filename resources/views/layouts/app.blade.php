<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'St. Philomena Catholic Hospital' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">St. Philomena</a>
    </div>
</nav>
<main class="container py-4">@yield('content')</main>
<footer class="bg-light py-4 border-top">
    <div class="container small">
        <div>Founded 1941 · 23 Dawson Road, Benin City</div>
        <div class="mt-2 d-flex gap-3">
            <a href="https://ng.linkedin.com/company/spchbenin">LinkedIn</a>
            <a href="https://www.instagram.com/explore/locations/826014150/st-philomena-catholic-hospital-dawson-rd-benin-city-edo-state/?hl=en">Instagram</a>
            <a href="https://www.facebook.com/stphilomenacatholichospitalbenincity/">Facebook</a>
        </div>
    </div>
</footer>
</body>
</html>
