<x-layouts.frontend title="Your Cart">

    <section class="px-6 py-12">

        <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>

        @if(empty($cart))
            <p>Your cart is empty.</p>
        @else
            <div class="space-y-6">
                @foreach($cart as $id => $item)
                    <div class="flex items-center gap-6 bg-white p-4 rounded-lg shadow">
                        <img src="{{ asset('storage/'.$item['image']) }}" class="h-20">

                        <div class="flex-1">
                            <h2 class="font-semibold text-lg">{{ $item['name'] }}</h2>
                            <p class="text-red-600 font-bold">৳ {{ $item['price'] }}</p>
                            <p>Qty: {{ $item['qty'] }}</p>
                        </div>

                        <a href="/cart/remove/{{ $id }}"
                           class="text-red-600 hover:underline">
                           Remove
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </section>

    </x-layouts.frontend>
