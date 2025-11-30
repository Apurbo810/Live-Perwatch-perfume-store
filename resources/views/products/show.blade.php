<x-layouts.frontend :title="$product->name">

    <section class="px-6 py-14">

        <div class="grid lg:grid-cols-2 gap-10">

            {{-- LEFT IMAGE --}}
            <div class="bg-white border rounded-xl p-6 shadow flex justify-center items-center">
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-80 h-auto object-contain drop-shadow-lg">
            </div>

            {{-- RIGHT DETAILS --}}
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>

                <p class="text-2xl font-bold text-red-600 mb-4">৳ {{ number_format($product->price) }}</p>

                <p class="text-gray-700"><strong>Gender:</strong> {{ ucfirst($product->gender) }}</p>
                <p class="text-gray-700"><strong>Stock:</strong> {{ $product->stock }}</p>

                {{-- Quantity + Add to Cart --}}
                <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-5">
                    @csrf

                    <label class="block font-semibold mb-1">Quantity</label>
                    <input type="number" name="qty" min="1" value="1"
                           class="w-24 border rounded p-2 mb-4">

                    <button class="bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg shadow">
                        Add to Cart
                    </button>
                </form>

                {{-- Short Description --}}
                <p class="text-gray-600 mt-6 leading-relaxed">
                    {{ $product->description }}
                </p>
            </div>
        </div>

        {{-- PRODUCT DESCRIPTION SECTION --}}
        <div class="mt-14">
            <h2 class="text-2xl font-bold mb-3">Product Description</h2>
            <p class="text-gray-700 leading-relaxed">
                {!! nl2br(e($product->description)) !!}
            </p>
        </div>

        {{-- RELATED PRODUCTS --}}
        <div class="mt-16">
            <h2 class="text-2xl font-bold mb-5">Related Products</h2>

            <div class="grid md:grid-cols-3 gap-6">

                @foreach ($relatedProducts as $item)
                <a href="/product/{{ $item->slug }}"
                   class="block bg-white rounded-xl border shadow hover:shadow-xl p-4 transition">

                    <div class="w-full bg-gray-50 rounded-lg p-4 flex justify-center">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="h-28 object-contain">
                    </div>

                    <h3 class="mt-3 font-semibold text-gray-900">{{ $item->name }}</h3>

                    <p class="text-red-600 font-bold">
                        ৳ {{ number_format($item->price) }}
                    </p>

                </a>
                @endforeach

            </div>
        </div>

    </section>

    </x-layouts.frontend>
