<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management - Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(102, 126, 234, 0.4);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            box-shadow: 0 15px 40px -8px rgba(102, 126, 234, 0.6);
            transform: translateY(-2px);
        }
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="backdrop-blur-md bg-white/10 border-b border-white/10 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-5xl font-black gradient-text">Book Management System</h1>
                        <p class="text-gray-400 text-sm mt-2">Discover our premium books</p>
                    </div>
                    <a href="{{ route('products.create') }}" class="btn-gradient text-white font-bold py-3 px-8 rounded-lg transition">
                        + New Book
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            @if(session('success'))
                <div class="mb-8">
                    <div class="rounded-xl bg-gradient-to-r from-green-500/20 to-emerald-500/20 p-4 border border-green-500/30 backdrop-blur-md">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-green-300">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($products as $product)
                        <div class="card-hover group bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl overflow-hidden hover:border-purple-500/50">
                            <!-- Image Container -->
                            <div class="relative h-48 bg-gradient-to-br from-blue-500/30 via-purple-500/20 to-pink-500/30 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-24 h-24 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-40 group-hover:opacity-20 transition"></div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 space-y-3">
                                <div>
                                    <h3 class="text-xl font-bold text-white mb-1 group-hover:gradient-text transition">{{ $product->name }}</h3>
                                    <p class="text-amber-300 text-sm font-semibold">by {{ $product->author }}</p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <span class="text-xs bg-purple-500/30 text-purple-300 px-2 py-1 rounded-full border border-purple-500/30">{{ $product->genre }}</span>
                                    @if($product->isbn)
                                        <span class="text-xs bg-blue-500/30 text-blue-300 px-2 py-1 rounded-full border border-blue-500/30">ISBN: {{ $product->isbn }}</span>
                                    @endif
                                </div>

                                @if($product->description)
                                    <p class="text-gray-300 text-sm line-clamp-2">{{ $product->description }}</p>
                                @endif

                                <div class="bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-lg p-3 border border-purple-500/20">
                                    <p class="text-3xl font-black gradient-text">₱{{ number_format($product->price, 2) }}</p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-3 pt-2">
                                    <a href="{{ route('products.show', $product) }}" class="flex-1 bg-blue-500/20 hover:bg-blue-500/40 text-blue-300 font-semibold py-2.5 px-4 rounded-lg text-center transition border border-blue-500/30">
                                        View
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="flex-1 bg-amber-500/20 hover:bg-amber-500/40 text-amber-300 font-semibold py-2.5 px-4 rounded-lg text-center transition border border-amber-500/30">
                                        Edit
                                    </a>
                                    <button type="button" onclick="openDeleteModal('{{ route('products.destroy', $product) }}')" class="flex-1 bg-red-500/20 hover:bg-red-500/40 text-red-300 font-semibold py-2.5 px-4 rounded-lg transition border border-red-500/30">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-24">
                    <div class="inline-block mb-6 p-6 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-full border border-purple-500/30">
                        <svg class="mx-auto h-16 w-16 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-2">No books yet</h3>
                    <p class="text-gray-400 mb-8">Start building your digital library</p>
                    <a href="{{ route('products.create') }}" class="btn-gradient text-white font-bold py-3 px-8 rounded-lg transition inline-block">
                        Add Your First Book
                    </a>
                </div>
            @endif
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed z-1000 left-0 top-0 w-full h-full bg-black/70 backdrop-blur-sm flex items-center justify-center hidden">
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 max-w-md w-full mx-4 animate-in" style="animation: slideDown 0.3s ease-out;">
            <div class="text-center space-y-4">
                <!-- Icon -->
                <div class="inline-flex items-center justify-center w-16 h-16 bg-red-500/20 border border-red-500/30 rounded-full">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <!-- Title -->
                <h3 class="text-2xl font-black text-white">Delete Book</h3>

                <!-- Message -->
                <p class="text-gray-300" id="deleteMessage">
                    Are you sure you want to delete this book? This action cannot be undone.
                </p>

                <!-- Buttons -->
                <div class="flex gap-4 pt-4">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500/20 hover:bg-gray-500/40 text-gray-300 font-bold py-3 px-4 rounded-lg transition border border-gray-500/30">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500/30 hover:bg-red-500/50 text-red-300 font-bold py-3 px-4 rounded-lg transition border border-red-500/30">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(deleteUrl) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = deleteUrl;
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
