<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>See the saved data on Cards</title>
    <style>
        .cards{
            border: 1ch;
            border-radius: 10px;
            color: aquamarine;
        }
    </style>
</head>
<body>
    <div>
        <h1>Services Cards</h1>
        <div>
            <label>Service Name : </label><Strong> {{$service_name}}</Strong>
            <br><br>
             <label>Service Description : </label><strong>{{ $service_description}}</strong>
            <br><br>
            <label>Service Type : </label><strong>{{ $service_type}}</strong>
        </div>


    </div>
    
</body>
</html>