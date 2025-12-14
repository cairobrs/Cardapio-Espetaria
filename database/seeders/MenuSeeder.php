<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpar dados existentes (opcional, para evitar duplicatas)
        // Usando delete() ao invés de truncate() para funcionar melhor com SQLite
        MenuItem::query()->delete();
        Category::query()->delete();

        // Criar categorias
        $categoriaTradicionais = Category::create([
            'name' => 'Espetinhos Tradicionais',
            'slug' => 'tradicionais',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $categoriaEspeciais = Category::create([
            'name' => 'Espetinhos Especiais',
            'slug' => 'especiais',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $categoriaAcompanhamentos = Category::create([
            'name' => 'Acompanhamentos',
            'slug' => 'acompanhamentos',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $categoriaBebidas = Category::create([
            'name' => 'Bebidas',
            'slug' => 'bebidas',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $categoriaCombos = Category::create([
            'name' => 'Combos',
            'slug' => 'combos',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Criar itens - Espetinhos Tradicionais
        MenuItem::create([
            'category_id' => $categoriaTradicionais->id,
            'name' => 'Espetinho de Carne',
            'description' => 'Alcatra na brasa, tempero da casa',
            'price' => 8.00,
            'tag' => 'Carne',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $categoriaTradicionais->id,
            'name' => 'Espetinho de Frango',
            'description' => 'Filé de frango temperado, bem douradinho',
            'price' => 7.00,
            'tag' => 'Frango',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        MenuItem::create([
            'category_id' => $categoriaTradicionais->id,
            'name' => 'Espetinho de Linguiça',
            'description' => 'Linguiça toscana na brasa',
            'price' => 7.00,
            'tag' => 'Suíno',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Criar itens - Espetinhos Especiais
        MenuItem::create([
            'category_id' => $categoriaEspeciais->id,
            'name' => 'Espetinho de Picanha',
            'description' => 'Picanha selecionada, sal grosso',
            'price' => 14.00,
            'tag' => 'Carne',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $categoriaEspeciais->id,
            'name' => 'Espetinho de Kafta',
            'description' => 'Carne moída temperada no espeto',
            'price' => 10.00,
            'tag' => 'Carne',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Criar itens - Acompanhamentos
        MenuItem::create([
            'category_id' => $categoriaAcompanhamentos->id,
            'name' => 'Vinagrete',
            'description' => 'Porção individual',
            'price' => 4.00,
            'tag' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $categoriaAcompanhamentos->id,
            'name' => 'Farofa da Casa',
            'description' => 'Farofa crocante',
            'price' => 5.00,
            'tag' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        MenuItem::create([
            'category_id' => $categoriaAcompanhamentos->id,
            'name' => 'Pão de Alho',
            'description' => 'Pão de alho gratinado',
            'price' => 6.00,
            'tag' => null,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Criar itens - Bebidas
        MenuItem::create([
            'category_id' => $categoriaBebidas->id,
            'name' => 'Refrigerante Lata',
            'description' => 'Vários sabores',
            'price' => 6.00,
            'tag' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $categoriaBebidas->id,
            'name' => 'Água Mineral',
            'description' => 'Com ou sem gás',
            'price' => 3.00,
            'tag' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Criar itens - Combos
        MenuItem::create([
            'category_id' => $categoriaCombos->id,
            'name' => 'Combo Duplo',
            'description' => '2 espetinhos tradicionais + 1 acompanhamento',
            'price' => 22.00,
            'tag' => 'Combo',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $categoriaCombos->id,
            'name' => 'Combo Família',
            'description' => '6 espetinhos + 3 acompanhamentos',
            'price' => 60.00,
            'tag' => 'Combo',
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}
