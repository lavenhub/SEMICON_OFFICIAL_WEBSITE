<!DOCTYPE html>
<html>
    <head>
        <title>Add Member</title>
    </head>
    <body>
        <h2>Add Semicon Society Member</h2>
        <form method="post" action="insert_member.php">
            User_ID: <input type="text" name="User_ID" placeholder="2K25SEMI0001" required><br><br>
            Username: <input type="text" name="Username" required><br><br>
            Roll_No: <input type="text" name="Roll_No" required><br><br>
            Year_of_Study:
            <select name="Year_of_Study" required>
                <option value="">Select</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select><br><br>
            Branch:
            <select name="Branch" required>
                <option value="">Select</option>
                <option value="Electrical Engineering">Electrical Engineering</option>
                <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                <option value="Engineering Physics">Engineering Physics</option>
            </select><br><br>
            Technical_Division:
            <select name="Technical_Division" required>
                <option value="">Select</option>
                <option value="Core">Electronics Department</option>
                <option value="AI/ML">AI/ML Department</option>
                <option value="Quantum">Quantum Department</option>
            </select><br><br>
            Non_Technical_Division:
            <select name="Non_Technical_Division" required>
                <option value="">select</option>
                <option value="PR">PR</option>
                <option value="Design">Design</option>
                <option value="Event">Events</option>
                <option value="Corporate">Corporate</option>
                <option value="Logistics">Logistics</option>
                <option value="Project">Project</option>
            </select><br><br>
            Contact_No: <input type="text" name="Contact_No" required><br><br>
            Email_ID: <input type="email" name="Email_ID" required><br><br>
            <button type="submit">Add Member</button>
        </form>
    </body>
</html>