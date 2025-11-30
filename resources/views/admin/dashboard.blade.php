<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Products</h2>
    </x-slot>

    <div class="py-6 px-4">

        <a href="{{ url('/admin/products/create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add New Product
        </a>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 bg-white p-4 rounded shadow">

            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100 border-b border-gray-300">
                        <th class="p-3 text-left w-32">Image</th>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Price</th>
                        <th class="p-3 text-left">Stock</th>
                        <th class="p-3 text-left w-32">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b border-gray-300">

                            <!-- IMAGE (smaller + centered + fixed size) -->
                            <td class="p-3">
                                @if($product->image)
                                    <div class="w-20 h-20 rounded border bg-white flex items-center justify-center overflow-hidden">
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             class="max-w-full max-h-full object-contain" />
                                    </div>
                                @else
                                    <span class="text-gray-500">No Image</span>
                                @endif
                            </td>



                            <!-- TEXT -->
                            <td class="p-3">{{ $product->name }}</td>
                            <td class="p-3">{{ number_format($product->price, 2) }} BDT</td>
                            <td class="p-3">{{ $product->stock }}</td>

                            <!-- ACTIONS -->
                            <td class="p-3">
                                <a href="/admin/products/{{ $product->id }}/edit"
                                   class="text-blue-600 hover:underline">Edit</a>

                                <form action="/admin/products/{{ $product->id }}"
                                      method="POST"
                                      class="inline-block ml-3"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
