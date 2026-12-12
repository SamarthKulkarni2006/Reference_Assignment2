
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">

    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

<main class="registration">
    <div class="decorations" aria-hidden="true">
        <span class="star star-top">★</span>
        <span class="star star-blue">★</span>
        <span class="star star-left">★</span>
        <span class="star star-right">★</span>
        <span class="star star-small">✦</span>
        <span class="plane"></span>
        <span class="books">📚</span>
        <span class="plant">🪴</span>
        <span class="pencil-cup"><i></i><i></i><i></i></span>
    </div>

    <h1>Student Registration Form</h1>

    <form class="container" action="process.php" method="POST" id="regForm">

        <label for="name">Student Name:</label>
        <input type="text" name="name" id="name" placeholder="Enter your full name" required>

        <label for="usn">USN:</label>
        <input type="text" name="usn" id="usn" placeholder="Enter your USN" required>

        <label for="dob">Date of Birth:</label>
        <input type="date" name="dob" id="dob" required>

        <fieldset class="gender">
            <legend>Gender:</legend>
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
        </fieldset>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label for="mobile">Mobile Number:</label>
        <input type="tel" name="mobile" id="mobile"
               pattern="[0-9]{10}" maxlength="10" placeholder="Enter your 10-digit mobile number" required>

        <label for="address">Address:</label>
        <textarea name="address" id="address" placeholder="Enter your address" required></textarea>

        <label for="course">Course:</label>
        <select name="course" id="course" required>
            <option value="">Select Course</option>
            <option value="CSE">CSE</option>
            <option value="AIML">AIML</option>
            <option value="ECE">ECE</option>
            <option value="ISE">ISE</option>
        </select>

        <label for="semester">Semester:</label>
        <select name="semester" id="semester" required>
            <option value="">Select Semester</option>
            <option value="1st">1st Semester</option>
            <option value="2nd">2nd Semester</option>
            <option value="3rd">3rd Semester</option>
            <option value="4th">4th Semester</option>
            <option value="5th">5th Semester</option>
            <option value="6th">6th Semester</option>
            <option value="7th">7th Semester</option>
            <option value="8th">8th Semester</option>
        </select>

        <div class="buttons">
            <button type="submit">Submit</button>
            <button type="reset" class="reset">Reset</button>
        </div>

    </form>
</main>

</body>
</html>
