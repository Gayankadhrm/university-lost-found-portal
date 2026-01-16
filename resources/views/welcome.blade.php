<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Portal - Glass Edition</title>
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
        .blob {
            animation: float 10s infinite ease-in-out;
        }
        .delay-2000 { animation-delay: 2s; }
        .delay-4000 { animation-delay: 4s; }

        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen relative overflow-x-hidden selection:bg-blue-500 selection:text-white">

    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="blob absolute top-0 left-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="blob delay-2000 absolute top-0 right-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="blob delay-4000 absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    </div>

    <nav class="fixed w-full z-50 top-0 start-0 border-b border-white/10 bg-slate-900/30 backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between p-4">
            <a href="/" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-xl font-bold shadow-lg shadow-blue-500/20">U</div>
                <span class="self-center text-2xl font-semibold whitespace-nowrap tracking-tight">Uni<span class="text-blue-400">Portal</span></span>
            </a>
            <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                <a href="{{ route('post.create') }}" class="text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 focus:ring-4 focus:outline-none focus:ring-blue-800 font-medium rounded-full text-sm px-6 py-2.5 text-center shadow-lg shadow-blue-500/30 transition-all hover:scale-105">
                    + Post Item
                </a>
            </div>
        </div>
    </nav>

    <div class="relative z-10 pt-32 pb-12 px-4 max-w-7xl mx-auto">
        
        <div class="text-center mb-16 space-y-4">
            <h1 class="text-5xl md:text-6xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-200 via-white to-purple-200 pb-2">
                Lost it? Find it.
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto">
                The modern way to track lost and found items inside the university.
            </p>

            <form action="{{ route('home') }}" method="GET" class="max-w-xl mx-auto mt-8 relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full blur opacity-25 group-hover:opacity-75 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative flex items-center bg-slate-800 rounded-full border border-white/10 shadow-2xl overflow-hidden">
                    <div class="grid place-items-center h-full w-12 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input class="peer h-full w-full outline-none text-sm text-white bg-transparent pr-2 py-4" type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search for Laptops, IDs, Bottles..." />
                    
                    @if(request('search'))
                        <a href="{{ route('home') }}" class="mr-4 text-xs text-slate-400 hover:text-white">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl blur opacity-0 group-hover:opacity-50 transition duration-500"></div>
                
                <div class="relative h-full bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2">
                    
                    <div class="relative h-52 overflow-hidden">
                        <img src="{{ asset('uploads/'.$post->image) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                        
                        <span class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg border border-white/20 backdrop-blur-md
                            {{ $post->type == 'lost' ? 'bg-red-500/80 text-white' : 'bg-emerald-500/80 text-white' }}">
                            {{ $post->type }}
                        </span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $post->title }}</h3>
                        <p class="text-slate-400 text-sm line-clamp-2 mb-4 flex-1">{{ $post->description }}</p>

                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-white/5">
                            <span class="text-xs text-slate-500">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('post.show', $post->id) }}" class="text-blue-400 text-sm font-semibold hover:text-blue-300 flex items-center gap-1 transition-colors">
                                View Details <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($posts->isEmpty())
        <div class="text-center py-20 bg-white/5 rounded-3xl border border-white/10 backdrop-blur-sm mt-8">
            <h3 class="text-xl text-white font-bold mb-2">No Items Found</h3>
            <p class="text-slate-400">Try searching for something else or post a new item.</p>
        </div>
        @endif

    </div>

</body>
</html>