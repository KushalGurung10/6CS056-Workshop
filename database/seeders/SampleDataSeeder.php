<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get the admin user
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $admin = User::firstOrFail();
        }

        // 20 Students
        $students = [
            ['name' => 'Aarav Sharma', 'email' => 'aarav@gmail.com', 'phone' => '9800000001'],
            ['name' => 'Sita Gurung', 'email' => 'sita@gmail.com', 'phone' => '9800000002'],
            ['name' => 'Rohan Thapa', 'email' => 'rohan@gmail.com', 'phone' => '9800000003'],
            ['name' => 'Priya Rai', 'email' => 'priya@gmail.com', 'phone' => '9800000004'],
            ['name' => 'Anish Karki', 'email' => 'anish@gmail.com', 'phone' => '9800000005'],
            ['name' => 'Nisha Lama', 'email' => 'nisha@gmail.com', 'phone' => '9800000006'],
            ['name' => 'Bikash Tamang', 'email' => 'bikash@gmail.com', 'phone' => '9800000007'],
            ['name' => 'Riya Shrestha', 'email' => 'riya@gmail.com', 'phone' => '9800000008'],
            ['name' => 'Suman KC', 'email' => 'suman@gmail.com', 'phone' => '9800000009'],
            ['name' => 'Asha Magar', 'email' => 'asha@gmail.com', 'phone' => '9800000010'],
            ['name' => 'Kiran Basnet', 'email' => 'kiran@gmail.com', 'phone' => '9800000011'],
            ['name' => 'Manisha Adhikari', 'email' => 'manisha@gmail.com', 'phone' => '9800000012'],
            ['name' => 'Dipesh Bhandari', 'email' => 'dipesh@gmail.com', 'phone' => '9800000013'],
            ['name' => 'Sabina Poudel', 'email' => 'sabina@gmail.com', 'phone' => '9800000014'],
            ['name' => 'Prakash Gurung', 'email' => 'prakash@gmail.com', 'phone' => '9800000015'],
            ['name' => 'Sunita Thapa', 'email' => 'sunita@gmail.com', 'phone' => '9800000016'],
            ['name' => 'Nabin Rai', 'email' => 'nabin@gmail.com', 'phone' => '9800000017'],
            ['name' => 'Alisha Shahi', 'email' => 'alisha@gmail.com', 'phone' => '9800000018'],
            ['name' => 'Sagar KC', 'email' => 'sagar@gmail.com', 'phone' => '9800000019'],
            ['name' => 'Puja Lama', 'email' => 'puja@gmail.com', 'phone' => '9800000020'],
        ];

        foreach ($students as $student) {
            DB::table('students')->updateOrInsert(
                ['email' => $student['email']],
                $student
            );
        }

        // 20 Courses
        $courses = [
            ['name' => 'Web Development', 'description' => 'Learn HTML, CSS, JavaScript and web development.', 'duration' => 12, 'fee' => 25000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Python Programming', 'description' => 'Learn Python programming from the beginning.', 'duration' => 10, 'fee' => 20000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Java Programming', 'description' => 'Learn Java and object oriented programming.', 'duration' => 12, 'fee' => 28000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Laravel Development', 'description' => 'Build web applications using Laravel.', 'duration' => 8, 'fee' => 22000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Database Management', 'description' => 'Learn SQL and database management.', 'duration' => 8, 'fee' => 18000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'React Development', 'description' => 'Learn React for building user interfaces.', 'duration' => 10, 'fee' => 25000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'PHP Programming', 'description' => 'Learn PHP for server side development.', 'duration' => 8, 'fee' => 18000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'C Programming', 'description' => 'Learn the basics of C programming.', 'duration' => 8, 'fee' => 15000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'C++ Programming', 'description' => 'Learn C++ and object oriented concepts.', 'duration' => 10, 'fee' => 20000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Android Development', 'description' => 'Learn to create Android applications.', 'duration' => 12, 'fee' => 30000, 'difficulty' => 'Hard', 'is_active' => true],
            ['name' => 'Flutter Development', 'description' => 'Build mobile apps using Flutter.', 'duration' => 10, 'fee' => 27000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'UI UX Design', 'description' => 'Learn user interface and user experience design.', 'duration' => 6, 'fee' => 16000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Graphic Design', 'description' => 'Learn graphic design and visual communication.', 'duration' => 8, 'fee' => 18000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Cyber Security', 'description' => 'Learn the basics of computer and network security.', 'duration' => 12, 'fee' => 32000, 'difficulty' => 'Hard', 'is_active' => true],
            ['name' => 'Data Science', 'description' => 'Learn data analysis and data science concepts.', 'duration' => 14, 'fee' => 35000, 'difficulty' => 'Hard', 'is_active' => true],
            ['name' => 'Machine Learning', 'description' => 'Learn machine learning fundamentals.', 'duration' => 14, 'fee' => 38000, 'difficulty' => 'Hard', 'is_active' => true],
            ['name' => 'Networking', 'description' => 'Learn computer networking fundamentals.', 'duration' => 8, 'fee' => 19000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Computer Fundamentals', 'description' => 'Learn basic computer skills and concepts.', 'duration' => 6, 'fee' => 12000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Node.js Development', 'description' => 'Learn backend development using Node.js.', 'duration' => 10, 'fee' => 24000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Software Testing', 'description' => 'Learn software testing and quality assurance.', 'duration' => 8, 'fee' => 20000, 'difficulty' => 'Medium', 'is_active' => true],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->updateOrInsert(
                ['name' => $course['name']],
                array_merge($course, ['user_id' => $admin->id])
            );
        }
    }
}
