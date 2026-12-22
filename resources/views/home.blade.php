<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <title>URL Shortener</title>
</head>
<body>
<div class="container">
    <h1>URL Shortener</h1>
    <form action="{{ route('make') }}" method="POST">
        @csrf
        <input type="text" id="urlInput" name="url" placeholder="Enter the URL to shorten" value="{{ old('url') }}">
        <button id="Shorten">Shorten</button>
    </form>
    <div id="result">
        @error('url')
            <p>{{ $message }}</p>
        @enderror
        @if (session('short_url'))
            <p>Shortened URL: <span id="shortUrl"><a href="{{ session('short_url') }}">{{ session('short_url') }}</a></span></p>
        @endif
    </div>
</div>
</body>
</html>
