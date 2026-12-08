<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $programs = Program::query()
            ->when($request->filled('division'), fn ($q) => $q->where('division', $request->string('division')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('date')
            ->get();

        return view('programs.index', compact('programs'));
    }

  public function create()
{
    return view('programs.create', [
        'program' => new Program()
    ]);
}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules() + ['image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
        if ($request->hasFile('image')) $validated['image'] = $request->file('image')->store('programs', 'public');
        Program::create($validated);

        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate($this->rules() + ['image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
        if ($request->hasFile('image')) { if ($program->image) Storage::disk('public')->delete($program->image); $validated['image'] = $request->file('image')->store('programs', 'public'); }
        $program->update($validated);

        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->image) Storage::disk('public')->delete($program->image);
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'division' => ['required', 'in:Pengurus Inti,PSDM,MENHAS,Organisasi,PKM,Prediksi'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:Coming Soon,Berjalan,Selesai'],
            'location' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }
}
