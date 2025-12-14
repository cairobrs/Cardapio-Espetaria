<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    /**
     * Lista todos os itens do cardápio
     */
    public function index()
    {
        $items = MenuItem::with('category')->orderBy('category_id')->orderBy('sort_order')->get();
        return view('admin.menu-items.index', compact('items'));
    }

    /**
     * Exibe o formulário de criação
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.menu-items.create', compact('categories'));
    }

    /**
     * Salva um novo item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'tag' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Garantir que is_active seja booleano
        $validated['is_active'] = $request->has('is_active');

        // Processar upload de imagem
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('menu_items', $imageName, 'public');
            $validated['image_path'] = $imagePath;
        }

        MenuItem::create($validated);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Item criado com sucesso!');
    }

    /**
     * Exibe um item específico (não usado, mas necessário para resource)
     */
    public function show(string $id)
    {
        $item = MenuItem::with('category')->findOrFail($id);
        return view('admin.menu-items.show', compact('item'));
    }

    /**
     * Exibe o formulário de edição
     */
    public function edit(string $id)
    {
        $item = MenuItem::findOrFail($id);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.menu-items.edit', compact('item', 'categories'));
    }

    /**
     * Atualiza um item
     */
    public function update(Request $request, string $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'tag' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Garantir que is_active seja booleano
        $validated['is_active'] = $request->has('is_active');

        // Processar upload de nova imagem
        if ($request->hasFile('image')) {
            // Apagar imagem antiga se existir
            if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }

            // Salvar nova imagem
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('menu_items', $imageName, 'public');
            $validated['image_path'] = $imagePath;
        }

        $item->update($validated);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Item atualizado com sucesso!');
    }

    /**
     * Remove um item
     */
    public function destroy(string $id)
    {
        $item = MenuItem::findOrFail($id);
        
        // Apagar imagem se existir
        if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }
        
        $item->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Item excluído com sucesso!');
    }

    /**
     * Alterna o status ativo/inativo de um item
     */
    public function toggleActive(MenuItem $menuItem)
    {
        $menuItem->is_active = !$menuItem->is_active;
        $menuItem->save();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Status do item alterado com sucesso!');
    }
}
