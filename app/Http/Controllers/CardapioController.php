<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use Carbon\Carbon;

class CardapioController extends Controller
{
    /**
     * Exibe a página do cardápio
     */
    public function index()
    {
        // Buscar configurações da espetaria
        $settings = Setting::first();
        
        // Se não existir configuração, criar uma padrão
        if (!$settings) {
            $settings = Setting::create([
                'business_name' => 'Espetaria do Bairro',
                'subtitle' => 'Cardápio online',
                'is_open' => true,
            ]);
        }

        // Verificar se está aberto baseado no horário real
        $isOpenNow = $this->checkIfOpen();
        
        // Substituir o is_open das configurações pelo status em tempo real
        $settings->is_open = $isOpenNow;

        // Buscar todas as categorias ativas, ordenadas por sort_order
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['menuItems' => function ($query) {
                // Para cada categoria, carregar os itens ativos ordenados
                $query->where('is_active', true)
                      ->orderBy('sort_order');
            }])
            ->get();

        return view('cardapio', compact('categories', 'settings'));
    }

    /**
     * Verifica se a espetaria está aberta no momento
     * Horário: Terça a domingo, 18h às 23h
     */
    private function checkIfOpen()
    {
        $now = Carbon::now('America/Sao_Paulo');
        
        // Dia da semana (1 = segunda, 2 = terça, ..., 7 = domingo)
        $dayOfWeek = $now->dayOfWeekIso;
        
        // Hora atual
        $currentHour = $now->hour;
        $currentMinute = $now->minute;
        $currentTime = $currentHour + ($currentMinute / 60);
        
        // Segunda-feira (1) = FECHADO
        if ($dayOfWeek == 1) {
            return false;
        }
        
        // Terça a domingo: verificar se está entre 18h e 23h
        // 18h = 18.0, 23h = 23.0
        if ($currentTime >= 18 && $currentTime < 23) {
            return true;
        }
        
        return false;
    }
}
