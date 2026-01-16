<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post New Item</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        @keyframes float {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .blob { animation: float 10s infinite ease-in-out; }
        .delay-2000 { animation-delay: 2s; }
        .delay-4000 { animation-delay: 4s; }
        
        /* Custom File Input Styling */
        .file-upload-active { border-color: #3b82f6; background-color: rgba(59, 130, 246, 0.1); }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen relative overflow-x-hidden selection:bg-blue-500 selection:text-white py-12 px-4">

    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="blob absolute top-0 left-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="blob delay-2000 absolute top-1/3 right-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="blob delay-4000 absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    </div>

    <div class="relative z-10 max-w-2xl mx-auto">
        
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-semibold mb-8 transition group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Cancel & Go Back
        </a>

        <div class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl">
            
            <h1 class="text-3xl font-bold mb-2 bg-clip-text text-transparent bg-gradient-to-r from-blue-200 to-purple-200">Post New Item</h1>
            <p class="text-slate-400 mb-8">Fill in the details to help finding the owner or the item.</p>

            <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="lost" class="peer sr-only" checked>
                        <div class="p-4 rounded-xl border border-white/10 bg-slate-800/50 text-center peer-checked:bg-red-500/20 peer-checked:border-red-500 peer-checked:text-red-400 transition hover:bg-slate-800">
                            <span class="block font-bold text-lg">Lost Item</span>
                            <span class="text-xs opacity-70">I lost something</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="found" class="peer sr-only">
                        <div class="p-4 rounded-xl border border-white/10 bg-slate-800/50 text-center peer-checked:bg-emerald-500/20 peer-checked:border-emerald-500 peer-checked:text-emerald-400 transition hover:bg-slate-800">
                            <span class="block font-bold text-lg">Found Item</span>
                            <span class="text-xs opacity-70">I found something</span>
                        </div>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">What is the item?</label>
                    <input type="text" name="title" placeholder="e.g. Blue Dell Laptop, Black Wallet" required
                        class="w-full bg-slate-800/50 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Upload Photo</label>
                    <div class="relative group">
                        <input type="file" name="image" id="fileInput" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(event)">
                        
                        <div id="dropZone" class="border-2 border-dashed border-white/20 rounded-xl p-8 text-center transition group-hover:border-blue-500/50 group-hover:bg-slate-800/50">
                            <div id="placeholder" class="space-y-2">
                                <div class="mx-auto w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-blue-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-sm text-slate-400">Tap to upload image</p>
                            </div>
                            
                            <img id="preview" class="hidden w-full h-48 object-cover rounded-lg mx-auto shadow-lg">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Description (Location, Color, ID No)</label>
                    <textarea name="description" rows="3" placeholder="Found near the canteen. It has a sticker on the back..." 
                        class="w-full bg-slate-800/50 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">WhatsApp Number</label>
                        <input type="text" name="phone" placeholder="94771234567" required
                            class="w-full bg-slate-800/50 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-red-300 mb-2 flex items-center gap-2">
                            Secret PIN
                            <span class="text-xs font-normal text-red-400/70 bg-red-400/10 px-2 py-0.5 rounded-full">Don't forget this!</span>
                        </label>
                        <input type="password" name="pin" maxlength="4" placeholder="1234" required
                            class="w-full bg-red-900/20 border border-red-500/30 rounded-xl px-4 py-3 text-white placeholder-red-300/30 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-center tracking-widest font-bold">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/25 transition transform hover:scale-[1.02] active:scale-[0.98]">
                    Post Item
                </button>

            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('preview');
                const placeholder = document.getElementById('placeholder');
                
                output.src = reader.result;
                output.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>