<?php

namespace App\Http\Controllers;

use App\Models\MyItem;
use Illuminate\Http\Request;

class MyItemController extends Controller
{
    public function index()
    {
        // $myItem = MyItem::all();
        $myItem = [];
        return view('myItem.index', compact('myItem'));

    }

    public function create()
    {
        return view('myItem.create');

    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        return view('myItem.edit');
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
