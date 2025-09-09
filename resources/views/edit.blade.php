<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
            color: #444;
            font-size: 24px;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
            text-align: left;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }
        input:focus {
            border-color: #6a11cb;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: linear-gradient(135deg, #5a0ebd, #1e63d4);
        }
        .cancel-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            border-radius: 8px;
            background: #dc3545;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        .cancel-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Data</h1>
        <form action="/update/{{ $user->id }}" method="POST">
            @csrf
            @method('PUT')

            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{$user->name}}">

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{$user->email}}">

            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" value="{{$user->phone}}">

            <button type="submit">Update</button>
        </form>
        <a href="/displaydata" class="cancel-btn">Cancel</a>
    </div>
</body>
</html>
