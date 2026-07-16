<?php

namespace App\Http\Controllers;

use App\Models\kurir;
use App\Http\Requests\kurirRequest;
use Illuminate\Http\Request;

class KurirController extends Controller
{
    public function index(Request $request)
    {
        $query = kurir::query();

        if ($request->filled('search')) {
            $searchTerms = explode(' ', $request->search);
            $query->where(function ($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $q->where('nama', 'like', "%{$term}%");
                }
            });
        }

        if ($request->filled('level')) {
            $levels = explode(',', $request->level);
            $query->whereIn('level', $levels);
        }

        $sortColumn = $request->get('sort') === 'created_at' ? 'created_at' : 'nama';
        $query->orderBy($sortColumn);

        return response()->json($query->paginate(10));
    }

    public function store(kurirRequest $request)
    {
        $kurir = kurir::create($request->validated());
        return response()->json($kurir, 201);
    }

    public function show(kurir $kurir)
    {
        return response()->json($kurir);
    }

    public function update(kurirRequest $request, kurir $kurir)
    {
        $kurir->update($request->validated());
        return response()->json($kurir);
    }

    public function destroy(kurir $kurir)
    {
        $kurir->delete();
        return response()->json(null, 204);
    }
}
