<h2>➕ إضافة منتج</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('produits.store') }}">
    @csrf
    <input type="text" name="name" placeholder="اسم المنتج" required>
    <input type="number" name="stock" placeholder="الكمية" required>
    <input type="number" step="0.01" name="price" placeholder="السعر (MAD)" required>
    <button type="submit">إضافة</button>
</form>
