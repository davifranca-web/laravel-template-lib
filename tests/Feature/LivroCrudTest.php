<?php

namespace Tests\Feature;

use App\Models\Livro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivroCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_de_livros(): void
    {
        $dados = ['titulo' => 'Livro de teste', 'autor' => 'Autor', 'ano_publicacao' => 2020, 'isbn' => null];
        $this->get(route('livros.index'))->assertOk();
        $this->get(route('livros.create'))->assertOk();
        $this->post(route('livros.store'), $dados)->assertRedirect(route('livros.index'));
        $this->assertDatabaseHas('livros', $dados);
        $livro = Livro::firstOrFail();
        $this->get(route('livros.index'))->assertOk()->assertSee('Livro de teste');
        $this->get(route('livros.edit', $livro))->assertOk();
        $dados['titulo'] = 'Livro atualizado';
        $this->put(route('livros.update', $livro), $dados)->assertRedirect(route('livros.index'));
        $this->assertDatabaseHas('livros', $dados);
        $this->delete(route('livros.destroy', $livro))->assertRedirect(route('livros.index'));
        $this->assertDatabaseMissing('livros', ['id' => $livro->id]);
    }

    public function test_dados_invalidos_nao_sao_gravados(): void
    {
        $this->from(route('livros.create'))->post(route('livros.store'), [
            'titulo' => '', 'autor' => '', 'ano_publicacao' => 999,
        ])->assertSessionHasErrors(['titulo', 'autor', 'ano_publicacao']);
        $this->assertDatabaseCount('livros', 0);
    }
}
