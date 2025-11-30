<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            Add New Product
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

            <form action="{{ url('/admin/products') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Product Name --}}
                <div class="mb-5">
                    <label class="block font-semibold mb-1">Product Name</label>
                    <input type="text" name="name"
                           class="w-full border border-gray-300 p-3 rounded-lg focus:ring-red-500 focus:border-red-500"
                           required>
                </div>

                {{-- Description --}}
                <div class="mb-5">
                    <label class="block font-semibold mb-1">Description</label>
                    <textarea name="description"
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-red-500 focus:border-red-500 h-28"></textarea>
                </div>

                {{-- Price --}}
                <div class="mb-5">
                    <label class="block font-semibold mb-1">Price (BDT)</label>
                    <input type="number" name="price" step="0.01"
                           class="w-full border border-gray-300 p-3 rounded-lg focus:ring-red-500 focus:border-red-500"
                           required>
                </div>

                {{-- Stock --}}
                <div class="mb-5">
                    <label class="block font-semibold mb-1">Stock</label>
                    <input type="number" name="stock"
                           class="w-full border border-gray-300 p-3 rounded-lg focus:ring-red-500 focus:border-red-500"
                           required>
                </div>

                {{-- Gender --}}
                <div class="mb-5">
                    <label class="block font-semibold mb-1">Gender</label>
                    <select name="gender"
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-red-500 focus:border-red-500"
                        required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                {{-- Product Image --}}
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Product Image</label>
                    <input type="file" name="image"
                           class="w-full border border-gray-300 p-2 rounded-lg">
                </div>

                {{-- Submit --}}
                <button class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                    Save Product
                </button>

            </form>

        </div>
    </div>
</x-app-layout>
