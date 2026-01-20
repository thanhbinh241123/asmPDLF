<h2>Thêm sản phẩm</h2>

<form action="/products/store" method="POST">
@csrf

Tên sản phẩm:<br>
<input type="text" name="name"><br><br>

Giá:<br>
<input type="text" name="price"><br><br>

Danh mục:<br>
<select name="category_id">
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select><br><br>

<button type="submit">Lưu</button>
</form>
