<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KpiIndicator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KpiIndicatorController extends Controller
{
    /**
     * Daftar indikator KPI.
     */
    public function index(Request $request)
    {
        $query = KpiIndicator::query();

        // Pencarian indikator
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('indicator_code', 'like', "%{$search}%")
                    ->orWhere('indicator_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $indicators = $query
            ->orderBy('sort_order')
            ->orderBy('indicator_name')
            ->paginate(10)
            ->withQueryString();

        $categories = KpiIndicator::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.kpi-indicators.index', compact(
            'indicators',
            'categories'
        ));
    }

    /**
     * Form tambah indikator.
     */
    public function create()
    {
        return view('admin.kpi-indicators.create');
    }

    /**
     * Simpan indikator baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'indicator_code' => [
                'nullable',
                'string',
                'max:50',
                'unique:kpi_indicators,indicator_code',
            ],
            'indicator_name' => [
                'required',
                'string',
                'max:255',
            ],
            'category' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'unit' => [
                'nullable',
                'string',
                'max:50',
            ],
            'target_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'weight' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'max_score' => [
                'required',
                'numeric',
                'min:0',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $validated['sort_order'] = $validated['sort_order']
            ?? ((int) KpiIndicator::max('sort_order') + 1);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['created_by'] = auth()->id();

        KpiIndicator::create($validated);

        return redirect()
            ->route('admin.kpi-indicators.index')
            ->with('success', 'Indikator KPI berhasil ditambahkan.');
    }

    /**
     * Form edit indikator.
     */
    public function edit($id)
    {
        $indicator = KpiIndicator::findOrFail($id);

        return view('admin.kpi-indicators.edit', compact(
            'indicator'
        ));
    }

    /**
     * Update indikator.
     */
    public function update(Request $request, $id)
    {
        $indicator = KpiIndicator::findOrFail($id);

        $validated = $request->validate([
            'indicator_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('kpi_indicators', 'indicator_code')
                    ->ignore($indicator->id),
            ],
            'indicator_name' => [
                'required',
                'string',
                'max:255',
            ],
            'category' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'unit' => [
                'nullable',
                'string',
                'max:50',
            ],
            'target_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'weight' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'max_score' => [
                'required',
                'numeric',
                'min:0',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $indicator->update($validated);

        return redirect()
            ->route('admin.kpi-indicators.index')
            ->with('success', 'Indikator KPI berhasil diperbarui.');
    }

    /**
     * Hapus indikator yang belum digunakan.
     */
    public function destroy($id)
    {
        $indicator = KpiIndicator::findOrFail($id);

        if (
            $indicator->assessmentDetails()->exists()
            || $indicator->requests()->exists()
        ) {
            return back()->with(
                'error',
                'Indikator sudah digunakan atau terkait pengajuan. Nonaktifkan indikator jika tidak digunakan lagi.'
            );
        }

        $indicator->delete();

        return redirect()
            ->route('admin.kpi-indicators.index')
            ->with('success', 'Indikator KPI berhasil dihapus.');
    }
}
