<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $errors = [];
        $fullName = trim($_POST["fullName"]);//$_POST hocche super glober variable
        if (empty($fullName))
            {
                $errors["fullName"] = "Full Name cannot be empty.";
            }
        else if (!preg_match("/^[A-Z ]+$/", $fullName)) 
            {
                $errors["fullName"] = "Full Name must contain only uppercase letters.";
            }
           
        else {
                $errors["fullName"] = "";
             }
        $username = trim($_POST["username"]);

        if (empty($username))
            {
                $errors["username"] = "User Name cannot be empty.";
            }
        else if (str_contains($username, " "))
            {
                $errors["username"] = "User Name cannot contain spaces.";
            }
        else {
                $errors["username"] = "";
            } 
        $password = $_POST["password"];
        if (empty($password))
            {
                $errors["password"] = "Password can not be empty.";
            }
        else if (strlen($password)<6)
            {
                $errors["password"] = "Password must be at least 6 characters";
            }
        else if (!preg_match("/[A-Z]/", $password))
            {
                $errors["password"] = "Password must have one uppercase character";
            } 
        else if (!preg_match("/[a-z]/", $password))
            {
                $errors["password"] = "pass must have one lowercase character.";
            }
        else if (!preg_match("/[0-9]/", $password))
            {
                $errors["password"] = "pass must have one numerical character.";  
            }       
        else if (!preg_match("/[^A-Za-z0-9]/", $password))
            {
                $errors["password"] = "password must have one special character.";
            }  
        else 
            {
                $errors["password"] = "";

            } 
        $retypePassword = $_POST["retypePassword"]; 
        if (empty($retypePassword))
            {
                $errors["retypePassword"] ="Retypepassword can not be epmty."; 
            }
        else if (strcmp($password, $retypePassword) !== 0)
            {
                $errors["retypePassword"] = "Your Password do not match.";
            } 
        else
            {
                $errors["retypePassword"] = "";
            }
        $nid =($_POST["nid"]);
        if(empty($nid))
            {
                $errors["nid"] = "NID can not be empty.";
            }
        else if (!ctype_digit($nid))
            { 
                $errors["nid"] = "NID must contain numbers only.";
            }
        else if (strlen($nid) != 13)
            {
                $errors["nid"] = "NID must be 13 digits.";
            }
        else
            {
                $errors["nid"] = "";
            }
        $phone = ($_POST["phone"]);
        if(empty($phone))
            {
                $errors["phone"] = "Phone can not be empty.";
            }
        else if (!str_starts_with($phone, "01"))
            {
                $errors["phone"] = "Phone Number must start with 01.";
            }
        else if (strlen($phone) != 11)
            {
                $errors["phone"] = "Phone Number must be 11 digits.";
            }
        else if (!ctype_digit($phone))
            {
                $errors["phone"] = "Phone Number must contain digits only.";
           }
           else if ($phone[2] < "3" || $phone[2] > "9")
    {
        $errors["phone"] = "Invalid Phone Number.";
    }
        else
            {
                $errors["phone"] = "";
            } 
         $fathersName = trim($_POST["fathersName"]);
        if (empty($fathersName))
            {
                $errors["fathersName"] = "Father's Name cannot be empty.";
            }
        else if (!preg_match("/^[A-Z ]+$/", $fathersName)) 
            {
                $errors["fathersName"] = "Father's Name must contain only uppercase letters.";
            }
           
        else {
                $errors["fathersName"] = "";
             } 
         $mothersName = trim($_POST["mothersName"]);
        if (empty($mothersName))
            {
                $errors["mothersName"] = "Mother's Name cannot be empty.";
            }
        else if (!preg_match("/^[A-Z ]+$/", $mothersName)) 
            {
                $errors["mothersName"] = "Mother's Name must contain only uppercase letters.";
            }
       
        else {
                $errors["mothersName"] = "";
             } 
                    
        $dob = $_POST["dob"];
        if (empty($dob))
            {
                $errors["dob"] = "Date of Birth cannot be empty.";
            }
        else
            {
                $date = explode("-", $dob);

                if (!checkdate($date[1], $date[2], $date[0]))
                    {
                        $errors["dob"] = "Invalid Date of Birth.";
                    }
                else if ($dob > date("Y-m-d", strtotime("-18 years")))
                    {
                        $errors["dob"] = "You must be at least 18 years old.";
                    }
                else
                    {
                        $errors["dob"] = "";
                    }
            } 
       $email = trim($_POST["email"]);
       if(empty($email))
            {
            $errors["email"] = "Email can not be empty.";
            }       
        else if (!filter_var($email,FILTER_VALIDATE_EMAIL))
            {
                $errors["email"] = "Invalid email format.";
            }
        else if (!str_ends_with($email,"@gmail.com"))
            {
                $errors["email"] = "Email must end with @gmail.com.";
            }    
        else
            {
                $errors["email"] = "";
            } 
        $permanentAddress = trim($_POST["permanentAddress"]);
        if (empty($permanentAddress))
            {
                $errors["permanentAddress"] = "Permanent Address cannot be empty.";
            }   
        else if (strlen($permanentAddress) < 20)
            {
                $errors["permanentAddress"] = "Permanent Address must be at least 20 characters.";
            }
        else if (str_word_count($permanentAddress) < 5)
            {
                $errors["permanentAddress"] = "Permanent Address must contain at least 5 words.";
            }
        else
            {
                $errors["permanentAddress"] = "";
            }  
        $presentAddress = trim($_POST["presentAddress"]);

        if (empty($presentAddress))
            {
                $errors["presentAddress"] = "Present Address cannot be empty.";
            }
        else if (strlen($presentAddress) < 20)
            {
                $errors["presentAddress"] = "Present Address must be at least 20 characters.";
            }
        else if (str_word_count($presentAddress) < 5)
            {
                $errors["presentAddress"] = "Present Address must contain at least 5 words.";
            }
        else
            {
                $errors["presentAddress"] = "";
            } 
         if(empty(array_filter($errors)))
        {
            header("Location:login.php");
            exit();
        }    
           
    }
    
