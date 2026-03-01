<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 500px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        input:focus, textarea:focus {
            outline: none;
            border: 1px solid #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            font-size: 12px;
            margin-top: 3px;
        }
        .errors {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 20px;
        }
        .errors ul {
            margin: 0;
            padding-left: 20px;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 30px;">Edit Product</h2>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Product Name:</label>
        <input type="text" name="name" value="{{ $product->name }}" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Description:</label>
        <textarea name="description">{{ $product->description }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Quantity:</label>
        <input type="number" name="quantity" value="{{ $product->quantity }}" required>
        @error('quantity')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update Product</button>

    </form>

        <br>
        <div style="text-align: center;">
            <a href="{{ route('products.index') }}">← Back to Product List</a>
        </div>
    </div>
</body>
</html>
