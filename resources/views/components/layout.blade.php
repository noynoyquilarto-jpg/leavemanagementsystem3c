<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RexUI - Experience Design Redefined</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            /* The Neomorphic Sweet Spot */
            --bg-color: #e0e5ec;
            --accent-color-start: #6d5dfc;
            --accent-color-end: #8abdff;
            
            /* Shadows */
            --nm-flat-soft: 9px 9px 16px rgb(163, 177, 198, 0.6), 
                           -9px -9px 16px rgba(255, 255, 255, 0.5);
            --nm-inset-soft: inset 6px 6px 12px #b8b9be, 
                            inset -6px -6px 12px #ffffff;
        }

        body {
            background-color: var(--bg-color);
            color: #4a5568;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Neomorphic Utility Classes */
        .neumorphic-flat {
            background: var(--bg-color);
            box-shadow: var(--nm-flat-soft);
            transition: all 0.3s ease;
        }

        .neumorphic-inset {
            background: var(--bg-color);
            box-shadow: var(--nm-inset-soft);
        }

        .neumorphic-pressed:active {
            box-shadow: var(--nm-inset-soft);
            transform: scale(0.98);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--accent-color-start), var(--accent-color-end));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 12px 12px 20px rgb(163, 177, 198, 0.7), 
                       -12px -12px 20px rgba(255, 255, 255, 0.6);
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

    <header>
        <h1>laravel 11 Apps</h1>
    </header>
    <main>
        {{$slot}}
</main>
</body>    

</html>