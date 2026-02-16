<?php
include('dbconfig.php'); 

$candidates = [
    [
        'student_id' => 'RU0987/16',
        'fname' => 'Bety',
        'lname' => 'Solomon',
        'department' => 'Software Engineering',
        'year' => 2,
        'description' => 'I aim to improve student engagement and bring innovation',
        'imagename' => 'candidate.jpg',
        'imagedata' => '../uploads/candidates/candidate.jpg'
    ],
    [
        'student_id' => 'RU0988/16',
        'fname' => 'Bona',
        'lname' => 'Tesfaye',
        'department' => 'Computer Science',
        'year' => 2,
        'description' => 'My goal is to create a stronger sense of community',
        'imagename' => 'candidate.jpg',
        'imagedata' => '../uploads/candidates/candidate.jpg'
    ],
    [
        'student_id' => 'RU0989/16',
        'fname' => 'Meti',
        'lname' => 'Wada',
        'department' => 'Electrical Engineering',
        'year' => 3,
        'description' => 'I want to represent student voices effectively',
        'imagename' => 'candidate.jpg',
        'imagedata' => '../uploads/candidates/candidate.jpg'
    ],
    [
        'student_id' => 'RU0990/16',
        'fname' => 'Ermias',
        'lname' => 'Tola',
        'department' => 'Mechanical Engineering',
        'year' => 4,
        'description' => 'I am committed to fostering leadership and collaboration',
        'imagename' => 'candidate.jpg',
        'imagedata' => '../uploads/candidates/candidate.jpg'
    ]
];

foreach ($candidates as $candidate) {

    $imageData = file_get_contents($candidate['imagedata']);
    
    $stmt = $conn->prepare("
        INSERT INTO candidate (student_id, fname, lname, department, year, description, imagename, imagedata)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param(
        "ssssisss",
        $candidate['student_id'],
        $candidate['fname'],
        $candidate['lname'],
        $candidate['department'],
        $candidate['year'],
        $candidate['description'],
        $candidate['imagename'],
        $imageData
    );
    
    $stmt->execute();
    $stmt->close();
}

$conn->close();

echo "Candidates reinserted successfully with images!";
?>
