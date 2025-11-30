<x-layouts.frontend title="All Products">

    <section class="px-6 py-12">

        <!-- LAYOUT: SIDEBAR + PRODUCTS -->
        <div class="flex flex-col lg:flex-row items-start gap-10">

            <!-- LEFT SIDEBAR (STICKY) -->
            <aside class="lg:w-1/4 w-full bg-white p-6 rounded-xl shadow-lg lg:sticky lg:top-28">

                <h2 class="text-2xl font-bold mb-6">Filters</h2>

                <form method="GET" action="/products" class="space-y-8">

                    <!-- Gender -->
                    <div>
                        <h3 class="font-semibold mb-3">Gender</h3>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="gender" value="male" @checked(request('gender')=='male')>
                            <span>Male</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="gender" value="female" @checked(request('gender')=='female')>
                            <span>Female</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="gender" value="" @checked(!request('gender'))>
                            <span>All</span>
                        </label>
                    </div>

                    <!-- Price -->
                    <div>
                        <h3 class="font-semibold mb-3">Price Range</h3>
                        <div class="flex gap-3">
                            <input type="number" name="min_price" placeholder="Min"
                                   class="w-full border rounded p-2" value="{{ request('min_price') }}">

                            <input type="number" name="max_price" placeholder="Max"
                                   class="w-full border rounded p-2" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div>
                        <h3 class="font-semibold mb-3">Sort By</h3>
                        <select name="sort" class="w-full border rounded p-2">
                            <option value="">Default</option>
                            <option value="low-high" @selected(request('sort')=='low-high')>Low → High</option>
                            <option value="high-low" @selected(request('sort')=='high-low')>High → Low</option>
                        </select>
                    </div>

                    <button class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700">
                        Apply Filters
                    </button>

                </form>
            </aside>

            <!-- RIGHT SIDE PRODUCT GRID -->
            <div class="lg:w-3/4 w-full">

                <h2 class="text-3xl font-bold mb-6">All Products</h2>

                <!-- PRODUCT GRID -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <x-product.card :product="$product" />
                    @endforeach
                </div>

                <!-- PAGINATION -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>

            </div>

        </div>

    </section>

    </x-layouts.frontend>
