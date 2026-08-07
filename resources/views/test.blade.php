<!DOCTYPE html>
<html>

<head>

    <title>IoT Test</title>

    <style>

        body{

            font-family:Arial;
            text-align:center;
            margin-top:100px;

        }

        button{

            width:180px;
            height:60px;
            font-size:20px;
            margin:10px;
            cursor:pointer;

        }

        .on{

            background:green;
            color:white;

        }

        .off{

            background:red;
            color:white;

        }

    </style>

</head>

<body>

<h1>Laravel Firebase IoT Test</h1>

<h2>

Status :

@if($status)

🟢 ON

@else

🔴 OFF

@endif

</h2>

<form method="POST" action="/on">

@csrf

<button class="on">

NYALAKAN

</button>

</form>

<form method="POST" action="/off">

@csrf

<button class="off">

MATIKAN

</button>

</form>

</body>

</html>