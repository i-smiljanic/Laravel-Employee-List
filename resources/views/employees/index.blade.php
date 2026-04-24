{{-- ============================================================
     VIEW: employees/index.blade.php
     Route: GET /employees  →  EmployeeController@index
     Purpose: Displays a paginated list of all employees,
              each rendered as a card with a link to their detail page.
     ============================================================ --}}

<x-layout>

    {{-- Page heading — styled by h2 rules in app.css (text-xl font-bold my-4) --}}
    <h2>Currently Available Employees</h2>

    {{-- Unordered list container for all employee cards.
         Styled by the 'ul' rule in app.css (my-10 = 2.5rem vertical margin).
         list-style is reset by Tailwind's Preflight base styles. --}}
    <ul>

        {{-- Loop through the paginated $employees collection.
             $employees is passed from EmployeeController@index:
               Employee::with('education')->orderBy('created_at', 'desc')->paginate(10)
             Each iteration gives one Employee model instance. --}}
        @foreach ($employees as $employee)

            {{-- Each card is wrapped in a <li> for semantic list structure --}}
            <li>

                {{-- Renders the reusable <x-card> Blade component.
                     
                     href="{{ route('employees.show', $employee->id) }}"
                       → Passed via $attributes to the <a> tag inside the card.
                       → Generates the URL for this employee's detail page,
                         e.g. /employees/5
                     
                     :highlight="$employee['skill'] > 70"
                       → The colon prefix : means this is a dynamic PHP expression,
                         not a plain string.
                       → Evaluates whether the employee's skill score exceeds 70.
                       → If true  → card gets the .highlight class (red left border)
                       → If false → card renders without the highlight
                       → Identifies high-skill employees visually at a glance --}}
                <x-card
                    href="{{ route('employees.show', $employee->id) }}"
                    :highlight="$employee['skill'] > 70"
                >

                    {{-- This content becomes $slot inside the card component.
                         Rendered on the LEFT side of the card (flex layout),
                         with the "View Details" button pushed to the RIGHT. --}}
                    <div>
                        {{-- Employee's full name as the card heading --}}
                        <h3>{{ $employee->name }}</h3>

                        {{-- Education name accessed via the eager-loaded relationship.
                             Works because the controller used Employee::with('education'),
                             so no additional database query is made here per card.
                             e.g. "Bachelor's Degree" or "University of Banja Luka" --}}
                        <p>{{ $employee->education->name }}</p>
                    </div>

                </x-card>

            </li>

        @endforeach

    </ul>

    {{-- Renders Laravel's built-in pagination links (Previous / 1 2 3 / Next).
         Only visible when there are more than 10 employees (paginate(10) in controller).
         
         The pagination view is automatically styled by Tailwind if the
         AppServiceProvider boots Paginator::useTailwind(), OR if the
         @source directive in app.css scans the pagination Blade templates —
         which it does:
           @source '../../vendor/laravel/framework/src/Illuminate/Pagination/...' --}}
    {{ $employees->links() }}

</x-layout>