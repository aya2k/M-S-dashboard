<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OurClient;
use Illuminate\Http\Request;

class OurClientController extends Controller
{
    // ✅ عرض جميع العملاء
    public function index()
    {
        $clients = OurClient::latest()->get();
        return response()->json($clients);
    }

    // ✅ إنشاء عميل جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('assets/our_clients/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->file('image')->move($destinationPath, $fileName);
            $validated['image'] = 'assets/our_clients/' . $fileName;
        }

        $client = OurClient::create($validated);

        return response()->json([
            'message' => 'Client created successfully ✅',
            'data' => $client,
        ]);
    }

    // ✅ عرض عميل محدد
    public function show($id)
    {
        $client = OurClient::findOrFail($id);
        return response()->json($client);
    }

    // ✅ تعديل عميل
    public function update(Request $request, $id)
    {
        $client = OurClient::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($client->image && file_exists(public_path($client->image))) {
                unlink(public_path($client->image));
            }

            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('assets/our_clients/');
            $request->file('image')->move($destinationPath, $fileName);
            $validated['image'] = 'assets/our_clients/' . $fileName;
        }

        $client->update($validated);

        return response()->json([
            'message' => 'Client updated successfully ✅',
            'data' => $client,
        ]);
    }

    // ✅ حذف عميل
    public function destroy($id)
    {
        $client = OurClient::findOrFail($id);

        if ($client->image && file_exists(public_path($client->image))) {
            unlink(public_path($client->image));
        }

        $client->delete();

        return response()->json(['message' => 'Client deleted successfully ']);
    }
}
