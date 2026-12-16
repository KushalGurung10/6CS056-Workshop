<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            // Laravel route model binding automatically finds
            // the student using the ID in the URL. ex: /students/5    5=$student
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!'); // ->with() stores a temporary success message.
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }


    // private means only methods inside this class
    // can call this method.
    private function rules($student = null): array // = null means its default value is null// : array means this method must return an array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'name')->ignore($student?->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],

            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ];
    }


    // data is the method name.
    // Request receives information from the browser.
    // This method returns student records in JSON format.
    public function data(Request $request)
    {
        // Get the search term
        $search = $request->input('search'); // Example URL:
        // /students/data?search=Kushal

        // Get the requested page
        $page = $request->input('page', 1); // ?page=2 gives page 2.
        // If no page is provided, it uses page 1 default.

        // Students per page max no.
        $perPage = 10;

        // Create a Student query
        $query = Student::query();
        // Creates a database query using the Student model.
        // It prepares the query but does not retrieve records yet.

        // Apply search condition
        if ($search) {
            // if checks whether a search term exists.
            //
            // where() adds a condition to the database query.

            // 'name' is the database column.
            $query->where('name', 'like', "%{$search}%");

            // 'like' is an SQL operator for partial matching.

            // "%{$search}%" searches for the entered word anywhere
            // inside the student's name
        }

        // Get total number of students
        $total = $query->count();
        // count() counts all records matching the search condition.
        // It counts before pagination.

        // Apply pagination in ascending ID order
        $students = $query
            ->orderBy('id', 'asc') // Sorts student records by ID from smallest to largest.
            ->skip(($page - 1) * $perPage) // Skips records from previous pages. // Page 1:
            // (1 - 1) * 10 = 0
            ->take($perPage)
            ->get();
        // get() Executes the query and retrieves the matching records.
        //
        // $students stores the retrieved student records.

        // Calculate last page
        $lastPage = max(1, ceil($total / $perPage)); //ceil rounds up to next whole no. 2.5 -> 3

        // Return JSON response
        return response()->json([
            'students' => $students, // Sends the retrieved student records
            'current_page' => (int) $page,   // Sends the current page number.
            // (int) converts the value into an integer.
            'last_page' => $lastPage, // Sends the total number of pages.
        ]);
    }
}

