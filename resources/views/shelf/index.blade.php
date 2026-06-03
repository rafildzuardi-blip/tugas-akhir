<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Rak Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <x-primary-button tag="a" href="{{ route('shelf.create') }}">Tambah Data Rak</x-primary-button>
            </div>

            <x-table>
                <x-slot name="header">
                    <tr>
                        <th>#</th>
                        <th>Kode Rak</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </x-slot>
                

                @php $num=1; @endphp
                @foreach($dataRak as $item)
                    <tr>
                        <td>{{ $num++ }}</td>
                        <td>{{ $item->code }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="flex gap-2">
                            <x-primary-button tag="a" href="{{ route('shelf.edit', $item->id) }}">Edit</x-primary-button>
                            <form action="{{route('shelf.delete', $item->id)}}" method="post">
                                @csrf
                                @method('delete')
                                
                                <x-danger-button onclick="return confirm('Yakin mau Hapus?')">
                                    Hapus
                                </x-danger-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </div>
    </div>
</x-app-layout>
