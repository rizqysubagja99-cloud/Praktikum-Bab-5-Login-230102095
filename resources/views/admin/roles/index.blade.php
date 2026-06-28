{{-- File: resources/views/admin/roles/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Role
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Pesan sukses --}}
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-lg">Daftar Role</h3>
                    <a href="{{ route('admin.roles.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Add Role
                    </a>
                </div>

                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Role Name</th>
                            <th class="p-3">Permissions</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $index => $role)
                            <tr class="border-b">
                                <td class="p-3">{{ $index + 1 }}</td>
                                <td class="p-3">{{ $role->name }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                        {{ $role->permissions->count() }} permission
                                    </span>
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                       class="text-blue-600 hover:underline">Edit</a>

                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                                          class="inline-block ml-2"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
