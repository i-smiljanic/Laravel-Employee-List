{{-- ============================================================
     BLADE LAYOUT COMPONENT: app layout
     File location: resources/views/components/layout.blade.php
     Usage: <x-layout> ... </x-layout>
     This is the master layout — every page wraps its content in this.
     ============================================================ --}}

<!DOCTYPE html>
{{-- Declares this as an HTML5 document --}}

<html lang="en">
{{-- lang="en" helps screen readers and search engines identify the page language --}}

<head>

    {{-- DUPLICATE VITE CALL — app.css is loaded TWICE:
         Once here (with app.js bundled together) and again at the bottom of <head>.
         Remove the second @vite call to avoid loading CSS twice,
         which can cause style conflicts and slower page loads. --}}

    {{-- Loads the compiled CSS and JS assets via Laravel Vite.
         Vite handles bundling, minification, and hot-module replacement (HMR)
         during development. In production, it injects fingerprinted asset URLs. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Declares UTF-8 character encoding — supports all international characters --}}
    <meta charset="UTF-8">

    {{-- Makes the page responsive on mobile devices:
         - width=device-width : matches the screen width
         - initial-scale=1.0  : prevents auto-zoom on mobile browsers --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Browser tab title shown in the browser tab and bookmarks --}}
    <title>Employee Network</title>

    {{-- DUPLICATE: This loads app.css a second time — remove this line.
         The first @vite call above already includes app.css --}}
    @vite('resources/css/app.css')

</head>

<body>

    {{-- ============================================================
         FLASH MESSAGE — one-time session notification
         Displayed after successful actions (create, delete, etc.)
         ============================================================ --}}

    {{-- Checks if a 'success' flash message exists in the session.
         Flash messages are set in the controller via:
           return redirect()->route(...)->with('success', 'Employee Created');
         They are automatically removed after being displayed once. --}}
    @if (session('success'))
        {{-- Green-styled notification bar shown at the top of the page.
             - p-4           : 1rem padding on all sides
             - text-center   : horizontally centered text
             - bg-green-50   : very light green background
             - text-green-500: medium green text color
             - font-bold     : bold text for emphasis
             id="flash" can be used by JavaScript to auto-dismiss the message --}}
        <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
            {{ session('success') }}
            {{-- Outputs the flash message text, e.g. "Employee Created" or "Employee Deleted!" --}}
        </div>
    @endif

    {{-- ============================================================
         HEADER — site-wide top navigation bar
         Styled via the 'header' and 'nav' rules in app.css
         ============================================================ --}}
    <header>
        <nav>
            {{-- Site logo/name — styled as h1 with mr-auto in CSS,
                 pushing all nav links to the right side --}}
            <h1>Employee Network</h1>

            {{-- Navigation link to the employee list page (GET /employees) --}}
            <a href="{{ route('employees.index') }}">All Employees</a>

            {{-- Navigation link to the create employee form (GET /employees/create) --}}
            <a href="{{ route('employees.create') }}">Create Employee</a>
        </nav>
    </header>

    {{-- ============================================================
         MAIN CONTENT AREA
         Each page's unique content is injected here via $slot.
         .container class centers content with max-width and padding
         (defined in app.css as max-w-screen-lg mx-auto px-12 py-8)
         ============================================================ --}}
    <main class="container">

        {{-- $slot renders the content passed between <x-layout> ... </x-layout>
             in any Blade view that uses this layout.

             Example in employees/index.blade.php:
               <x-layout>
                 <h2>All Employees</h2>
                 <x-card>...</x-card>
               </x-layout>
             
             Everything between those tags renders here. --}}
        {{ $slot }}

    </main>

</body>
</html>