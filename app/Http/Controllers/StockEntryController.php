<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockEntry;

class StockEntryController extends Controller
{
    // LIST with pagination + sorting + search (for Tabulator)
    public function index(Request $request)
    {
        $query = StockEntry::with('storeBranch');

        // Search
        if ($request->search) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('item_code', 'like', "%$s%")
                ->orWhere('item_name', 'like', "%$s%")
                ->orWhere('location', 'like', "%$s%");
            });
        }

        // Sorting (removed duplicate)
        if ($request->has('sort')) {
            $allowedFields = ['id','item_code', 'item_name', 'quantity', 'location','in_stock_date'];

            foreach ($request->sort as $sort) {
                // Validate field to prevent SQL injection
                if (in_array($sort['field'], $allowedFields)) {
                    // Validate direction
                    $dir = strtolower($sort['dir']) === 'desc' ? 'desc' : 'asc';
                    $query->orderBy($sort['field'], $dir);
                }
            }
        }

        // Pagination
        $size = $request->get('size', 10);
        $page = $request->get('page', 1);
        $data = $query->paginate($size, ['*'], 'page', $page);

        return response()->json([
            'last_page' => $data->lastPage(),
            'data'      => $data->items(),
        ]);
    }

    // BULK STORE
    public function store(Request $request) {
        $entries = $request->input('entries');
        foreach ($entries as $entry) {
            StockEntry::create([
                'item_code'       => $entry['item_code'],
                'item_name'       => $entry['item_name'],
                'quantity'        => $entry['quantity'],
                'location'        => $entry['location'],
                'store_branch_id' => $entry['store_branch_id'],
                'in_stock_date'   => $entry['in_stock_date'],
            ]);
        }
        return response()->json(['message' => 'Stock entries saved successfully']);

    }

    public function destroy($id)
    {
        StockEntry::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
