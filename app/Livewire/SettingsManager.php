<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class SettingsManager extends Component
{
    public $settings = [];
    public $successMessage = '';

    public function mount()
    {
        $this->settings = Setting::pluck('value', 'key')->toArray();
    }

    public function saveSettings()
    {
        foreach ($this->settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->successMessage = 'Paramètres enregistrés avec succès !';
    }

    public function render()
    {
        return view('livewire.settings-manager');
    }
}
