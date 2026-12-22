<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <meta name="description" content="Paste a long link, get a short one.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main>
    <h1>URL <span>Shortener</span></h1>
    <p class="lead">Paste a long link, get a short one.</p>

    <form action="{{ route('links.store') }}" method="POST">
        @csrf
        <label for="urlInput">Long URL</label>
        <div class="field">
            <input type="text" inputmode="url" id="urlInput" name="url" placeholder="https://example.com/long-link" value="{{ old('url') }}" autocomplete="off" spellcheck="false" @error('url') aria-invalid="true" aria-describedby="urlError" @enderror>
            <button>Shorten</button>
        </div>
        @error('url')
            <p id="urlError" class="error" role="alert">{{ $message }}</p>
        @enderror
    </form>

    @if (session('short_url'))
        <section class="result" role="status">
            <span>Your short link</span>
            <a href="{{ session('short_url') }}">{{ session('short_url') }}</a>
            <button type="button" id="copy">Copy</button>
        </section>
    @endif
</main>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
