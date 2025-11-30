<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Product</h2>
    </x-slot>

    <div class="py-6 px-4">
        <div class="bg-white p-6 rounded shadow">

            <form action="{{ url('/admin/products/' . $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Product Name -->
                <div class="mb-4">
                    <label class="block font-medium">Product Name</label>
                    <input type="text" name="name"
                           value="{{ $product->name }}"
                           class="w-full border p-2 rounded" required>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block font-medium">Description</label>
                    <textarea name="description"
                              class="w-full border p-2 rounded">{{ $product->description }}</textarea>
                </div>

                <!-- Price -->
                <div class="mb-4">
                    <label class="block font-medium">Price (BDT)</label>
                    <input type="number" name="price"
                           value="{{ $product->price }}" step="0.01"
                           class="w-full border p-2 rounded" required>
                </div>

                <!-- Stock -->
                <div class="mb-4">
                    <label class="block font-medium">Stock</label>
                    <input type="number" name="stock"
                           value="{{ $product->stock }}"
                           class="w-full border p-2 rounded" required>
                </div>

                <!-- Gender (NEW) -->
                <div class="mb-4">
                    <label class="block font-medium">Gender</label>

                    <select name="gender" class="w-full border p-2 rounded" required>
                        <option value="">Select Gender</option>

                        <option value="male" {{ $product->gender === 'male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="female" {{ $product->gender === 'female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="unisex" {{ $product->gender === 'unisex' ? 'selected' : '' }}>
                            Unisex
                        </option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div class="mb-4">
                    <label class="block font-medium">Product Image</label>
                    <input type="file" name="image" class="w-full">

                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="h-20 mt-3 rounded">
                    @endif
                </div>

                <!-- Submit -->
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update Product
                </button>

            </form>

        </div>
    </div>
</x-app-layout>