?> 
 <!DOCTYPE html>
<html>
    <head>
        <title>Registration Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
       <div class = "header">
         <img src="logo.png" alt="Zakat Logo">
         <h1>AMANAH-ZAKAT CARE</h1>
    </div>

        <nav class="navbar">
        
        <a href="about.html">About Us</a>
        <a href="registration.html">Registration</a>
         <a href="homepage.html">Home</a>
        <a href="services.html">Services</a>
        <a href="contact.html">Contact Us</a>
       

    </nav>
<br><br><br><br>

       

       
<div class="registration">
    <form action="registration.php" method="post">       
        <table>
            <tr>
                <td>
                    <label>Full Name:</label>
                </td>
                <td>
                    <input type="text" name="fullName">
                    <span style="color: red;">
                        <?php echo $errors["fullName"] ?? ""; ?>
                    </span>
                </td>
                 <td>
                    <label>User Name:</label>
                </td>
                <td>
                    <input type="text" name="username"> 
                    <span style="color: red;">
                    <?php echo $errors["username"] ?? ""; ?>
                    </span>
                </td>
                </tr>
            

            <tr>
                <td>
                    <label>Password:</label>
                </td>
                <td>
                    <input type="password" name="password">
                    <span style="color: red;">
                    <?php echo $errors["password"] ?? ""; ?>
                    </span>
                </td>
           

            
                <td>
                    <label>Retype Password:</label>
                    </td>
                <td>   
                    <input type="password" name="retypePassword">
                    <span style="color: red;">
                    <?php echo $errors["retypePassword"] ?? ""; ?>
                    </span>
                </td>
            </tr>

           

            <tr>
                <td>
                    <label>NID:</label>
                </td>
                <td>
                    <input type="text" name="nid">
                    <span style="color: red;">
                    <?php echo $errors["nid"] ?? ""; ?>
                    </span>
                </td>
                 <td>
                    <label>PHONE:</label>
                </td>
                <td>
                    <input type="text" name="phone">
                    <span style="color: red;">
                        <?php echo $errors["phone"] ?? ""; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>
                    <label>Father's Name:</label>
                     
                </td>
                <td>
                    <input type="text" name="fathersName">
                    <span style="color: red;">
                        <?php echo $errors["fathersName"] ?? ""; ?>
                    </span>
                </td>
           
                <td>
                    <label>Mother's Name:</label>
                </td>
                <td>
                    <input type="text" name="mothersName">
                    <span style="color: red;">
                        <?php echo $errors["mothersName"] ?? ""; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>
                    <label>Date of Birth:</label>
                </td>
                <td>
                    <input type="date" name="dob">
                    <span style="color: red;">
                        <?php echo $errors["dob"] ?? ""; ?>
                    </span>
                </td>
                <td>
                    <label>Email:</label>
                </td>
                <td>
                    <input type="email" name="email"> 
                    <span style="color: red;">
                        <?php echo $errors["email"] ?? ""; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>
                    <label>Permanent Address:</label>
                </td>
                <td>
                    <input type="text" name="permanentAddress">
                    <span style="color: red;">
                        <?php echo $errors["permanentAddress"] ?? ""; ?>
                    </span>
                </td>
           
                <td>
                    <label>Present Address:</label>
                </td>
                <td>
                      <input type="text" name="presentAddress">
                      <span style="color: red;">
                        <?php echo $errors["presentAddress"] ?? ""; ?>
                    </span>
                </td>
            </tr>
           
        </table>
        <div class="signupbutton">
    <button type="submit">Sign up?</button>
</div>
    </form>
</div>
<div class ="backbutton">
    <a href="login.php"><button type="button">Back</button></a>
</div>

<script src="script.js"></script>

       

    

    </body>
</html>