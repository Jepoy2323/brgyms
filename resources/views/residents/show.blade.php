<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Resident Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-500 dark:text-gray-400">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium">{{ $resident->first_name }} {{ $resident->middle_name }} {{ $resident->last_name }}</h3>
                        <div>
                            <a href="{{ route('residents.edit', $resident) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Edit
                            </a>
                            <a href="{{ route('residents.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to List
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold mb-2">Personal Information</h4>
                            <p><strong>Full Name:</strong> {{ $resident->first_name }} {{ $resident->middle_name }} {{ $resident->last_name }}</p>
                            <p><strong>Birth Date:</strong> {{ $resident->birth_date->format('M d, Y') }}</p>
                            <p><strong>Age:</strong> {{ $resident->birth_date->age }} years old</p>
                            <p><strong>Gender:</strong> {{ ucfirst($resident->gender) }}</p>
                            <p><strong>Civil Status:</strong> {{ $resident->civil_status }}</p>
                            <p><strong>Occupation:</strong> {{ $resident->occupation ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold mb-2">Contact Information</h4>
                            <p><strong>Contact Number:</strong> {{ $resident->contact_number ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $resident->email ?? 'N/A' }}</p>
                            <p><strong>Address:</strong> {{ $resident->address }}</p>

                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="font-semibold mb-2">Timestamps</h4>
                        <p><strong>Created:</strong> {{ $resident->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $resident->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
