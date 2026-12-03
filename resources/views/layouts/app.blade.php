<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pahina Books') · Pahina Books</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        beige: {
                            50:  '#fffdf9',
                            100: '#f7f1e6',
                            200: '#ebe0ce',
                            300: '#dac7a9',
                            400: '#bfa074',
                        },
                        cocoa: {
                            500: '#8f5f3c',
                            600: '#6f462a',
                            700: '#54331d',
                            900: '#2d1c11',
                        },
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans:  ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-beige-100 text-cocoa-900 font-sans min-h-screen flex flex-col">
    <header class="bg-beige-50 border-b border-beige-200 sticky top-0 z-20">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('products.index') }}" class="flex items-center gap-2.5">
                <span class="text-xl">📖</span>
                <span class="font-serif text-2xl font-extrabold tracking-tight text-cocoa-900">Pahina Books</span>
            </a>

            <div class="flex items-center gap-1.5 text-sm font-semibold">
                <a href="{{ route('products.index') }}"
                   class="px-3.5 py-2 rounded-xl {{ request()->routeIs('products.index') ? 'bg-beige-200 text-cocoa-900' : 'text-cocoa-700 hover:bg-beige-200/60' }}">
                    Shop
                </a>
                <a href="{{ route('products.manage') }}"
                   class="px-3.5 py-2 rounded-xl {{ request()->routeIs('products.manage') ? 'bg-beige-200 text-cocoa-900' : 'text-cocoa-700 hover:bg-beige-200/60' }}">
                    Manage
                </a>
                <a href="{{ route('products.create') }}"
                   class="ml-1 px-4 py-2 rounded-xl bg-cocoa-600 hover:bg-cocoa-700 text-beige-50">
                    + Add Book
                </a>
            </div>
        </nav>
    </header>

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex-1">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-[#ebf2e0] border border-[#c3d6a6] text-[#394b21] text-sm font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-beige-200 bg-beige-50 py-6 text-center text-xs text-cocoa-700/75">
        © {{ date('Y') }} Pahina Books · Every page, a new story.
    </footer>
</body>
</html>