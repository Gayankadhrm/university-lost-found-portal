<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <a href="{{ route('home') }}" class="text-blue-500 underline mb-4 block">&larr; Back to Home</a>
        
        <img src="{{ asset('uploads/'.$post->image) }}" class="w-full h-80 object-cover rounded mb-6">
        
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
        <p class="text-gray-500 text-sm mb-4">Posted: {{ $post->created_at->diffForHumans() }}</p>
        
        <div class="bg-gray-50 p-4 rounded border mb-6">
            <p class="text-lg">{{ $post->description }}</p>
        </div>

        <div class="flex gap-4 items-center">
            <a href="https://wa.me/{{ $post->phone }}" target="_blank" class="bg-green-500 text-white px-6 py-3 rounded font-bold">
                WhatsApp Owner
            </a>
            
            <form action="{{ route('post.delete', $post->id) }}" method="POST" class="border p-2 rounded flex gap-2">
                @csrf
                <input type="password" name="pin_check" placeholder="PIN" class="border p-1 w-20">
                <button type="submit" class="text-red-500 underline text-sm">Delete</button>
            </form>
        </div>
    </div>
</body>
</html>