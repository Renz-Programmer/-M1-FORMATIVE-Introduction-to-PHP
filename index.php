<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #eaeaea;
        }

        .container {
            width: 1000px;
            margin: 40px auto;
            background: white;
            display: flex;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .sidebar {
            width: 30%;
            background: #2f3e4e;
            color: white;
            padding: 30px;
        }

        .sidebar h2 {
            border-bottom: 1px solid #aaa;
            padding-bottom: 5px;
            margin-top: 30px;
            font-size: 16px;
            letter-spacing: 2px;
        }

        .sidebar p, .sidebar li {
            font-size: 14px;
            line-height: 1.6;
        }

        .content {
            width: 70%;
            padding: 30px;
        }

        .header {
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 36px;
            letter-spacing: 2px;
        }

        .header p {
            color: #777;
            margin: 5px 0;
        }

        h3 {
            color: #e74c3c;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            margin-top: 30px;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 8px;
        }

        .year {
            color: gray;
            font-size: 13px;
        }
    </style>
</head>
<body>

<?php
$firstname = "Lorenz";
$lastname = "Figuera";
$location = "Parañaque City, PH";
$email = "figuerrarenz12@gmail.com";

$profile = "Motivated Information Technology student with strong communication, problem-solving, and customer assistance skills. 
Experienced in academic projects and peer support, with a focus on providing clear assistance and positive user experience.";

$skills = [
    "HTML & CSS",
    "PHP Basics",
    "Problem Solving",
    "Customer Communication",
    "Web Design Fundamentals"
];
?>

<div class="container">

    <div class="sidebar">
        <h2>EXPERTISE</h2>
        <ul>
            <?php
            foreach ($skills as $skill) {
                echo "<li>$skill</li>";
            }
            ?>
        </ul>

        <h2>CONTACT</h2>
        <p>Email: <?php echo $email; ?></p>
        <p>Location: <?php echo $location; ?></p>
    </div>

    <div class="content">
        <div class="header">
            <h1><?php echo $firstname . " " . $lastname; ?></h1>
            <p>BS Information Technology</p>
        </div>

        <h3>PROFILE</h3>
        <p><?php echo $profile; ?></p>

        <h3>ACADEMIC PROJECTS</h3>

        <p><strong>Student Enrollment System (Java Project)</strong></p>
        <p class="year">2024</p>
        <ul>
            <li>Assisted users by explaining system features and enrollment processes</li>
            <li>Resolved input errors and technical concerns</li>
            <li>Ensured accurate and organized data handling</li>
        </ul>

        <p><strong>Web Design Development Project</strong></p>
        <p class="year">2023</p>
        <ul>
            <li>Designed a responsive website focused on usability and navigation</li>
            <li>Improved functionality based on user feedback</li>
        </ul>

        <h3>EDUCATION</h3>
        <p>
            <strong>Bachelor of Science in Information Technology</strong><br>
            FEU Institute of Technology<br>
            <span class="year">2023 – 2025</span>
        </p>

        <p>
            <strong>BS Business Administration (Financial Management)</strong><br>
            Far Eastern University<br>
            <span class="year">2022 – 2023</span>
        </p>
    </div>

</div>

</body>
</html>
