<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .card {
            max-width: 300px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .image-wrapper {
            padding: 15px;
        }

        .image-wrapper img {
            width: 100%;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .image-wrapper p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        button {
            padding: 8px 14px;
            border: none;
            background: #b5cde7ff;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
</style>
<body>
    <h1>hi</h1>
    <table border="1">
        <thead>
            <tr>
                <th>student</th>
                <th>Roll No</th>
                <th>subject</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                <td rowspan="3">science</td>
            </tr>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                
            <tr>
                <td>swikrity</td>
                <td>28</td>
                
            </tr>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                <td>english</td>
            </tr>
            
        </tbody>
    </table>

    <div class="card">
        <div class="image-wrapper">
            <img src="./photo5.jpg" alt="">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias doloremque quidem facere molestiae voluptas nihil sint quo in pariatur voluptatibus minus dignissimos libero suscipit optio, velit eius, quos nulla illum quisquam sed.</p>
            <button>contact me</button>
        </div>
    </div>
</body>
</html>