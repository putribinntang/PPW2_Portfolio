<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Messages</h1>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Subjek</th>
                        <th class="p-4">Waktu Kirim</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($contacts as $contact)
                        <tr class="border-t">
                            <td class="p-4">
                                <a href="{{ route('post.contacts.show', $contact) }}"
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $contacts->links() }}
        </div>
    </div>
</x-app-layout>