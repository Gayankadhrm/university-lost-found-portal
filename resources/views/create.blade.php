<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6 border-b pb-2">Submit Item</h2>
        
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block font-bold">Type:</label>
                <select name="type" class="w-full border p-2 rounded">
                    <option value="lost">Lost</option>
                    <option value="found">Found</option>
                </select>
            </div>
            <div>
                <label class="block font-bold">Item Name:</label>
                <input type="text" name="title" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-bold">Description:</label>
                <textarea name="description" class="w-full border p-2 rounded"></textarea>
            </div>
            <div>
                <label class="block font-bold">Photo:</label>
                <input type="file" name="image" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-bold">WhatsApp Number:</label>
                <input type="text" name="phone" class="w-full border p-2 rounded" placeholder="947..." required>
            </div>
            <div>
                <label class="block font-bold text-red-600">Secret PIN (4 Digits):</label>
                <input type="password" name="pin" maxlength="4" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold w-full">Submit Post</button>
            <a href="{{ route('home') }}" class="block text-center text-gray-500 mt-4 underline">Cancel</a>
        </form>
    </div>
</body>
</html>