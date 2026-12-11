<svg class="{{ $size ?? 'w-10 h-10' }} shrink-0 drop-shadow-sm" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Istana Frozen Food">
    <defs>
        <linearGradient id="if-dot-{{ $variant ?? 'default' }}" x1="19" y1="21" x2="35" y2="37" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#22D3EE"/>
            <stop offset="55%" stop-color="#38BDF8"/>
            <stop offset="100%" stop-color="#8B5CF6"/>
        </linearGradient>
        <linearGradient id="if-bar-{{ $variant ?? 'default' }}" x1="52" y1="46" x2="73" y2="56" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#0EA5E9"/>
            <stop offset="100%" stop-color="#8B5CF6"/>
        </linearGradient>
        <linearGradient id="if-stem-{{ $variant ?? 'default' }}" x1="20" y1="42" x2="62" y2="85" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#22D3EE"/>
            <stop offset="45%" stop-color="#38BDF8"/>
            <stop offset="78%" stop-color="#6366F1"/>
            <stop offset="100%" stop-color="#8B5CF6"/>
        </linearGradient>
        <linearGradient id="if-arch-{{ $variant ?? 'default' }}" x1="46" y1="16" x2="82" y2="38" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#22D3EE"/>
            <stop offset="50%" stop-color="#3B82F6"/>
            <stop offset="100%" stop-color="#8B5CF6"/>
        </linearGradient>
        <linearGradient id="if-fold-{{ $variant ?? 'default' }}" x1="44" y1="54" x2="58" y2="82" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#0284C7"/>
            <stop offset="100%" stop-color="#6D28D9"/>
        </linearGradient>
    </defs>

    <!-- Titik huruf i -->
    <circle cx="27" cy="29" r="7.5" fill="url(#if-dot-{{ $variant ?? 'default' }})"/>

    <!-- Palang horizontal huruf f -->
    <path d="M53 46H71C72.1 46 73 46.9 73 48V55C73 56.1 72.1 57 71 57H53V46Z" fill="url(#if-bar-{{ $variant ?? 'default' }})"/>

    <!-- Batang bawah U (i menyatu ke f) -->
    <path d="M21 43C21 41.9 21.9 41 23 41H32C33.1 41 34 41.9 34 43V62C34 67.5 37.8 71.5 42.5 71.5C47.2 71.5 51 67.5 51 62V35C51 35 58 32 58 40V62C58 74.5 50.8 84 40 84C29.2 84 21 74.5 21 62V43Z" fill="url(#if-stem-{{ $variant ?? 'default' }})"/>

    <!-- Aksen lipatan pita di lengkungan kanan -->
    <path d="M46 69C49.2 67.2 51 63.8 51 59V42L58 40V62C58 68.5 54.5 74.5 49 78.2C47.6 75 46.7 72 46 69Z" fill="url(#if-fold-{{ $variant ?? 'default' }})" opacity="0.55"/>

    <!-- Lengkungan atas huruf f -->
    <path d="M46 62V33C46 21.5 54.5 14 65.5 14C75.5 14 82 20.5 82 29.5C82 30.6 81.1 31.5 80 31.5H70C68.9 31.5 68 30.6 68 29.5C68 26.2 66.2 24.5 63.5 24.5C60.2 24.5 58 27.2 58 32V62C58 62 51 66 46 62Z" fill="url(#if-arch-{{ $variant ?? 'default' }})"/>
</svg>
