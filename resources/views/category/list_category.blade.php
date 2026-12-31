<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f8fafc;
            display: flex;
            justify-content: center;
            padding: 50px;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px 40px;
            width: 600px;
        }
        h1 {
            color: #1e3a8a;
            font-size: 20px;
            text-align: center;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        li {
            list-style: none;
            background-color: #f1f5f9;
            margin-bottom: 10px;
            padding: 10px 15px;
            border-left: 4px solid #3b82f6;
            border-radius: 4px;
        }
        li a {
            text-decoration: none;
            color: #333;
            display: block;
        }
        #result {
            margin-top: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>LIST CATEGORY INFORMATION FORM</h1>
        <li>
            <a href="{{ url('/category/1') }}" onclick="showCategory(1)">Category 1</a>
        </li>
        <li>
            <a href="{{ url('/category/2') }}" onclick="showCategory(2)">Category 2</a>
        </li>
        <li>
            <a href="{{ url('/category/3') }}" onclick="showCategory(3)">Category 3</a>
        </li>
        <li>
            <a href="{{ url('/category/4') }}" onclick="showCategory(4)">Category 4</a>
        </li>

        <p id="result">
            @if(isset($categoryid))
                Category ID = {{ $categoryid }}
            @endif
        </p>

        <script>
            function showCategory(id) {
                document.getElementById('result').innerText = 'Category ID = ' + id;
            }
        </script>
    </div>
</body>
</html>
