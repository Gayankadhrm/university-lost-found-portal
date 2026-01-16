<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Portal (Basic)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Lost & Found Items</h1>
            <a href="{{ route('post.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add New Post</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <div class="bg-white border p-4 rounded shadow-sm">
                <img src="{{ asset('uploads/'.$post->image) }}" class="w-full h-48 object-cover mb-4 rounded">
                <span class="text-xs font-bold px-2 py-1 rounded {{ $post->type == 'lost' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                    {{ strtoupper($post->type) }}
                </span>
                <h2 class="text-lg font-bold mt-2">{{ $post->title }}</h2>
                <a href="{{ route('post.show', $post->id) }}" class="text-blue-500 text-sm mt-3 block underline">View Details</a>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>