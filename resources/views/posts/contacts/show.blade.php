<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Detail Pesan</h1>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="mb-4">
                <p class="text-gray-500">Nama</p>
                <p class="font-semibold">{{ $contact->name }}</p>
            </div>

            <div class="mb-4">
                <p class="text-gray-500">Kontak</p>
                <p class="font-semibold">{{ $contact->email }}</p>
            </div>

            <div class="mb-4">
                <p class="text-gray-500">Subjek</p>
                <p class="font-semibold">{{ $contact->subject }}</p>
            </div>

            <div class="mb-4">
                <p class="text-gray-500">Isi Pesan</p>
                <p class="whitespace-pre-line">{{ $contact->message }}</p>
            </div>

            <a href="{{ route('admin.contacts.index') }}"
               class="text-blue-600 hover:underline">
                Kembali ke Messages
            </a>
        </div>
    </div>
</x-app-layout>