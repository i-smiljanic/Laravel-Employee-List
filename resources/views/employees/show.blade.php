{{-- ============================================================
     VIEW: employees/show.blade.php
     Route: GET /employees/{id}  →  EmployeeController@show
     Purpose: Displays full profile details of a single employee,
              including their bio, skill score, education info,
              and a delete button.
     ============================================================ --}}

<x-layout>

    {{-- Page heading — displays the employee's full name.
         Styled by h2 rules in app.css (text-xl font-bold my-4).
         Note: spaces around $employee->name are harmless but unnecessary —
         {{ $employee->name }} is cleaner without the extra whitespace. --}}
    <h2> {{ $employee->name }} </h2>


    {{-- ============================================================
         EMPLOYEE PROFILE CARD
         Gray background panel showing skill score and biography.
         - bg-gray-200 : light gray background
         - p-4         : 1rem padding on all sides
         - rounded     : slightly rounded corners
         ============================================================ --}}
    <div class="bg-gray-200 p-4 rounded">

        {{-- Skill score displayed as a labeled line.
             Value is an integer 0–100 as stored in the database. --}}
        <p><strong>Skill level:</strong> {{ $employee->skill }}</p>

        {{-- Bio label on its own line, followed by the full bio text below --}}
        <p><strong>About me:</strong></p>

        {{-- Full biography text — can be up to 1000 characters
             as enforced by the controller validation rule --}}
        <p>{{ $employee->bio }}</p>

    </div>


    {{-- ============================================================
         EDUCATION INFORMATION PANEL
         Displays the related Education record for this employee,
         accessed via the eager-loaded belongsTo relationship.
         - border-2        : 2px border width
         - border-dashed   : dashed border style for visual distinction
         - bg-white        : white background inside the dashed border
         - px-4 pb-4       : horizontal padding + bottom padding
         - my-4            : 1rem vertical margin (top and bottom)
         - rounded         : slightly rounded corners
         ============================================================ --}}
    {{-- Education info --}}
    <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">

        {{-- Section heading for the education block --}}
        <h3>Education Information</h3>

        {{-- Education institution name from the related Education model.
             Works via: $employee->education->name
             Possible because the controller used Employee::with('education'),
             so no extra DB query is fired here. --}}
        <p><strong>Education:</strong>{{ $employee->education->name }}</p>

        {{-- Physical location of the education institution
             e.g. "Banja Luka", "Sarajevo" --}}
        <p><strong>Location:</strong>{{ $employee->education->location }}</p>

        {{-- Description label on its own line, full description text below --}}
        <p><strong>About Education:</strong></p>

        {{-- Full description of the education program/institution --}}
        <p>{{ $employee->education->description }}</p>

    </div>


    {{-- ============================================================
         DELETE EMPLOYEE FORM
         HTML forms only support GET and POST, so Laravel's @method('DELETE')
         spoofs a DELETE HTTP request by injecting a hidden _method field.
         ============================================================ --}}
    <form action="{{ route('employees.destroy', $employee) }}" method="POST">
    {{-- route('employees.destroy', $employee) passes the full $employee model —
         Laravel automatically extracts the id from it (route model binding).
         Generates: /employees/5 --}}

        {{-- CSRF protection token — required on all POST forms.
             Prevents Cross-Site Request Forgery attacks.
             Generates: <input type="hidden" name="_token" value="..."> --}}
        @csrf

        {{-- Method spoofing — tells Laravel to treat this POST request as DELETE.
             Generates: <input type="hidden" name="_method" value="DELETE">
             Laravel reads this hidden field and routes to EmployeeController@destroy --}}
        @method('DELETE')

        {{-- Delete button — uses the shared .btn class (rounded, gray, red on hover).
             my-4 adds 1rem vertical margin to space it from the education panel above.
             Clicking this submits the form and permanently deletes the employee. --}}
        <button type="submit" class="btn my-4">Delete Employee</button>

    </form>

</x-layout>