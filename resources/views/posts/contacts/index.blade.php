<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Messages</h1>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Kontak</th>
                            <th class="p-4">Subjek</th>
                            <th class="p-4">Waktu Kirim</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr class="border-t">
                                <td class="p-4">
                                    <a href="{{ route('admin.contacts.show', $contact) }}"
                                       class="text-blue-600 hover:underline">
                                        {{ $contact->name }}
                                    </a>
                                </td>
                                <td class="p-4">{{ $contact->email }}</td>
                                <td class="p-4">{{ $contact->subject }}</td>
                                <td class="p-4">
                                    {{ $contact->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="p-4">
                                    @if ($contact->is_read)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Sudah dibaca
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                            Belum dibaca
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a
                                            href="{{ route('admin.contacts.show', $contact) }}"
                                            class="inline-flex items-center whitespace-nowrap rounded bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700"
                                        >
                                            Lihat Pesan
                                        </a>
                                        <form
                                            action="{{ route('admin.contacts.destroy', $contact) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center whitespace-nowrap rounded bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    Belum ada pesan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $contacts->links() }}
        </div>
    </div>
</x-app-layout>