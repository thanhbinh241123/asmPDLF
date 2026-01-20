<?php

use Illuminate\Http\Request;
use Illuminate\Support\Str;

public function create()
{
    return view('categories.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required'
    ]);

    Category::create([
        'name' => $request->name,
        'slug' => \Str::slug($request->name)
    ]);

    return redirect('/categories')->with('success', 'Thêm danh mục thành công');
}

