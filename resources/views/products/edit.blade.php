<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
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
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen">
    <div class="min-h-screen">
        <header class="backdrop-blur-md bg-white/10 border-b border-white/10">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black gradient-text">Edit Book</h1>
                        <p class="text-gray-400 text-sm mt-2">Update book information</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm text-purple-400 hover:text-purple-300 transition font-semibold">← Back</a>
                </div>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-8">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl">
                        <ul class="text-sm text-red-300 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Book Title</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Author</label>
                            <input type="text" name="author" value="{{ old('author', $product->author) }}" required
                                class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Genre</label>
                                <input type="text" name="genre" value="{{ old('genre', $product->genre) }}" required
                                    class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">ISBN</label>
                                <input type="text" name="isbn" value="{{ old('isbn', $product->isbn) }}"
                                    class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Price (₱ Peso)</label>
                            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required
                                class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
                            <textarea name="description" rows="4"
                                class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-purple-500 focus:outline-none transition">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Book Cover Image</label>
                            @if($product->image)
                                <div class="mb-4">
                                    <img src="{{ asset($product->image) }}" alt="Current Cover" class="w-32 h-40 object-cover rounded-lg border border-white/20 shadow-lg">
                                    <p class="text-xs text-gray-400 mt-2">Current cover</p>
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*"
                                class="w-full bg-white/5 border border-white/20 rounded-lg px-4 py-3 text-white file:mr-3 file:bg-amber-600 file:text-white file:border-0 file:rounded file:px-4 file:py-2 file:cursor-pointer hover:file:bg-amber-700 transition">
                            <p class="text-xs text-gray-400 mt-2">Leave empty to keep current image</p>
                        </div>

                        <div class="flex items-center gap-3 pt-4">
                            <button type="submit" class="btn-gradient text-white font-semibold py-3 px-8 rounded-lg">
                                Save Changes
                            </button>
                            <a href="{{ route('products.index') }}" class="text-sm text-gray-400 hover:text-gray-300 transition">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
