<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar ou atualizar as configurações da espetaria (único registro)
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'business_name' => 'Espetaria do Bairro',
                'subtitle' => 'Cardápio online',
                'whatsapp_number' => '5534999999999',
                'whatsapp_message' => 'Olá, gostaria de fazer um pedido 🙂',
                'address' => 'Rua Exemplo, 123 – Bairro Tal',
                'opening_hours' => 'Terça a domingo, 18h às 23h',
                'instagram' => '@espetariadobairro',
                'is_open' => true,
                'primary_color' => '#ea580c', // orange-600
                'secondary_color' => '#dc2626', // red-600
            ]
        );
    }
}
