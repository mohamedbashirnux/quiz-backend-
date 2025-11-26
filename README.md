# Quiz Management System

A PHP-based backend API for managing quizzes in schools. Handles admins, teachers, students, and quiz operations.

## Features

- **Admin Panel**: Manage teachers, students, classes, and subjects
- **Teacher Portal**: Create quizzes, add questions, view student results
- **Student Portal**: Take quizzes, submit answers, get instant scoring
- **Role-based Authentication**: Separate login for admins, teachers, and students

## Tech Stack

- PHP 7+
- MySQL
- REST API with JSON responses
- CORS enabled for frontend integration

## Database Setup

1. Create a MySQL database named `Quiz`
2. Import the database schema:
   ```bash
   mysql -u root -p Quiz < quiz.sql
   ```
   Or use phpMyAdmin to import `quiz.sql`
3. Update credentials in `connection/conn.php` if needed:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "Quiz";
   ```

### Database Structure
- `admins` - Admin accounts
- `teachers` - Teacher accounts
- `students` - Student accounts
- `classes` - Class/grade levels
- `subjects` - Subjects per class
- `allocate_teacher_subject` - Teacher-subject assignments
- `quizzes` - Quiz metadata
- `questions` - Quiz questions
- `options` - Multiple choice options
- `student_answers` - Student submissions and scores

## API Endpoints

### Admin
- `POST /Admin/login_admin.php` - Admin login
- `GET /Admin/show_teacher.php` - List teachers
- `POST /Admin/add_teacher.php` - Add teacher
- `GET /Admin/show_student.php` - List students
- `POST /Admin/add_student.php` - Add student
- `GET /Admin/show_classes.php` - List classes
- `GET /Admin/show_subjects.php` - List subjects

### Teacher
- `POST /teacher/teacher_login.php` - Teacher login
- `POST /teacher/assign_quizzes.php` - Create quiz
- `POST /teacher/add_question.php` - Add questions to quiz
- `GET /teacher/get_teacher_quizzes.php` - View created quizzes
- `GET /teacher/get_student_quiz_result.php` - View student results

### Student
- `POST /Student/login-student.php` - Student login
- `POST /Student/get_questions_quiz.php` - Get quizzes by class or submit answers

## Usage

1. Place files in your web server directory (e.g., `htdocs` or `www`)
2. Start Apache and MySQL
3. Access via `http://localhost/your-folder-name/`
4. Use Postman or your frontend to call the APIs

## Security Notes

- Passwords are hashed using `password_verify()`
- Prepared statements prevent SQL injection
- CORS headers allow cross-origin requests

## License

Open source - feel free to use and modify
