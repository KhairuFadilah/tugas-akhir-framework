<?php

namespace App\Filament\Resources\Pakans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PakanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_produk')->required(),
                TextInput::make('kemasan')->required(),
                TextInput::make('satuan')->required(),
                TextInput::make('protein')->required(),
                TextInput::make('nama_produk')->required(),
                TextInput::make('harga_jual')->required(),
                //::make('gambar')->nullable(),
            ]);
    }
}
