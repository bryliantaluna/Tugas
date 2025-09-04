<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Users</h3>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">1,250</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Posts</h3>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">320</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Comments</h3>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">8,540</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Revenue</h3>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">$4,200</p>
                </div>
            </div>

            <!-- Menu Cepat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="#"
                   class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition duration-300">
                    Manage Users
                </a>
                <a href="#"
                   class="bg-gradient-to-r from-green-400 to-emerald-600 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition duration-300">
                    View Reports
                </a>
                <a href="#"
                   class="bg-gradient-to-r from-pink-500 to-rose-600 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition duration-300">
                    Settings
                </a>
            </div>

            <!-- Tabel Data -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Recent Users</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Role</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">John Doe</td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">john@example.com</td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">Admin</td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:underline">Edit</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">Jane Smith</td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">jane@example.com</td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">User</td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:underline">Edit</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
