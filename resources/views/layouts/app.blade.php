<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Deadline. — Task & Study Tracker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                        display: ['DM Sans', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    },
                    colors: {
                        paper: '#f9f7f2',
                        ink: '#1c1c1e',
                        muted: '#645f55',
                        line: '#e6e1d7',
                        sage: '#d4e9d7',
                    }
                }
            }
        }
    </script>
    <style>
        html { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        body { background-color: #f9f7f2; color: #1c1c1e; font-family: 'Instrument Sans', sans-serif; }
        button, select { cursor: pointer; }
    </style>
</head>
<body class="min-h-dvh bg-paper text-ink">
    @yield('content')
</body>
</html>