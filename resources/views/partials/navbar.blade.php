<nav class="w-full bg-white shadow-sm fixed top-0 left-0 z-50">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo -->
        <a href="/" class="flex items-center gap-2">
            <img src="{{ asset('images/live-logo.png') }}" class="h-10" alt="Live Perwatch Logo">
        </a>

        <!-- Desktop Menu -->
        <ul class="hidden md:flex items-center gap-8 font-medium">
            <li><a href="/" class="hover:text-red-600">Home</a></li>
            <li><a href="/products" class="hover:text-red-600">Products</a></li>
            <li><a href="/about" class="hover:text-red-600">About</a></li>
            <li><a href="/blog" class="hover:text-red-600">Blog</a></li>
            <li><a href="/contact" class="hover:text-red-600">Contact</a></li>
        </ul>

        <!-- Right Section -->
        <div class="flex items-center gap-4">

            @guest
                <a href="/login" class="hidden md:block font-semibold hover:text-red-600">Login</a>
                <a href="/register" class="hidden md:block font-semibold hover:text-red-600">Register</a>
            @endguest

            @auth
                <span class="hidden md:block font-semibold">
                    Hi, {{ auth()->user()->name }}
                </span>
                <form action="/logout" method="POST" class="hidden md:block">
                    @csrf
                    <button class="text-red-600 font-semibold hover:underline">Logout</button>
                </form>
            @endauth

            <!-- Cart Icon -->
            <a href="/cart">
                <img src="/images/bag.png" class="h-6" alt="Cart">
            </a>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn"
                class="md:hidden text-3xl font-bold text-gray-700">
                ☰
            </button>
        </div>

    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu"
         class="md:hidden hidden bg-white border-t p-4 space-y-3">

        <a href="/" class="block py-2 hover:text-red-600">Home</a>
        <a href="/products" class="block py-2 hover:text-red-600">Products</a>
        <a href="/about" class="block py-2 hover:text-red-600">About</a>
        <a href="/blog" class="block py-2 hover:text-red-600">Blog</a>
        <a href="/contact" class="block py-2 hover:text-red-600">Contact</a>

        @guest
            <a href="/login" class="block py-2 font-semibold hover:text-red-600">Login</a>
            <a href="/register" class="block py-2 font-semibold hover:text-red-600">Register</a>
        @endguest

        @auth
            <div class="py-2 font-semibold">Hi, {{ auth()->user()->name }}</div>
            <form action="/logout" method="POST">
                @csrf
                <button class="text-red-600 font-semibold">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<script>
document.getElementById("mobileMenuBtn").onclick = function () {
    document.getElementById("mobileMenu").classList.toggle("hidden");
};
</script>
