
<?php 
    include "../../Controller/RegistrationController.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registration</title>
    <link rel= "stylesheet" href = "../Design/Design.css">
</head>
<body>
    <h1>Registration form</h1>
    <form action="" method = "POST">
        <Label for= "UserName">UserName :</Label>
        <input type="text" id = "UserName" name = "UserName" value= "<?php echo htmlspecialchars($UserName) ?>">
        <span class = "error"> <?php echo htmlspecialchars($UserNameError) ?> </span>
        <Label for= "PhoneNo">Phone No:</Label>
        <input type="tel" id = "PhoneNo" name = "PhoneNo" value= "<?php echo htmlspecialchars($PhoneNo) ?>"">
        <span class = "error"> <?php echo htmlspecialchars($PhoneNoError) ?> </span>
        <label for="Email">Email :</label>
        <input type="email" id = "Email" name = "Email" value= "<?php echo htmlspecialchars($Email) ?>"">
        <span class = "error"> <?php echo htmlspecialchars($EmailError) ?> </span>
        <input type="submit">
        
    </form>
    
</body>
</html>