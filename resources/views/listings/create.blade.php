<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Listing — Pak Rentals</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
<div class="pr-mesh-bg" aria-hidden="true"></div>
<div class="pr-grid-lines" aria-hidden="true"></div>

@livewire('navigation-menu')

<div class="relative z-10" style="max-width:720px;margin:0 auto;padding:3rem 1.5rem">
    <div class="mb-8 pr-fade-up">
        <a href="{{ route('dashboard') }}"
           style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.82rem;color:var(--pr-muted);text-decoration:none;margin-bottom:1.25rem;transition:color 0.2s"
           onmouseover="this.style.color='var(--pr-text)'" onmouseout="this.style.color='var(--pr-muted)'">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Dashboard
        </a>
        <h1 class="pr-section-title">Create a <span class="pr-gradient-text">New Listing</span></h1>
        <p style="color:var(--pr-muted);font-size:0.88rem;margin-top:0.35rem">
            Fill in the details and start earning from your items.
        </p>
    </div>

    <livewire:listings.create-listing-wizard />
</div>

@livewireScripts
</body>
</html>
