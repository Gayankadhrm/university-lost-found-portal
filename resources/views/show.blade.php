<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        /* Animation Styles */
        @keyframes float {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .blob { animation: float 10s infinite ease-in-out; }
        .delay-2000 { animation-delay: 2s; }
        .delay-4000 { animation-delay: 4s; }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen relative overflow-x-hidden selection:bg-blue-500 selection:text-white py-12 px-4">

    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="blob absolute top-0 left-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="blob delay-2000 absolute top-1/3 right-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="blob delay-4000 absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto">
        
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-semibold mb-8 transition group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Feed
        </a>

        <div class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
            
            <div class="relative h-80 md:h-96">
                <img src="{{ asset('uploads/'.$post->image) }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent"></div>
                
                <span class="absolute top-6 right-6 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider shadow-lg border border-white/20 backdrop-blur-md
                    {{ $post->type == 'lost' ? 'bg-red-500/80 text-white' : 'bg-emerald-500/80 text-white' }}">
                    {{ $post->type }} Item
                </span>
            </div>

            <div class="p-8 md:p-12 -mt-12 relative z-20">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center gap-2 text-slate-400 text-sm mb-10 border-b border-white/10 pb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Posted {{ $post->created_at->diffForHumans() }}</span>
                </div>

                <div class="text-lg text-slate-300 leading-relaxed mb-12">
                    {{ $post->description }}
                </div>

                <div class="bg-gradient-to-r from-blue-600/20 to-purple-600/20 border border-blue-500/30 p-6 rounded-2xl backdrop-blur-sm mb-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                            </svg>
                            Can you help?
                        </h3>
                        <p class="text-blue-200 text-sm">Contact the owner or finder directly via WhatsApp.</p>
                    </div>
                    
                    <a href="https://wa.me/{{ $post->whatsapp_link }}?text={{ urlencode('Hi, I saw your post regarding ' . $post->title . ' on the Campus Portal.') }}" 
                        target="_blank" 
                        class="group flex items-center gap-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform w-full md:w-auto justify-center">
                        Chat on WhatsApp
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <div class="bg-red-900/10 border border-red-500/20 p-6 rounded-2xl backdrop-blur-sm">
                    <h4 class="text-red-400 font-bold mb-2 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Owner Zone
                    </h4>
                    <p class="text-slate-500 text-sm mb-4">Is this item resolved? Enter your 4-digit PIN to remove this post.</p>
                    
                    <form action="{{ route('post.delete', $post->id) }}" method="POST" class="flex flex-wrap gap-3">
                        @csrf
                        <input type="password" name="pin_check" placeholder="Enter PIN" maxlength="4" 
                               class="bg-slate-800 border border-white/10 text-white placeholder-slate-500 rounded-xl py-3 px-4 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition flex-grow md:flex-grow-0" required>
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-red-500/30 flex-grow md:flex-grow-0">
                            Delete Post
                        </button>
                    </form>

                    @if(session('error'))
                        <p class="text-red-400 text-sm mt-3 font-bold flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ session('error') }}
                        </p>
                    @endif
                </div>

            </div>
        </div>
    </div>

</body>
</html>