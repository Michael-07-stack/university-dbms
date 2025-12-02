<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            background-color: #2b3035;
            display: flex;
            align-items: center;
            justify-self: center;
            height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
        }
        h2{
            color: #ffffff;
        }
        form input{
            background-color: #212529;
            width: 275px;
            height: 40px;
            outline:none;
            color:#dee2e6;
            padding: 7px 12px;
            transition: .3s ease-in-out;
            border:1px solid #343a40;
        }
        form input:nth-child(2){
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
        }
        form input:nth-child(4){
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }
        form input:focus{
            border:1px solid #0d6efd;
        }
        form input::placeholder{
            color: #adb5bd;
            font-size: 12px;
            transition:all .3s ease-in-out;
        }
        form input:focus::placeholder{
            font-size: 10px;
        }
        form button{
            width: 300px;
            height: 40px;
            margin-top: 10px;
            background-color: #0d6efd;
            color: #ffffff;
            border: none;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            cursor: pointer;
            transition:all .3s ease-in-out;
        }
        form button:hover{
            background-color: #0b5ed7;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <form action="database.php" method="post">
        <h2>Please sign in</h2>
        <input type="text" id="username" name="username" placeholder="Username" required autocomplete="off">
        <br>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <br>
        <button type="submit" name="submit">Sign in</button>
</body>
</html>