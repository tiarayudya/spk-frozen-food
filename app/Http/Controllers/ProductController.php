<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('index');
    }

    public function tampil(): JsonResponse
    {
        try {
            $hasil = Product::all();

            return response()->json($hasil);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function simpan(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
            ], 400);
        }

        try {
            $payload = [
                'name' => $data['name'] ?? '',
                'category' => $data['category'] ?? '',
                'currentStock' => $data['currentStock'] ?? 0,
                'salesSpeed' => $data['salesSpeed'] ?? 'Sedang',
                'shelfLife' => $data['shelfLife'] ?? '6-9 bulan',
                'price' => $data['price'] ?? 0,
                'photo' => $data['photo'] ?? null,
            ];

            if (empty($data['id'])) {
                Product::create($payload);
            } else {
                $product = Product::findOrFail($data['id']);
                $product->update($payload);
            }

            return response()->json(['status' => 'success']);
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
                'message' => 'ID tidak ditemukan',
            ], 400);
        }

        try {
            Product::where('id', $id)->delete();

            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function importCsv(Request $request): JsonResponse
    {
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return response()->json([
                'status' => 'error',
                'message' => 'File CSV tidak valid atau tidak ditemukan',
            ], 400);
        }

        $uploadedFile = $request->file('file');
        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        if (!in_array($extension, ['csv', 'txt'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format file harus berupa .csv',
            ], 400);
        }

        if ($uploadedFile->getSize() > 5 * 1024 * 1024) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ukuran file CSV maksimal 5 MB',
            ], 400);
        }

        try {
            $path = $uploadedFile->getRealPath();
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            if (!$lines || count($lines) < 2) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File CSV kosong atau tidak memiliki baris data',
                ], 400);
            }

            // Hapus UTF-8 BOM jika ada (sering muncul dari Excel)
            $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
            $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

            $rawHeaders = str_getcsv($firstLine, $delimiter);
            $headers = array_map(fn ($h) => strtolower(trim($h)), $rawHeaders);

            $aliasMap = [
                'name' => ['name', 'nama', 'nama produk', 'nama_produk'],
                'category' => ['category', 'kategori'],
                'currentStock' => ['currentstock', 'stok', 'stock', 'jumlah stok', 'jumlah_stok'],
                'salesSpeed' => ['salesspeed', 'laju jual', 'laju_jual', 'kecepatan jual', 'kecepatan_jual'],
                'shelfLife' => ['shelflife', 'masa simpan', 'masa_simpan'],
                'price' => ['price', 'harga', 'harga satuan', 'harga_satuan'],
                'photo' => ['photo', 'foto'],
            ];

            $colIndex = [];
            foreach ($aliasMap as $field => $aliases) {
                foreach ($aliases as $alias) {
                    $idx = array_search($alias, $headers, true);
                    if ($idx !== false) {
                        $colIndex[$field] = $idx;
                        break;
                    }
                }
            }

            $requiredCols = ['name', 'category', 'currentStock', 'salesSpeed', 'shelfLife', 'price'];
            $missingCols = array_values(array_diff($requiredCols, array_keys($colIndex)));
            if (!empty($missingCols)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Header CSV kurang kolom: ' . implode(', ', $missingCols) . '. Gunakan: name,category,currentStock,salesSpeed,shelfLife,price',
                ], 400);
            }

            $validSpeeds = [
                'sangat lambat' => 'Sangat Lambat',
                'lambat' => 'Lambat',
                'sedang' => 'Sedang',
                'cepat' => 'Cepat',
                'sangat cepat' => 'Sangat Cepat',
            ];

            $validLives = [
                '< 3 bulan' => '< 3 bulan',
                '<3 bulan' => '< 3 bulan',
                '3-6 bulan' => '3-6 bulan',
                '6-9 bulan' => '6-9 bulan',
                '9-12 bulan' => '9-12 bulan',
                '12-24 bulan' => '12-24 bulan',
            ];

            $rowsToInsert = [];
            for ($i = 1; $i < count($lines); $i++) {
                $rowNumber = $i + 1;
                $row = str_getcsv($lines[$i], $delimiter);

                $name = trim($row[$colIndex['name']] ?? '');
                $category = trim($row[$colIndex['category']] ?? '');
                $rawStock = trim($row[$colIndex['currentStock']] ?? '');
                $rawSpeed = strtolower(trim($row[$colIndex['salesSpeed']] ?? ''));
                $rawLife = strtolower(trim($row[$colIndex['shelfLife']] ?? ''));
                $rawPrice = trim($row[$colIndex['price']] ?? '');

                if ($name === '' && $category === '' && $rawStock === '' && $rawPrice === '') {
                    continue;
                }

                if ($name === '' || $category === '') {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Baris {$rowNumber}: nama produk dan kategori wajib diisi",
                    ], 400);
                }

                $stock = $this->parseNumberField($rawStock);
                if ($stock === null || $stock < 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Baris {$rowNumber}: stok harus berupa angka >= 0",
                    ], 400);
                }

                $price = $this->parseNumberField($rawPrice);
                if ($price === null || $price < 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Baris {$rowNumber}: harga harus berupa angka >= 0",
                    ], 400);
                }

                if (!isset($validSpeeds[$rawSpeed])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Baris {$rowNumber}: Laju Jual tidak valid (pilih: Sangat Lambat, Lambat, Sedang, Cepat, Sangat Cepat)",
                    ], 400);
                }

                if (!isset($validLives[$rawLife])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Baris {$rowNumber}: Masa Simpan tidak valid (pilih: < 3 bulan, 3-6 bulan, 6-9 bulan, 9-12 bulan, 12-24 bulan)",
                    ], 400);
                }

                $rowsToInsert[] = [
                    'name' => $name,
                    'category' => $category,
                    'currentStock' => $stock,
                    'salesSpeed' => $validSpeeds[$rawSpeed],
                    'shelfLife' => $validLives[$rawLife],
                    'price' => $price,
                    'photo' => isset($colIndex['photo']) && trim($row[$colIndex['photo']] ?? '') !== '' ? trim($row[$colIndex['photo']]) : null,
                ];
            }

            if (empty($rowsToInsert)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak ada baris produk yang valid untuk diimpor',
                ], 400);
            }

            DB::transaction(function () use ($rowsToInsert) {
                foreach ($rowsToInsert as $item) {
                    Product::create($item);
                }
            });

            return response()->json([
                'status' => 'success',
                'inserted' => count($rowsToInsert),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function parseNumberField(string $raw): ?int
    {
        $clean = trim(str_ireplace(['Rp', 'IDR', ' '], '', $raw));
        if ($clean === '') {
            return null;
        }

        // Format ribuan Indonesia: 5.000, 152.000, 1.250.000
        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $clean)) {
            return (int) str_replace('.', '', $clean);
        }

        // Format ribuan dengan koma: 5,000, 152,000
        if (preg_match('/^\d{1,3}(,\d{3})+$/', $clean)) {
            return (int) str_replace(',', '', $clean);
        }

        // Format desimal 2 digit di akhir (misal 152.000,00 atau 152000.00)
        if (preg_match('/^[\d.]+,\d{1,2}$/', $clean)) {
            $main = explode(',', $clean)[0];
            return (int) str_replace('.', '', $main);
        }

        if (preg_match('/^\d+\.\d{1,2}$/', $clean)) {
            return (int) floor((float) $clean);
        }

        if (preg_match('/^\d+$/', $clean)) {
            return (int) $clean;
        }

        return null;
    }
}
