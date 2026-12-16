<link rel="preload" href="{{ asset('fonts/plus-jakarta-sans/latin-wght.woff2') }}" as="font" type="font/woff2" crossorigin>
<style>
    @font-face {
        font-family: 'Plus Jakarta Sans';
        src: url("{{ asset('fonts/plus-jakarta-sans/latin-wght.woff2') }}") format('woff2');
        font-style: normal;
        font-weight: 200 800;
        font-display: swap;
    }
    :root {
        --app-font: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }
    body, body.font-sans, .font-sans { font-family: var(--app-font); }
</style>
