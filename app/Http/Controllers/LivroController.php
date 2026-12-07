<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    public function index()
    {
        $livros = Livro::orderBy('titulo')->get();
        return view('livros.index', compact('livros'));
    }

    public function create()
    {
        return view('livros.create');
    }

    public function store(Request $request)
    {
        Livro::create($request->validate($this->rules()));
        return redirect()->route('livros.index')->with('success', 'Livro cadastrado com sucesso.');
    }

    public function show(Livro $livro)
    {
        return redirect()->route('livros.edit', $livro);
    }

    public function edit(Livro $livro)
    {
        return view('livros.edit', compact('livro'));
    }

    public function update(Request $request, Livro $livro)
    {
        $livro->update($request->validate($this->rules()));
        return redirect()->route('livros.index')->with('success', 'Livro atualizado com sucesso.');
    }

    public function destroy(Livro $livro)
    {
        $livro->delete();
        return redirect()->route('livros.index')->with('success', 'Livro excluido com sucesso.');
    }

    private function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'ano_publicacao' => ['required', 'integer', 'min:1000', 'max:' . now()->year],
            'isbn' => ['nullable', 'string', 'max:20'],
        ];
    }
}
