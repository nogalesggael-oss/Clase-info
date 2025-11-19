<?php

namespace App\Filament\Resources\Pedidos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Select;




class PedidoForm
{
    public static function configure(Schema $schema): Schema
    {
        


        return $schema
            ->components([
                Select::make('cliente_id')
                ->relationship(name: 'cliente', titleAttribute: 'nombre_completo')
                    ->required(),

                DatePicker::make('fecha')
                    ->required(),

                

                TextInput::make('total')
                ->label('Total ($)')
                    ->numeric()
                    ->default(0),

                Select::make('estatus')
                ->label('Estatus')
 ->options([
        'Enviando' => 'Enviado',
        'Entregado' => 'Entregado',
        'Pendiente' => 'Pendiente',
        'Cancelado' => 'Cancelado',
        'En revision' => 'En revision',
    ])
                    ->required(),
            ]);
    }
}
