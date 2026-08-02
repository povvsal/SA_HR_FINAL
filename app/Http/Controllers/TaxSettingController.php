<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaxSettingRequest;
use App\Models\TaxSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaxSettingController extends Controller
{
    public function index(): View
    {
        $taxSettings = TaxSetting::orderBy('order')->get();

        return view('tax-settings.index', compact('taxSettings'));
    }

    public function create(): View
    {
        return view('tax-settings.create');
    }

    public function store(StoreTaxSettingRequest $request): RedirectResponse
    {
        TaxSetting::create($request->validated());

        return redirect()->route('tax-settings.index')
            ->with('success', 'Tax setting created successfully.');
    }

    public function show(TaxSetting $taxSetting): View
    {
        return view('tax-settings.show', compact('taxSetting'));
    }

    public function edit(TaxSetting $taxSetting): View
    {
        return view('tax-settings.edit', compact('taxSetting'));
    }

    public function update(StoreTaxSettingRequest $request, TaxSetting $taxSetting): RedirectResponse
    {
        $taxSetting->update($request->validated());

        return redirect()->route('tax-settings.index')
            ->with('success', 'Tax setting updated successfully.');
    }

    public function destroy(TaxSetting $taxSetting): RedirectResponse
    {
        $taxSetting->delete();

        return redirect()->route('tax-settings.index')
            ->with('success', 'Tax setting deleted successfully.');
    }
}
