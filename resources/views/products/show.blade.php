<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Book Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            box-shadow: 0 15px 40px -8px rgba(102, 126, 234, 0.6);
            transform: translateY(-2px);
        }
        .delete-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
        }
        .delete-modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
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
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black gradient-text">Book Details</h1>
                        <p class="text-gray-400 text-sm mt-2">View full information</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm text-purple-400 hover:text-purple-300 transition font-semibold">← Back to Library</a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Book Cover -->
                <div class="md:col-span-1">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl overflow-hidden sticky top-24">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover">
                        @else
                            <div class="w-full h-96 bg-gradient-to-br from-blue-500/30 via-purple-500/20 to-pink-500/30 flex items-center justify-center">
                                <svg class="w-32 h-32 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="p-6 text-center border-t border-white/20">
                            <p class="text-xl font-bold gradient-text">₱{{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Book Information -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Title -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-8">
                        <h2 class="text-4xl font-black text-white mb-4">{{ $product->name }}</h2>
                        <p class="text-amber-300 text-xl font-semibold">by {{ $product->author }}</p>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Genre -->
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6">
                            <p class="text-gray-400 text-sm font-semibold mb-2">GENRE</p>
                            <p class="text-white text-2xl font-bold">{{ $product->genre }}</p>
                        </div>

                        <!-- ISBN -->
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6">
                            <p class="text-gray-400 text-sm font-semibold mb-2">ISBN</p>
                            <p class="text-white text-lg font-mono">{{ $product->isbn ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($product->description)
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-8">
                            <p class="text-gray-400 text-sm font-semibold mb-4">DESCRIPTION</p>
                            <p class="text-gray-200 text-lg leading-relaxed">{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Key Information -->
                    <div class="bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-2xl p-8 border border-purple-500/30">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Book ID</p>
                                <p class="text-white text-xl font-bold">#{{ $product->id }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Status</p>
                                <p class="text-emerald-400 text-xl font-bold">Available</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <a href="{{ route('products.edit', $product) }}" class="flex-1 btn-gradient text-white font-bold py-4 px-6 rounded-lg transition text-center">
                            ✎ Edit Book
                        </a>
                        <button onclick="openDeleteModal()" class="flex-1 bg-red-500/20 hover:bg-red-500/40 text-red-300 font-bold py-4 px-6 rounded-lg transition border border-red-500/30">
                            🗑 Delete Book
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="delete-modal">
        <div class="modal-content bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 max-w-md w-full mx-4">
            <div class="text-center spacing-y-4">
                <!-- Icon -->
                <div class="inline-flex items-center justify-center w-16 h-16 bg-red-500/20 border border-red-500/30 rounded-full mb-6">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <!-- Title -->
                <h3 class="text-2xl font-black text-white mb-2">Delete Book</h3>

                <!-- Message -->
                <p class="text-gray-300 mb-8">
                    Are you sure you want to delete <span class="font-bold text-amber-300">"{{ $product->name }}"</span>? This action cannot be undone.
                </p>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500/20 hover:bg-gray-500/40 text-gray-300 font-bold py-3 px-4 rounded-lg transition border border-gray-500/30">
                        Cancel
                    </button>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1">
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
        function openDeleteModal() {
            document.getElementById('deleteModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
