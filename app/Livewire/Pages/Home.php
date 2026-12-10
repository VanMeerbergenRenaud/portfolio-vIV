<?php

namespace App\Livewire\Pages;

use App\Models\Hero;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Développeur web fullstack à Liège - Renaud Van Meerbergen')]
class Home extends Component
{
    public function render()
    {
        // URL de l'image principale (LCP) transmise au layout pour la précharger dans le <head>
        $heroImage = Hero::published()->value('hero_image');

        return view('livewire.pages.home')
            ->layout('layouts.guest', [
                'heroImage' => $heroImage ? Storage::disk('s3')->url($heroImage) : null,
            ]);
    }
}
