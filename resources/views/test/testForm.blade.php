<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing Form Data Passing to another Window</title>
</head>
<body>
    
    <form method="POST" action="{{ route('testForm.store') }}">
    @csrf

    <h1>Testing Form Data Passing to another Window</h1>

    <div>
        <label>Service Name</label>
        <input type="text" name="service_name" required>
        <br><br>

        <label>Service Description</label>
        <input type="text" name="service_description" required>
        <br><br>

        <label>Service Type</label>
        <input type="text" name="service_type" required>
        <br><br>

        <button type="submit">Submit</button>
    </div>
</form>
    
</body>
</html>