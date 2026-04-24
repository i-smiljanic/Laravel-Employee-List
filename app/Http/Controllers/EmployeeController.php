<?php

// Declares this file belongs to the App\Http\Controllers namespace (MVC structure)
namespace App\Http\Controllers;

// Imports the Employee Eloquent model for database operations
use App\Models\Employee;

// Imports the Education Eloquent model (used for dropdown in create form)
use App\Models\Education;

// Imports Laravel's Request class to handle HTTP input data
use Illuminate\Http\Request;

// EmployeeController handles all HTTP actions related to employees
// It extends the base Controller class provided by Laravel
class EmployeeController extends Controller
{
    /**
     * INDEX - List all employees
     * Route: GET /employees
     */
    public function index() {
        // Eager-load the related 'education' model to avoid N+1 query problem,
        // order by newest first, and paginate results (10 per page)
        $employees = Employee::with('education')->orderBy('created_at', 'desc')->paginate(10);

        // Pass the paginated employee list to the 'employees.index' Blade view
        return view('employees.index', ["employees" => $employees]);
    }

    /**
     * SHOW - Display a single employee
     * Route: GET /employees/{id}
     */
    public function show($id) {
        // Find the employee by ID with their related education record.
        // findOrFail() automatically returns a 404 error if the record doesn't exist
        $employee = Employee::with('education')->findOrFail($id);

        // Pass the single employee object to the 'employees.show' Blade view
        return view('employees.show', ["employee" => $employee]);
    }

    /**
     * CREATE - Show the form to create a new employee
     * Route: GET /employees/create
     */
    public function create() {
        // Fetch all education levels from the database (used to populate a dropdown)
        $educations = Education::all();

        // Pass education options to the 'employees.create' Blade view (form page)
        return view('employees.create', ["educations" => $educations]);
    }

    /**
     * STORE - Save a new employee to the database
     * Route: POST /employees
     */
    public function store(Request $request) {
        // Validate incoming form data before saving:
        // - name: required text, max 255 characters
        // - skill: required integer between 0 and 100 (e.g. skill score %)
        // - bio: required text, between 20 and 1000 characters
        // - education_id: required foreign key (exists:education,id check is commented out)
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'skill'        => 'required|integer|min:0|max:100',
            'bio'          => 'required|string|min:20|max:1000',
            'education_id' => 'required',  // Note: '|exists:education,id' is commented out — consider enabling it
        ]);

        // Mass-assign the validated data to create a new Employee record in the DB
        Employee::create($validated);

        // Redirect to the employee list with a one-time success flash message
        return redirect()->route('employees.index')->with('success', 'Employee Created');
    }

    /**
     * DESTROY - Delete an employee from the database
     * Route: DELETE /employees/{id}
     */
    public function destroy($id) {
        // Find the employee by ID — returns 404 automatically if not found
        $employee = Employee::findOrFail($id);

        // Permanently delete the employee record from the database
        $employee->delete();

        // Redirect back to the employee list with a success flash message
        return redirect()->route('employees.index')->with('success', 'Employee Deleted!');
    }
}