<x-guest-layout>
    <div class="bg-cover bg-center bg-fixed min-h-screen flex items-center justify-center" style="background-image: url('https://picsum.photos/1920/1080')">
    <!-- Overlay biar teks lebih jelas -->
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>

    <!-- Card Login -->
    <div class="relative bg-white bg-opacity-95 mx-4 p-8 rounded-xl shadow-2xl w-full max-w-md">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Login</h1>

        <form>
            <!-- Email -->
            <div class="mb-4">
                <label class="block font-semibold text-gray-700 mb-2" for="email">
                    Email Address
                </label>
                <input
                    class="border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-400"
                    id="email" type="email" placeholder="Enter your email address" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block font-semibold text-gray-700 mb-2" for="password">
                    Password
                </label>
                <input
                    class="border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-400"
                    id="password" type="password" placeholder="Enter your password" />
                <a class="text-sm text-blue-500 hover:underline mt-2 inline-block" href="#">
                    Forgot your password?
                </a>
            </div>

            <!-- Button -->
            <div class="mb-6">
                <button
                    class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-lg transition-transform transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    type="button">
                    Login
                </button>
            </div>
        </form>

        <!-- Register -->
        <p class="text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-500 font-semibold hover:underline">Register now</a>
        </p>
    </div>
</div>

</x-guest-layout>