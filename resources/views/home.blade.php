{{-- resources/views/home.blade.php --}}
<x-layouts.frontend title="Live Perwatch - Home">

    {{-- HERO SECTION --}}
    <section class="relative w-full overflow-hidden bg-white">

        <!-- Red curved background (matching logo) -->
        <div class="absolute left-0 top-0 w-[1100px] h-[1100px] bg-[#e60000]/10 rounded-full -translate-x-1/3 -translate-y-1/4"></div>

        <div class="grid lg:grid-cols-2 container mx-auto px-6 lg:px-16 py-24 relative z-10">

            {{-- LEFT SIDE --}}
            <div class="flex flex-col justify-center">
                <h3 class="text-xl text-[#e60000] font-semibold mb-2">
                    Body Spray
                </h3>

                <h1 class="text-6xl lg:text-7xl font-extrabold leading-tight text-black">
                    Live <br>
                    <span class="text-[#e60000]">Perwatch</span>
                </h1>

                <a href="/products"
                   class="inline-block mt-8 bg-[#e60000] text-white px-10 py-3 rounded-xl shadow-md hover:bg-red-700 transition text-lg font-semibold">
                    Read More
                </a>
            </div>

            {{-- RIGHT SIDE --}}
            <div class="text-center pt-10">

                {{-- Badge --}}
                <div class="w-28 h-28 mx-auto bg-[#e60000] rounded-full text-white
                    font-bold flex flex-col justify-center items-center text-lg shadow-lg">
                    No1 <br> Product
                </div>

                {{-- Bottles --}}
                <div class="flex justify-center gap-6 mt-8">
                    <img src="/images/p1.png" class="h-40 lg:h-48 drop-shadow-lg" />
                    <img src="/images/p2.png" class="h-44 lg:h-56 drop-shadow-lg" />
                    <img src="/images/p3.png" class="h-40 lg:h-48 drop-shadow-lg" />
                </div>

                {{-- Arrows --}}
                <div class="flex justify-center gap-6 mt-10">
                    <button class="w-12 h-12 rounded-full bg-[#e60000] text-white text-xl hover:bg-red-700 transition">
                        ←
                    </button>
                    <button class="w-12 h-12 rounded-full bg-[#e60000] text-white text-xl hover:bg-red-700 transition">
                        →
                    </button>
                </div>
            </div>

        </div>
    </section>



    {{-- PRODUCTS --}}
    <section id="products" class="py-16 bg-white">
        <div class="container mx-auto px-6 lg:px-16">

            <div class="flex justify-between items-end mb-8">
                <div>
                    <h3 class="text-3xl font-bold">Our Products</h3>
                    <p class="text-gray-600">Premium selection — curated scents for every mood.</p>
                </div>

                <a href="/products" class="text-black font-semibold hover:text-[#e60000] transition">
                    View All →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-52 object-cover rounded" />
                        <h5 class="mt-3 font-semibold">{{ $product->name }}</h5>
                        <div class="text-[#e60000] font-bold">৳ {{ number_format($product->price, 2) }}</div>

                        <div class="mt-3 flex gap-2">
                            <a href="/product/{{ $product->slug }}" class="px-3 py-1 border text-sm rounded">
                                View
                            </a>

                            <form method="POST" action="/cart/add/{{ $product->id }}">
                                @csrf
                                <button class="px-3 py-1 bg-[#e60000] text-white rounded text-sm">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>



    {{-- ABOUT --}}
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-16 grid md:grid-cols-2 gap-12 items-center">

            <div>
                <h4 class="text-3xl font-bold mb-4">About Live Perwatch</h4>
                <p class="text-gray-600 mb-4">
                    Live Perwatch crafts modern fragrances inspired by bold personalities.
                    We focus on premium ingredients and memorable scents that last.
                </p>
                <a href="/about" class="px-6 py-2 border rounded hover:bg-gray-100 transition">
                    Read More
                </a>
            </div>

            <div class="text-center">
                <img src="{{ asset('images/about-img.png') }}" class="max-w-md mx-auto">
            </div>

        </div>
    </section>



    {{-- WHY CHOOSE US --}}
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-16">

            <h4 class="text-3xl font-bold mb-6">Why Choose Live Perwatch</h4>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="p-6 bg-white rounded-xl shadow">
                    <h5 class="text-xl font-bold text-[#e60000] mb-2">Quality Ingredients</h5>
                    <p class="text-gray-600">Carefully selected extracts for lasting fragrance.</p>
                </div>

                <div class="p-6 bg-white rounded-xl shadow">
                    <h5 class="text-xl font-bold text-[#e60000] mb-2">Lasting Scents</h5>
                    <p class="text-gray-600">Formulated for longevity — a scent that stays with you.</p>
                </div>

                <div class="p-6 bg-white rounded-xl shadow">
                    <h5 class="text-xl font-bold text-[#e60000] mb-2">Premium Packaging</h5>
                    <p class="text-gray-600">Designed to look luxurious and modern on your shelf.</p>
                </div>

            </div>

        </div>
    </section>



    {{-- TESTIMONIALS --}}
    <section class="py-20 bg-gray-100">
        <div class="container mx-auto px-6 lg:px-16">

            <h4 class="text-3xl font-bold mb-6">What Customers Say</h4>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 bg-white rounded-xl shadow">
                    <p>"Amazing scent and long lasting — I get compliments every time!"</p>
                    <strong class="block mt-3">- Amina</strong>
                </div>

                <div class="p-6 bg-white rounded-xl shadow">
                    <p>"Premium feel, great packaging. Highly recommended."</p>
                    <strong class="block mt-3">- Rafi</strong>
                </div>

                <div class="p-6 bg-white rounded-xl shadow">
                    <p>"Fast shipping and the fragrance is unique. Love it."</p>
                    <strong class="block mt-3">- Sohana</strong>
                </div>
            </div>

        </div>
    </section>

</x-layouts.frontend>
