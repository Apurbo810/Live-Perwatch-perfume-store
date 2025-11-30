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
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-2 text-left">Image</th>
                        <th class="p-2 text-left">Name</th>
                        <th class="p-2 text-left">Price</th>
                        <th class="p-2 text-left">Stock</th>
                        <th class="p-2 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b">
                            <td class="p-2">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="h-12 w-12 object-cover rounded">
                                @else
                                    No Image
                                @endif
                            </td>

                            <td class="p-2">{{ $product->name }}</td>
                            <td class="p-2">{{ $product->price }} BDT</td>
                            <td class="p-2">{{ $product->stock }}</td>

                            <td class="p-2">
                                <a href="/admin/products/{{ $product->id }}/edit"
                                   class="text-blue-600">Edit</a>

                                <form action="/admin/products/{{ $product->id }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure?')"
                                      class="inline-block ml-3">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
