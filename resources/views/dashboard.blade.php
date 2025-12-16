<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
    <h3 class="text-3xl font-bold text-indigo-500 mb-2">¡Hola, {{ Auth::user()->name }}! 👋</h3>
    <p class="text-lg">Bienvenido a tu panel de control personalizado.</p>
    <div class="mt-4 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
        <p class="text-sm">📧 Tu correo registrado es: <span class="font-bold">{{ Auth::user()->email }}</span></p>
        <p class="text-sm">📅 Fecha de ingreso: {{ date('d-m-Y') }}</p>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
