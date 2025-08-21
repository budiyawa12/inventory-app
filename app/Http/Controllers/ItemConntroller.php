<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemConntroller extends Controller
{
    public function index()
    {
        $items = Item::all();

        return inertia('Items/index', [
            'items' => $items,
        ]);
    }
}
