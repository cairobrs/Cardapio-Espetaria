<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Exibe o formulário de edição das configurações
     */
    public function edit()
    {
        // Buscar as configurações (sempre será o primeiro registro)
        $setting = Setting::first();
        
        // Se não existir, criar um registro padrão
        if (!$setting) {
            $setting = Setting::create([
                'business_name' => 'Espetaria do Bairro',
                'subtitle' => 'Cardápio online',
                'is_open' => true,
            ]);
        }

        return view('admin.settings.edit', compact('setting'));
    }

    /**
     * Atualiza as configurações
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:20',
            'whatsapp_message' => 'nullable|string',
            'address' => 'nullable|string',
            'opening_hours' => 'nullable|string',
            'instagram' => 'nullable|string|max:255',
            'is_open' => 'boolean',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
        ]);

        // Garantir que is_open seja booleano
        $validated['is_open'] = $request->has('is_open');

        // Buscar ou criar o registro de configurações
        $setting = Setting::first();
        
        if ($setting) {
            $setting->update($validated);
        } else {
            Setting::create($validated);
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Configurações atualizadas com sucesso!');
    }
}
