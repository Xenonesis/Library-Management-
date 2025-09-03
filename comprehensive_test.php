<?php

// Base URL
$base_url = 'http://127.0.0.1:8000/api';

// Step 1: Login
echo "Step 1: Logging in...\n";
$login_data = [
    'email' => 'librarian@example.com',
    'password' => 'password123'
];

$login_options = [
    'http' => [
        'header' => "Content-Type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($login_data)
    ]
];

$login_context = stream_context_create($login_options);
$login_result = file_get_contents($base_url . '/login', false, $login_context);

if ($login_result === FALSE) {
    echo "Error occurred while logging in\n";
    exit(1);
}

$login_response = json_decode($login_result, true);
$token = $login_response['token'];
echo "Login successful. Token: " . substr($token, 0, 20) . "...\n\n";

// Set up headers with the token
$headers = "Content-Type: application/json\r\nAuthorization: Bearer $token\r\n";

// Step 2: Add a new student
echo "Step 2: Adding a new student...\n";
$student_data = [
    'name' => 'John Doe',
    'email' => 'john.doe@example.com',
    'student_id' => 'STU001',
    'phone' => '+1234567890'
];

$student_options = [
    'http' => [
        'header' => $headers,
        'method' => 'POST',
        'content' => json_encode($student_data)
    ]
];

$student_context = stream_context_create($student_options);
$student_result = file_get_contents($base_url . '/students', false, $student_context);

if ($student_result === FALSE) {
    echo "Error occurred while adding student\n";
    exit(1);
}

$student_response = json_decode($student_result, true);
$student_id = $student_response['id'];
echo "Student added successfully. Student ID: $student_id\n\n";

// Step 3: Add a new book
echo "Step 3: Adding a new book...\n";
$book_data = [
    'title' => 'The Great Gatsby',
    'author' => 'F. Scott Fitzgerald',
    'isbn' => '9780743273565',
    'published_year' => 1925,
    'available_copies' => 5
];

$book_options = [
    'http' => [
        'header' => $headers,
        'method' => 'POST',
        'content' => json_encode($book_data)
    ]
];

$book_context = stream_context_create($book_options);
$book_result = file_get_contents($base_url . '/books', false, $book_context);

if ($book_result === FALSE) {
    echo "Error occurred while adding book\n";
    exit(1);
}

$book_response = json_decode($book_result, true);
$book_id = $book_response['id'];
echo "Book added successfully. Book ID: $book_id\n\n";

// Step 4: List all books
echo "Step 4: Listing all books...\n";
$list_options = [
    'http' => [
        'header' => $headers,
        'method' => 'GET'
    ]
];

$list_context = stream_context_create($list_options);
$list_result = file_get_contents($base_url . '/books', false, $list_context);

if ($list_result === FALSE) {
    echo "Error occurred while listing books\n";
    exit(1);
}

$list_response = json_decode($list_result, true);
echo "Books retrieved successfully. Total books: " . count($list_response) . "\n\n";

// Step 5: Assign book to student
echo "Step 5: Assigning book to student...\n";
$assign_data = [
    'book_id' => $book_id,
    'student_id' => $student_id,
    'assigned_date' => date('Y-m-d'),
    'due_date' => date('Y-m-d', strtotime('+30 days'))
];

$assign_options = [
    'http' => [
        'header' => $headers,
        'method' => 'POST',
        'content' => json_encode($assign_data)
    ]
];

$assign_context = stream_context_create($assign_options);
$assign_result = file_get_contents($base_url . '/assign-book', false, $assign_context);

if ($assign_result === FALSE) {
    echo "Error occurred while assigning book\n";
    exit(1);
}

$assign_response = json_decode($assign_result, true);
echo "Book assigned successfully. Assignment ID: " . $assign_response['id'] . "\n\n";

// Step 6: Return book from student
echo "Step 6: Returning book from student...\n";
$return_data = [
    'book_id' => $book_id,
    'student_id' => $student_id
];

$return_options = [
    'http' => [
        'header' => $headers,
        'method' => 'POST',
        'content' => json_encode($return_data)
    ]
];

$return_context = stream_context_create($return_options);
$return_result = file_get_contents($base_url . '/return-book', false, $return_context);

if ($return_result === FALSE) {
    echo "Error occurred while returning book\n";
    exit(1);
}

$return_response = json_decode($return_result, true);
echo "Book returned successfully. Returned date: " . $return_response['returned_date'] . "\n\n";

// Step 7: Logout
echo "Step 7: Logging out...\n";
$logout_options = [
    'http' => [
        'header' => $headers,
        'method' => 'POST'
    ]
];

$logout_context = stream_context_create($logout_options);
$logout_result = file_get_contents($base_url . '/logout', false, $logout_context);

if ($logout_result === FALSE) {
    echo "Error occurred while logging out\n";
    exit(1);
}

echo "Logout successful.\n\n";

echo "All tests completed successfully!\n";
