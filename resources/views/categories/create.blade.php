<!DOCTYPE html>
<html>
<head>
    <title>Thêm danh mục</title>
</head>
<body>

<h2>Thêm danh mục</h2>

<form action="/categories/store" method="POST">
    @csrf

    <label>Tên danh mục:</label><br>
    <input type="text" name="name"><br><br>

    <button type="submit">Lưu</button>
</form>

</body>
</html>
