<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}

                    <hr class="my-4 border-gray-300 dark:border-gray-700">

                    <h2 class="text-lg font-semibold mt-4">Perkenalan Siswa</h2>
                    <p>Nama: Muhamad Hafidh Khoerullah</p>
                    <p>Kelas: XI PPLG 3</p>
                    <p>Jurusan: Pengembangan Perangkat Lunak dan Gim</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>