<?php
$host = "localhost";
$dbname = "dbmyievrg86ciy";
$username = "up0ghncfmfakv";
$password = "vznwqmh2glra";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
</xaiArtifact>

---

### File 2: Homepage (`index.php`)

The homepage displays featured jobs and trending categories with a professional, responsive design.

<xaiArtifact artifact_id="0f730743-bd94-47b5-bd6d-088fd2bce348" artifact_version_id="4da63b72-27d3-4f56-a79b-952ceeffc981" title="index.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f9;
        }
        header {
            background: linear-gradient(90deg, #007bff, #0056b3);
            color: white;
            padding: 1rem;
            text-align: center;
        }
        nav {
            display: flex;
            justify-content: space-around;
            background: #343a40;
            padding: 1rem;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            color: #007bff;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .featured-jobs, .categories {
            margin-bottom: 2rem;
        }
        .job-card {
            background: white;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .category-card {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 1rem;
            margin: 0.5rem;
            border-radius: 8px;
            text-align: center;
            width: 200px;
        }
        footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 1rem;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
            }
            .category-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Job Portal</h1>
        <p>Find Your Dream Job Today!</p>
    </header>
    <nav>
        <a href="#" onclick="navigate('index.php')">Home</a>
        <a href="#" onclick="navigate('login.php')">Login</a>
        <a href="#" onclick="navigate('signup.php')">Sign Up</a>
        <a href="#" onclick="navigate('jobs.php')">Jobs</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="#" onclick="navigate('profile.php')">Profile</a>
            <a href="#" onclick="navigate('logout.php')">Logout</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <div class="featured-jobs">
            <h2>Featured Jobs</h2>
            <?php
            $stmt = $conn->query("SELECT * FROM jobs LIMIT 5");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div class='job-card'>";
                echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
                echo "<p>" . htmlspecialchars($row['company']) . " - " . htmlspecialchars($row['location']) . "</p>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<button onclick=\"navigate('apply.php?job_id=" . $row['id'] . "')\">Apply Now</button>";
                echo "</div>";
            }
            ?>
        </div>
        <div class="categories">
            <h2>Trending Categories</h2>
            <div class="category-card">Technology</div>
            <div class="category-card">Finance</div>
            <div class="category-card">Healthcare</div>
            <div class="category-card">Education</div>
        </div>
    </div>
    <footer>
        <p>&copy; 2025 Job Portal. All rights reserved.</p>
    </footer>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 3: Login (`login.php`)

Handles user authentication with a clean, responsive form.

