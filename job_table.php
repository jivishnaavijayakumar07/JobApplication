<?php
$conn = mysqli_connect("localhost", "root", "", "job_application");

$sql="CREATE TABLE job_app (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    dob DATE,
    gender VARCHAR(10),
    parent_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(15),
    address TEXT,
    qualification VARCHAR(50),
    institution VARCHAR(100),
    year_passing INT,
    position VARCHAR(100),
    skills TEXT,
    professional_skills TEXT,
    experience INT
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);



?>