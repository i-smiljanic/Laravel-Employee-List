{{-- ============================================================
     VIEW: employees/create.blade.php
     Route: GET /employees/create  →  EmployeeController@create
     Purpose: Form to create a new employee record
     Wraps content in the shared app layout (header, nav, footer)
     ============================================================ --}}

<x-layout>

  {{-- Form submits via POST to the 'employees.store' named route (/employees).
       method="POST" is required — HTML forms only support GET and POST natively.
       Laravel's controller handles the store() method on this route. --}}
  <form action="{{ route('employees.store') }}" method="POST">

      {{-- @csrf generates a hidden input field with a CSRF token:
           <input type="hidden" name="_token" value="randomtoken...">
           Laravel validates this token on every POST/PUT/DELETE request
           to protect against Cross-Site Request Forgery attacks.
           Without this, Laravel will return a 419 "Page Expired" error. --}}
      @csrf

      {{-- Page heading for the form --}}
      <h2>Create a New Employee</h2>


      {{-- ========================================================
           FIELD 1: Employee Name
           ======================================================== --}}

      {{-- for="name" links this label to the input with id="name",
           improving accessibility and click-to-focus behavior --}}
      <label for="name">Employee Name:</label>

      <input
        type="text"
        id="name"
        name="name"                     {{-- 'name' key sent in POST request body --}}
        value="{{ old('name') }}"       {{-- old() repopulates the field with the previously
                                             typed value if validation fails, so the user
                                             doesn't have to retype everything --}}
        required                        {{-- HTML5 browser-level validation — prevents
                                             empty submission before hitting the server --}}
      >


      {{-- ========================================================
           FIELD 2: Employee Skill Score
           ======================================================== --}}

      <label for="skill">Employee Skill (0-100):</label>

      <input
        type="number"                   {{-- Numeric keyboard on mobile, spinner arrows on desktop --}}
        id="skill"
        name="skill"
        value="{{ old('skill') }}"      {{-- Repopulates the skill value on validation failure --}}
        required
      >


      {{-- ========================================================
           FIELD 3: Employee Biography
           ======================================================== --}}

      <label for="bio">Biography:</label>

      {{-- Textarea does not use a value="" attribute like inputs.
           Instead, content goes BETWEEN the opening and closing tags.
           old('bio') repopulates the textarea content on validation failure.
           rows="5" sets the visible height of the textarea to 5 lines. --}}
      <textarea
        rows="5"
        id="bio"
        name="bio"
        required
      >{{ old('bio') }}</textarea>
      {{-- No whitespace between >{{ old('bio') }}</textarea> is intentional —
           any whitespace here would appear as leading/trailing spaces in the field --}}


      {{-- ========================================================
           FIELD 4: Education Dropdown (Foreign Key)
           ======================================================== --}}

      <label for="education_id">Education:</label>

      {{-- Dropdown select for education_id foreign key.
           The $educations variable is passed from EmployeeController@create:
             $educations = Education::all(); --}}
      <select id="education_id" name="education_id" required>

        {{-- Default placeholder option — disabled so it can't be reselected,
             selected so it appears first before the user picks a real value --}}
        <option value="" disabled selected>Select education</option>

        {{-- Loop through all Education records from the database
             and render each as a selectable option --}}
        @foreach($educations as $education)
            <option
              value="{{ $education->id }}"   {{-- The value submitted in the POST request --}}

              {{-- Re-selects the previously chosen education if validation fails.
                   Compares the education's id to the old submitted value.
                   Uses == (loose comparison) to handle string/int type mismatch
                   between old() (string) and $education->id (integer) --}}
              {{ $education->id == old('education_id') ? 'selected' : '' }}
            >
                {{ $education->name }}       {{-- The visible label shown in the dropdown --}}
            </option>
        @endforeach

      </select>


      {{-- Submit button — uses the shared .btn class from app.css
           mt-4 adds 1rem top margin to space it away from the select above --}}
      <button type="submit" class="btn mt-4">Create Employee</button>


      {{-- ========================================================
           VALIDATION ERROR MESSAGES
           Displayed below the submit button when server-side
           validation in EmployeeController@store fails.
           ======================================================== --}}

      {{-- $errors is automatically available in all Blade views.
           $errors->any() returns true if any validation errors exist. --}}
      @if ($errors->any())

        {{-- Lists all validation errors as a styled unordered list.
             px-4 py-2 : horizontal and vertical padding
             'br-red-100' is NOT a valid Tailwind class — should be 'bg-red-100'
                for a light red background behind the error list --}}
        <ul class="px-4 py-2 br-red-100">

          {{-- $errors->all() returns a flat array of all error message strings.
               Each error is displayed as a red list item.
               e.g. "The name field is required."
                    "The skill must be between 0 and 100." --}}
          @foreach ($errors->all() as $error)
            <li class="my-2 text-red-500">{{ $error }}</li>
          @endforeach

        </ul>

      @endif

  </form>

</x-layout>