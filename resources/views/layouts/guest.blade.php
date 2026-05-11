<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praedixia - Disease Early Warning</title>
    @vite('resources/css/app.css')
    @livewireStyles
    <style>
        .bg-primary {
            background-color: #ff5757;
        }
        .bg-primary-dark {
            background-color: #e04e4e;
        }
        .text-primary {
            color: #ff5757;
        }
        .border-primary {
            border-color: #ff5757;
        }
        .ring-primary {
            --tw-ring-color: #ff5757;
        }
        .focus\:ring-primary:focus {
            --tw-ring-color: #ff5757;
        }
        .focus\:border-primary:focus {
            border-color: #ff5757;
        }
    </style>
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
</html>
