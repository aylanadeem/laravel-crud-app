<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 85%;
            max-width: 800px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 26px;
        }
        .search-form {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-form input {
            padding: 10px 14px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            margin-right: 10px;
            transition: border 0.3s;
        }
        .search-form input:focus {
            border-color: #6a11cb;
            outline: none;
        }
        .search-form button {
            padding: 10px 20px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .search-form button:hover {
            background: linear-gradient(135deg, #5a0ebd, #1e63d4);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }
        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 15px;
        }
        th {
            background: #6a11cb;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:nth-child(even) {
            background: #f7f7f7;
        }
        tr:hover {
            background: #eaf0ff;
            transition: 0.2s;
        }
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
            text-align: center;
        }
        .edit-btn { background-color: #28a745; }
        .edit-btn:hover { background-color: #218838; }
        .delete-btn { background-color: #dc3545; }
        .delete-btn:hover { background-color: #c82333; }
        .actions {
            display: flex;
            gap: 8px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 8px;
        }
        .pagination .page-link {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #fff;
            color: #6a11cb;
            text-decoration: none;
            transition: 0.3s;
        }
        .pagination .page-link:hover {
            background: #6a11cb;
            color: #fff;
        }
        .pagination .active .page-link {
            background: #6a11cb;
            color: #fff;
            border-color: #6a11cb;
        }

        .delete-selected-btn {
            display: block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .delete-selected-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Display</h1>

        <!-- Search Form -->
        <form action="/search" method="get" class="search-form">
            <input 
                type="text" 
                name="search" 
                placeholder="Search by name" 
                value="{{ @$search }}"
            >
            <button type="submit">Search</button>
        </form>

        <!-- Delete Multiple Form (Table Inside Form) -->
        <form action="/delete-multi" method="POST">
            @csrf
        
         

            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Created at</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $user)
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="{{ $user->id }}"></td>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->created_at }}</td>
                        <td class="actions">
                            <a class="action-btn edit-btn" href="{{ '/edit/' . $user->id }}">Edit</a>
                            <a class="action-btn delete-btn" href="{{ '/delete/' . $user->id }}">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="delete-selected-btn">Delete Selected</button>
        </form>

        <!-- Pagination -->
        <div class="pagination">
            {{ $data->links('pagination::bootstrap-4') }}
        </div>
    </div>
</body>
</html>
