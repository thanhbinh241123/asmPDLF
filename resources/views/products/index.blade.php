<h1>Danh sách sản phẩm</h1>

<a href="/products/create">+ Thêm sản phẩm</a>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Giá</th>
    <th>Danh mục</th>
    <th>Hành động</th>
</tr>

@foreach($products as $p)
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->price }}</td>
    <td>{{ $p->category->name }}</td>
    <td>
        <a href="/products/edit/{{ $p->id }}">Sửa</a> |
        <a href="/products/delete/{{ $p->id }}"
           onclick="return confirm('Xóa?')">Xóa</a>
    </td>
</tr>
@endforeach

</table>