/*
==========================================================
             COMPLETE CODE EXPLANATION
==========================================================

1. PHP OPENING

<?php

// Tells the server that PHP code starts here.
// Everything after it is interpreted as PHP code.


2. NAMESPACE

namespace App\Http\Controllers;

// A namespace is like a folder address (path address) for
// your PHP class.
// It tells PHP that this class belongs to the
// App\Http\Controllers namespace.
// Laravel uses this to locate your controller.


3. IMPORTING CLASSES

use App\Models\Student;

// The use keyword imports classes so we can use their
// short names.
// Student is the model that communicates with the
// students database table.

use Illuminate\Http\Request;

// Imports the Request class.
// Request contains information sent by the browser to Laravel.
// Example:
// $request->input('name');
// Retrieves the name submitted through a form.

use Illuminate\Validation\Rule;

// Imports the Rule class.
// Rule helps us create validation conditions.
// Example: Checking whether an email is unique.


4. CREATING THE CONTROLLER

class StudentController extends Controller

// class creates a class (blueprint).
// StudentController is the name of our class.
// extends Controller means StudentController inherits
// features from Laravel's main Controller class.


5. INDEX METHOD

public function index()
{
    return view('student.list');
}

// public means other parts of the application can
// access this method.
// function declares a method.
// index is the method name.
// () means no parameters are required.
// return sends a result back.
// view() loads a Blade webpage.
// 'student.list' means:
// resources/views/student/list.blade.php
//
// Main purpose: Displays the student list page.


6. CREATE METHOD

public function create()
{
    return view('student.create');
}

// create() opens the form for creating a new student.
// return sends the result back.
// view() loads a Blade webpage.
// 'student.create' means:
// resources/views/student/create.blade.php
//
// Main purpose: Displays the create student form.


7. STORE METHOD

public function store(Request $request)

// public means the method can be accessed externally.
// function declares a method.
// store is the method name.
// Request tells Laravel that this method receives
// a Request object.
// $request stores the submitted form information.
//
// Example submitted information:
// name = Kushal
// email = kushal@gmail.com

$student = Student::create(
    $request->validate($this->rules())
);

// $student is a variable that stores the newly
// created student object.
//
// Student::create() inserts a new student into
// the database.
//
// :: is the scope resolution operator.
// It accesses a static method.
//
// $request->validate() checks the submitted data
// against validation rules.
//
// $this refers to the current StudentController object.
//
// $this->rules() calls the rules() method inside
// this controller.
//
// If validation succeeds, validated data is returned.
// If validation fails, Laravel redirects back with errors.
//
// redirect() creates a redirect response.
//
// ->route('students.index') sends the user to the
// student list page using its named route.
//
// ->with() stores a temporary session message.
//
// {$student->name} inserts the student's name
// into the message.
//
// Example output:
// Student Kushal created successfully!
//
// Main purpose: Validates and saves a new student.


8. SHOW METHOD

public function show(Student $student)

// public means accessible from outside the class.
// function declares a method.
// show is the method name.
// Student $student receives a Student model object.
//
// Laravel route model binding automatically finds
// the student using the ID in the URL.
//
// Example URL:
// /students/5
//
// Laravel finds student ID 5 and passes it into
// the $student variable.

return view('student.detail', [
    'student' => $student,
]);

// view() loads the student detail Blade page.
//
// [] creates an array.
// 'student' is the array key.
// $student is the value.
//
// => connects a key with its value.
//
// Passes the student object to the Blade page.
//
// Inside Blade:
// {{ $student->name }}
// Displays the student's name.
//
// Main purpose: Displays one student's details.


9. EDIT METHOD

public function edit(Student $student)

// Receives the existing student using route model binding.
// Laravel finds the student using the ID in the URL.

return view('student.edit', [
    'student' => $student,
]);

// Loads resources/views/student/edit.blade.php.
//
// Passes the existing student's information to the
// edit form.
//
// The form can display existing information.
//
// Main purpose: Opens the edit student form.


10. UPDATE METHOD

public function update(Request $request, Student $student)

// Request $request receives the new submitted information.
// Student $student represents the existing student.
//
// $student->update() updates the existing database record.
//
// $request->validate() checks the new submitted information.
//
// $this->rules($student) calls the validation method
// and passes the existing student.
//
// Passing the student allows validation to ignore
// the current student's ID when checking unique values.
//
// redirect() creates a redirect response.
//
// ->route('students.show', $student)
// Redirects to the detail page of the updated student.
//
// ->with() stores a temporary success message.
//
// Main purpose: Validates and updates an existing student.


11. DESTROY METHOD

public function destroy(Student $student)

// Receives the student that needs to be deleted.
// Laravel finds the student using route model binding.

$student->delete();

// delete() removes the selected student record
// from the database.

return redirect()
    ->route('students.index')
    ->with('success', 'Student deleted successfully!');

// redirect() redirects the user.
// route('students.index') returns to the student list.
// with() stores a temporary success message.
//
// Main purpose: Deletes a student.


12. RULES METHOD

private function rules($student = null): array

// private means only methods inside this class
// can call this method.
// function declares a method.
// rules is the method name.
// $student is an optional parameter.
// = null means its default value is null.
// : array means this method must return an array.
//
// This method contains validation rules.
//
// When creating:
// $this->rules()
//
// No existing student is passed.
//
// When updating:
// $this->rules($student)
//
// The existing student is passed.


return [

    'name' => [

        'required',

        // Name cannot be empty.

        'string',

        // Name must be text.

        'max:255',

        // Name cannot contain more than 255 characters.

        Rule::unique('students', 'name')->ignore($student?->id),

        // unique() checks whether the name already exists
        // in the students table.
        //
        // ignore() ignores the current student's ID
        // when updating.
        //
        // ?-> is the null-safe operator.
        // If $student exists, it accesses its ID.
        // If $student is null, it returns null.
    ],

    'email' => [

        'required',

        // Email cannot be empty.

        'email',

        // Email must have a valid email format.

        'max:255',

        // Email cannot contain more than 255 characters.

        Rule::unique('students', 'email')->ignore($student?->id),

        // Checks that the email is unique in the students table.
        // Ignores the current student's ID when updating.
    ],

    'phone' => 'nullable|string|max:20',

    // nullable means phone is optional.
    // string means it must be text.
    // max:20 means maximum 20 characters.

    'address' => 'nullable|string',

    // Address is optional.
    // If entered, it must be text.

    'date_of_birth' => 'nullable|date',

    // Date of birth is optional.
    // If entered, it must be a valid date.
];


// Main purpose:
// Checks whether student information is valid
// before creating or updating a student.


13. DATA METHOD

public function data(Request $request)

// data is the method name.
// Request receives information from the browser.
// This method returns student records in JSON format.


$search = $request->input('search');

// input() retrieves a value from the request.
//
// Example URL:
// /students/data?search=Kushal
//
// $search = "Kushal"


$page = $request->input('page', 1);

// Gets the requested page number.
// 1 is the default value.
//
// Example:
// ?page=2 gives page 2.
// If no page is provided, it uses page 1.


$perPage = 10;

// Sets the maximum number of students per page.
// Each page displays 10 students.


$query = Student::query();

// Creates a database query using the Student model.
// It prepares the query but does not retrieve records yet.


if ($search) {

    $query->where('name', 'like', "%{$search}%");

}

// if checks whether a search term exists.
//
// where() adds a condition to the database query.
//
// 'name' is the database column.
//
// 'like' is an SQL operator for partial matching.
//
// "%{$search}%" searches for the entered word anywhere
// inside the student's name.
//
// Example:
// Searching Kushal can match:
// Kushal Gurung
// Kushal Thapa


$total = $query->count();

// count() counts all records matching the search condition.
// It counts before pagination.
//
// Example:
// If 25 students match, $total = 25.


$students = $query
    ->orderBy('id', 'asc')
    ->skip(($page - 1) * $perPage)
    ->take($perPage)
    ->get();

// orderBy('id', 'asc')
// Sorts student records by ID from smallest to largest.
//
// skip()
// Skips records from previous pages.
//
// Formula:
// (page - 1) * students per page
//
// Page 1:
// (1 - 1) * 10 = 0
//
// Page 2:
// (2 - 1) * 10 = 10
//
// Page 3:
// (3 - 1) * 10 = 20
//
// take($perPage)
// Retrieves a maximum of 10 records.
//
// get()
// Executes the query and retrieves the matching records.
//
// $students stores the retrieved student records.


$lastPage = max(1, ceil($total / $perPage));

// $total / $perPage calculates the number of pages.
//
// ceil() rounds UP to the next whole number.
//
// Example:
// 25 / 10 = 2.5
// ceil(2.5) = 3
//
// max(1, ...) ensures the result is at least 1.
//
// Example:
// max(1, 0) = 1


return response()->json([

    'students' => $students,

    // Sends the retrieved student records.

    'current_page' => (int) $page,

    // Sends the current page number.
    // (int) converts the value into an integer.

    'last_page' => $lastPage,

    // Sends the total number of pages.

]);

// response() creates a response.
// json() converts the response into JSON format.
//
// JSON allows JavaScript to receive and use
// information from Laravel.
//
// Main purpose:
// Searches students, applies pagination,
// and returns the results as JSON.


==========================================================
             END OF EXPLANATION
==========================================================

*/