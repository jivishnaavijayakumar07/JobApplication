<?php
$conn = mysqli_connect("localhost", "root", "", "job_application");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* INSERT DATA */
if (isset($_POST['submit'])) {

    $full_name = $_REQUEST['full_name'];
    $dob = $_REQUEST['dob'];
    $gender = $_REQUEST['gender'];
    $parent_name = $_REQUEST['parent_name'];
    $email = $_REQUEST['email'];
    $phone = $_REQUEST['phone'];
    $address = $_REQUEST['address'];
    $qualification = $_REQUEST['qualification'];
    $institution = $_REQUEST['institution'];
    $year_passing = $_REQUEST['year_passing'];
    $position = $_REQUEST['position'];
    $skills = isset($_REQUEST['skills']) ? implode(", ", $_REQUEST['skills']) : "";
    $professional_skills = $_REQUEST['professional_skills'];
    $experience = $_REQUEST['experience'];

    $sql = "INSERT INTO job_app
            (full_name, dob, gender, parent_name, email, phone, address,
             qualification, institution, year_passing, position, skills,
             professional_skills, experience)
            VALUES
            ('$full_name','$dob','$gender','$parent_name','$email','$phone','$address',
             '$qualification','$institution','$year_passing','$position','$skills',
             '$professional_skills','$experience')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Application submitted successfully!</h3>";
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}

/* DISPLAY DATA */
else {

    $sql = "SELECT * FROM job_application";
    $result = mysqli_query($conn, $sql);

    echo "<h2>Job Application Details</h2>";
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Name</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Parent Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Qualification</th>
                <th>Position</th>
                <th>Skills</th>
                <th>Experience</th>
            </tr>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$row['full_name']."</td>
                    <td>".$row['dob']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['parent_name']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['phone']."</td>
                    <td>".$row['qualification']."</td>
                    <td>".$row['position']."</td>
                    <td>".$row['skills']."</td>
                    <td>".$row['experience']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No records found</td></tr>";
    }

    echo "</table>";
}

mysqli_close($conn);
?>
