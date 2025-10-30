<x-app-layout>
    <div class="p-6 text-gray-900 dark:text-gray-100">
        <h1 class="text-2xl font-bold mb-4">Selamat Datang di Halaman Admin</h1>
        <p>Halo, {{ Auth::user()->name }} 👋</p>
    </div>
</x-app-layout>
