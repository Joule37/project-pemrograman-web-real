<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    public function create(): View
    {
        return view('programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        Program::create($validated);

        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $program->update($validated);

        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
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
