<h2>Sửa sản phẩm</h2>

<form action="/products/update/{{ $product->id }}" method="POST">
@csrf

Tên sản phẩm:<br>
<input type="text" name="name" value="{{ $product->name }}"><br><br>

Giá:<br>
<input type="text" name="price" value="{{ $product->price }}"><br><br>

Danh mục:<br>
<select name="category_id">
@foreach($categories as $cat)
    <option value="{{ $cat->id }}"
        {{ $cat->id == $product->category_id ? 'selected' : '' }}>
        {{ $cat->name }}
    </option>
@endforeach
</select><br><br>

<button type="submit">Cập nhật</button>
</form>
