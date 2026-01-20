<!DOCTYPE html>
<html>
<head>
    <title>Sửa danh mục</title>
</head>
<body>

<h2>Sửa danh mục</h2>

<form action="/categories/update/{{ $category->id }}" method="POST">
    @csrf

    <label>Tên danh mục:</label><br>
    <input type="text" name="name" value="{{ $category->name }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>

</body>
</html>
