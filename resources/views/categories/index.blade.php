@foreach($categories as $cat)
<tr>
    <td>{{ $cat->id }}</td>
    <td>{{ $cat->name }}</td>
    <td>
        <a href="/categories/edit/{{ $cat->id }}">Sửa</a> |
        <a href="/categories/delete/{{ $cat->id }}"
           onclick="return confirm('Xóa thật không?')">Xóa</a>
    </td>
</tr>
@endforeach
