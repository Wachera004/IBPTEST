<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        form{
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border:1px solid #ddd;
            border-radius: 5px;
        }
        input,select{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px dashed #ddd;
        }
        button{
            background: #4caf50;
            color:#ffffff;
            padding: 12px 30px;
            border:none;
            border-radius:3px;
            
        }
    </style>
</head>
<body>
    <h2 style="text-align: centre;">Student Registration</h2>

    <form action="process_registration.php" method="POST">
        <label for="">Full Name:</label>
        <input type="text" name="fullname" required>

        <label for="">Email:</label>
        <input type="email" name="email" required>

        <label for="">Age:</label>
        <input type="number" name="age" min=16 max=100 required>

        <label for="">Courses:</label>
        <select name="course" required>
            <option value="">--Select Course--</option>
            <option value="BIT">Information Technology</option>
            <option value="BSD">Software Development</option>
            <option value="BISF">Information System Forensics</option>
</select>

       <label for="">Gender:</label>
        <input type="radio" name="gender" value="male" required> male
        <input type="radio" name="gender" value="female" required> female

        <button type="submit"> Register </button>

     

        
    </form>
</body>
</html>