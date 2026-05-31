<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        return view('menu.index', ['menuItems' => MenuItem::orderBy('item_name')->get()]);
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        MenuItem::create($data);

        return $this->respondWithAlert('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('menu.edit', ['menuItem' => $menuItem]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'item_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $menuItem->update($data);

        return $this->respondWithAlert('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->orderDetails()->delete();
        $menuItem->delete();

        return $this->respondWithAlert('success', 'Menu item deleted successfully.');
    }
}
