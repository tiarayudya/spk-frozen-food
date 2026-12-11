<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function tampil(): JsonResponse
    {
        try {
            $categories = Category::orderBy('id')->get();

            return response()->json($categories);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function simpan(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $id = $request->input('id');

        if ($name === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Nama kategori tidak boleh kosong',
            ], 400);
        }

        try {
            $duplicateQuery = Category::whereRaw('LOWER(name) = ?', [strtolower($name)]);
            if (!empty($id)) {
                $duplicateQuery->where('id', '!=', $id);
            }

            if ($duplicateQuery->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kategori sudah ada',
                ], 409);
            }

            if (empty($id)) {
                $category = Category::create(['name' => $name]);
            } else {
                $category = Category::findOrFail($id);
                $oldName = $category->name;
                $category->update(['name' => $name]);
                Product::where('category', $oldName)->update(['category' => $name]);
            }

            return response()->json([
                'status' => 'success',
                'data' => $category,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function hapus(Request $request): JsonResponse
    {
        $id = $request->input('id');

        if (empty($id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID kategori tidak ditemukan',
            ], 400);
        }

        try {
            Category::where('id', $id)->delete();

            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
