{{-- ============================================================
     VIEW: welcome.blade.php (or resources/views/welcome.blade.php)
     Route: GET /  →  typically a closure or WelcomeController in web.php
     Purpose: Landing/home page — welcomes the user and links
              them to the employee listing page.
     ============================================================ --}}

<!DOCTYPE html>
{{-- Declares this as an HTML5 document --}}

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
{{-- This second <html> tag dynamically sets the language from Laravel's app locale.
     app()->getLocale() returns the locale set in config/app.php, e.g. "en" or "en_US".
     str_replace('_', '-') converts "en_US" → "en-US" to match the HTML standard.
     This is the CORRECT version — keep this one and remove the plain lang="en" above. --}}
<head>
    <meta charset="UTF-8">

    {{-- Makes the page responsive on mobile:
         - width=device-width : viewport matches the device screen width
         - initial-scale=1.0  : no automatic zoom on mobile browsers --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Browser tab title --}}
    <title>Employees List</title>

    {{-- Loads the compiled CSS via Laravel Vite.
         Injects the fingerprinted app.css URL in production,
         or the hot-reload dev server URL during development. --}}
    @vite('resources/css/app.css')

{{-- Closing </head> tag — ends the document head section --}}
</head>

<body class="text-center px-8 py-12">
{{-- Body styling applied via Tailwind utility classes:
     - text-center : centers all inline/text content horizontally
     - px-8        : 2rem horizontal padding (left and right)
     - py-12       : 3rem vertical padding (top and bottom) --}}

    {{-- Main welcome heading — styled by h1 rules in app.css
         (text-2xl font-bold text-red-500) --}}
    <h1>Welcome to the Employees List</h1>

    {{-- Short instruction text guiding the user to the next action.--}}
    <p>Click the button below to view the list of employees</p>

    {{-- Navigation link styled as a button using the shared .btn class.
         - href="/employees"  : hardcoded URL to the employee list page
                                consider using {{ route('employees.index') }}
                                instead so the link never breaks if the URL changes
         - mt-4               : 1rem top margin to space it from the paragraph above
         - inline-block        : required because <a> is inline by default —
                                without this, mt-4 and other spacing utilities
                                won't apply correctly --}}
    <a href="/employees" class="btn mt-4 inline-block">Find employees</a>

</body>
</html>