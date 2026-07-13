<?php

namespace App\Filament\Resources\Empleados\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmpleadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombres')
                    ->required(),
                TextInput::make('apellidos')
                    ->required(),
                TextInput::make('identidad')
                    ->required(),
                TextInput::make('telefono')
                    ->tel()
                    ->required(),
                TextInput::make('correo')
                    ->required(),
                TextInput::make('cargo')
                    ->required(),
                TextInput::make('salario')
                    ->required()
                    ->numeric(),
            ]);
    }
}
