<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Form Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 p-6">
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-semibold mb-4">Form Pemesanan</h1>

        @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="mt-1 block w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 block w-full border rounded p-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Alamat</label>
                <textarea name="address" class="mt-1 block w-full border rounded p-2">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Produk</label>
                <input type="text" name="product" value="{{ old('product') }}" required class="mt-1 block w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Jumlah</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required class="mt-1 block w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium">Total Harga (contoh: 150000.00)</label>
                    <input type="text" name="total_price" value="{{ old('total_price') }}" required class="mt-1 block w-full border rounded p-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Catatan</label>
                <textarea name="notes" class="mt-1 block w-full border rounded p-2">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Kirim Pesanan</button>
            </div>
        </form>
    </div>
</body>

</html>