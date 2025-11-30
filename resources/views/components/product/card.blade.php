@props(['product'])

<div class="bg-white rounded-xl border shadow-sm hover:shadow-xl transition-all p-4">

    <!-- Image -->
    <div class="bg-gray-50 rounded-xl p-4 flex justify-center">
        <img src="{{ asset('storage/' . $product->image) }}"
             class="h-40 object-contain drop-shadow-md" />
    </div>

    <!-- Name -->
    <h3 class="mt-4 font-semibold text-lg text-gray-900">
        {{ $product->name }}
    </h3>

    <!-- Price -->
    <p class="text-red-600 font-bold text-xl mt-1">
        ৳ {{ number_format($product->price) }}
    </p>

    <!-- Buttons -->
    <div class="flex gap-3 mt-4">

        <!-- View Button -->
        <a href="/product/{{ $product->slug }}"
           class="flex-1 text-center border border-gray-400 text-gray-700 py-2 rounded-lg hover:bg-gray-100 transition">
            View
        </a>

        <!-- Add to Cart -->
        <form action="/cart/add/{{ $product->id }}" method="POST" class="flex-1">
            @csrf
            <button class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                Add to Cart
            </button>
        </form>

    </div>

</div>
