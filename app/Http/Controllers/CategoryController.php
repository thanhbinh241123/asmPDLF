<?php
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('categories.edit', compact('category'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required'
    ]);

    $category = Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'slug' => Str::slug($request->name)
    ]);

    return redirect('/categories')->with('success', 'Cập nhật thành công');
}

public function destroy($id)
{
    Category::findOrFail($id)->delete();
    return redirect('/categories')->with('success', 'Xóa thành công');
}

