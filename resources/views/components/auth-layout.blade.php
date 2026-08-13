<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Login - SIG Kuliner Tuban</title> --}}
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#FFB800', 
                        primaryHover: '#E6A600',
                        darkBg: '#121212', 
                        cardBg: '#1E1E1E', 
                        darkerBg: '#0A0A0A'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    {{ $slot }}
</body>
</html>