<xaiArtifact artifact_id="46b337d9-48b5-43f9-84d0-2f8a882b0db4" artifact_version_id="f8d1da7d-55e0-4118-935d-1e7abd1a462d" title="login.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        echo "<script>navigate('profile.php');</script>";
    } else {
        echo "<p style='color: red;'>Invalid credentials!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #007bff;
        }
        input {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        a {
            color: #007bff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 1rem;
        }
        @media (max-width: 768px) {
            .login-container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="#" onclick="navigate('signup.php')">Don't have an account? Sign Up</a>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 4: Sign Up (`signup.php`)

Allows users to register as job seekers or employers.

<xaiArtifact artifact_id="b7342090-1e3d-41d7-8995-89f77a2db63c" artifact_version_id="0c9e2d46-4e3b-41bb-b71c-0d21febe9062" title="signup.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $password, $role])) {
        echo "<script>navigate('login.php');</script>";
    } else {
        echo "<p style='color: red;'>Registration failed!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signup-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #007bff;
        }
        input, select {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        a {
            color: #007bff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 1rem;
        }
        @media (max-width: 768px) {
            .signup-container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="job_seeker">Job Seeker</option>
                <option value="employer">Employer</option>
            </select>
            <button type="submit">Sign Up</button>
        </form>
        <a href="#" onclick="navigate('login.php')">Already have an account? Login</a>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 5: User Profile (`profile.php`)

Allows users to manage their profiles, including resume uploads for job seekers and company details for employers.

<xaiArtifact artifact_id="08aa7733-b349-47e9-babc-93b38b009baa" artifact_version_id="3e40b81a-7c8f-4f89-9339-40c84c9fbcd8" title="profile.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>navigate('login.php');</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($role == 'job_seeker') {
        $skills = $_POST['skills'];
        $experience = $_POST['experience'];
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
            $resume_path = 'uploads/' . basename($_FILES['resume']['name']);
            move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path);
            $stmt = $conn->prepare("UPDATE users SET skills = ?, experience = ?, resume = ? WHERE id = ?");
            $stmt->execute([$skills, $experience, $resume_path, $user_id]);
        } else {
            $stmt = $conn->prepare("UPDATE users SET skills = ?, experience = ? WHERE id = ?");
            $stmt->execute([$skills, $experience, $user_id]);
        }
    } else {
        $company = $_POST['company'];
        $stmt = $conn->prepare("UPDATE users SET company = ? WHERE id = ?");
        $stmt->execute([$company, $user_id]);
    }
}
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
        }
        .profile-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        h2 {
            color: #007bff;
            text-align: center;
        }
        input, textarea {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .profile-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Your Profile</h2>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($role == 'job_seeker'): ?>
                <input type="text" name="skills" placeholder="Skills" value="<?php echo htmlspecialchars($user['skills'] ?? ''); ?>">
                <textarea name="experience" placeholder="Experience"><?php echo htmlspecialchars($user['experience'] ?? ''); ?></textarea>
                <input type="file" name="resume" accept=".pdf">
            <?php else: ?>
                <input type="text" name="company" placeholder="Company Name" value="<?php echo htmlspecialchars($user['company'] ?? ''); ?>">
            <?php endif; ?>
            <button type="submit">Update Profile</button>
        </form>
        <button onclick="navigate('index.php')">Back to Home</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 6: Job Posting (`post_job.php`)

Allows employers to post job listings.

<xaiArtifact artifact_id="75ad2952-9f57-41da-81f9-a33189b232c3" artifact_version_id="34989b39-7f4d-4f14-b76f-011d866b9e82" title="post_job.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer') {
    echo "<script>navigate('login.php');</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $job_type = $_POST['job_type'];
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO jobs (title, description, location, salary, job_type, employer_id) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $description, $location, $salary, $job_type, $user_id])) {
        echo "<script>navigate('jobs.php');</script>";
    } else {
        echo "<p style='color: red;'>Failed to post job!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
        }
        .job-post-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        h2 {
            color: #007bff;
            text-align: center;
        }
        input, textarea, select {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .job-post-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="job-post-container">
        <h2>Post a Job</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Job Title" required>
            <textarea name="description" placeholder="Job Description" required></textarea>
            <input type="text" name="location" placeholder="Location" required>
            <input type="number" name="salary" placeholder="Salary" required>
            <select name="job_type" required>
                <option value="full_time">Full Time</option>
                <option value="part_time">Part Time</option>
                <option value="remote">Remote</option>
            </select>
            <button type="submit">Post Job</button>
        </form>
        <button onclick="navigate('index.php')">Back to Home</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 7: Job Search (`jobs.php`)

Provides a search interface with filters for job seekers.

<xaiArtifact artifact_id="0929cc5a-8b5d-465b-ad57-74ecd57a9d6c" artifact_version_id="5db386a9-ef3f-4203-abf7-2becbe79294d" title="jobs.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
$search = $_GET['search'] ?? '';
$location = $_GET['location'] ?? '';
$job_type = $_GET['job_type'] ?? '';
$salary_min = $_GET['salary_min'] ?? 0;
$query = "SELECT * FROM jobs WHERE title LIKE ? AND location LIKE ? AND salary >= ?";
$params = ["%$search%", "%$location%", $salary_min];
if ($job_type) {
    $query .= " AND job_type = ?";
    $params[] = $job_type;
}
$stmt = $conn->prepare($query);
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
        }
        .jobs-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .search-form {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .search-form input, .search-form select {
            padding: 0.8rem;
            margin: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-form button {
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-form button:hover {
            background: #0056b3;
        }
        .job-card {
            background: white;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }
            .search-form input, .search-form select {
                width: 100%;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="jobs-container">
        <form class="search-form" method="GET">
            <input type="text" name="search" placeholder="Job Title" value="<?php echo htmlspecialchars($search); ?>">
            <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($location); ?>">
            <select name="job_type">
                <option value="">All Job Types</option>
                <option value="full_time" <?php echo $job_type == 'full_time' ? 'selected' : ''; ?>>Full Time</option>
                <option value="part_time" <?php echo $job_type == 'part_time' ? 'selected' : ''; ?>>Part Time</option>
                <option value="remote" <?php echo $job_type == 'remote' ? 'selected' : ''; ?>>Remote</option>
            </select>
            <input type="number" name="salary_min" placeholder="Min Salary" value="<?php echo htmlspecialchars($salary_min); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="job-list">
            <?php foreach ($jobs as $job): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p><?php echo htmlspecialchars($job['company']) . " - " . htmlspecialchars($job['location']); ?></p>
                    <p><?php echo htmlspecialchars($job['description']); ?></p>
                    <p>Salary: $<?php echo htmlspecialchars($job['salary']); ?> | Type: <?php echo htmlspecialchars($job['job_type']); ?></p>
                    <button onclick="navigate('apply.php?job_id=<?php echo $job['id']; ?>')">Apply Now</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button onclick="navigate('index.php')">Back to Home</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 8: Job Application (`apply.php`)

Handles job applications and resume uploads.

<xaiArtifact artifact_id="e22d410f-40fd-4e5d-b166-2aa5bb4a25d3" artifact_version_id="73419cbf-026e-4a93-a3c5-be8efad95cea" title="apply.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'job_seeker') {
    echo "<script>navigate('login.php');</script>";
    exit;
}
$job_id = $_GET['job_id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $cover_letter = $_POST['cover_letter'];
    $stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, cover_letter) VALUES (?, ?, ?)");
    if ($stmt->execute([$job_id, $user_id, $cover_letter])) {
        echo "<script>navigate('jobs.php');</script>";
    } else {
        echo "<p style='color: red;'>Application failed!</p>";
    }
}
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
        }
        .apply-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        h2 {
            color: #007bff;
            text-align: center;
        }
        textarea {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .apply-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="apply-container">
        <h2>Apply for <?php echo htmlspecialchars($job['title']); ?></h2>
        <form method="POST">
            <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
            <p><strong>Salary:</strong> $<?php echo htmlspecialchars($job['salary']); ?></p>
            <textarea name="cover_letter" placeholder="Cover Letter" required></textarea>
            <button type="submit">Submit Application</button>
        </form>
        <button onclick="navigate('jobs.php')">Back to Jobs</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 9: Messaging System (`messages.php`)

Enables direct messaging between job seekers and employers.

<xaiArtifact artifact_id="030fefcb-7da8-4e33-b88e-ced6777cf6c4" artifact_version_id="8b77fbcd-d434-455c-93cd-9aaf19f163a2" title="messages.php" contentType="application/x-php">
<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>navigate('login.php');</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $receiver_id = $_POST['receiver_id'];
    $message = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $receiver_id, $message]);
}
$messages = $conn->prepare("SELECT m.*, u.name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.receiver_id = ? OR m.sender_id = ?");
$messages->execute([$user_id, $user_id]);
$msgs = $messages->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
        }
        .messages-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        h2 {
            color: #007bff;
            text-align: center;
        }
        .message {
            border-bottom: 1px solid #ccc;
            padding: 1rem;
        }
        form {
            display: flex;
            flex-direction: column;
            margin-top: 1rem;
        }
        input, textarea {
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .messages-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="messages-container">
        <h2>Messages</h2>
        <form method="POST">
            <input type="number" name="receiver_id" placeholder="Receiver ID" required>
            <textarea name="message" placeholder="Type your message" required></textarea>
            <button type="submit">Send</button>
        </form>
        <div class="message-list">
            <?php foreach ($msgs as $msg): ?>
                <div class="message">
                    <p><strong><?php echo htmlspecialchars($msg['name']); ?>:</strong> <?php echo htmlspecialchars($msg['message']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <button onclick="navigate('index.php')">Back to Home</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

---

### File 10: Logout (`logout.php`)

Handles user logout.

<xaiArtifact artifact_id="f4d4fb22-9df1-4392-a089-cff7ff65ab25" artifact_version_id="7c97e776-26dc-49e2-98c0-8d6df2825dce" title="logout.php" contentType="application/x-php">
<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .logout-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            text-align: center;
        }
        button {
            padding: 0.8rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <h2>Logged Out</h2>
        <p>You have been logged out successfully.</p>
        <button onclick="navigate('index.php')">Go to Home</button>
    </div>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>
