<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laravel POS Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-6">
                        Welcome, {{ Auth::user()->name }}!
                    </p>

                    <div class="flex gap-4">
                        <a href="{{ route('customers.index') }}"
                           class="text-blue-600 underline">
                            Manage Customers
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="text-blue-600 underline">
                            Manage Users
                        </a>

                        <a href="{{ route('about') }}"
                           class="text-blue-600 underline">
                            About
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>