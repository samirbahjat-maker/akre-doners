<?php

namespace App\Livewire\Admins;

use Livewire\Component;
use App\Models\settings_table;

class Settings extends Component
{
    public string $activeTab = 'contact';

    // Contact
    public string $contact_email   = '';
    public string $contact_phone   = '';
    public string $contact_address = '';
    public string $contact_hours   = '';

    // System
    public string $site_name        = '';
    public string $site_description = '';

    // Social
    public string $facebook_url  = '';
    public string $instagram_url = '';
    public string $twitter_url   = '';


    public function mount(): void
    {
        $this->contact_email            = settings_table::get('contact_email', '');
        $this->contact_phone            = settings_table::get('contact_phone', '');
        $this->contact_address          = settings_table::get('contact_address', '');
        $this->contact_hours            = settings_table::get('contact_hours', '');
        $this->site_name                = settings_table::get('site_name', '');
        $this->site_description         = settings_table::get('site_description', '');
        $this->facebook_url             = settings_table::get('facebook_url', '');
        $this->instagram_url            = settings_table::get('instagram_url', '');
        $this->twitter_url              = settings_table::get('twitter_url', '');
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function saveContact(): void
    {
        $this->validate([
            'contact_email'   => 'required|email',
            'contact_phone'   => 'required|string',
            'contact_address' => 'required|string',
            'contact_hours'   => 'required|string',
        ]);

        settings_table::set('contact_email',   $this->contact_email);
        settings_table::set('contact_phone',   $this->contact_phone);
        settings_table::set('contact_address', $this->contact_address);
        settings_table::set('contact_hours',   $this->contact_hours);

        $this->success();
    }

    public function saveSystem(): void
    {
        $this->validate([
            'site_name'        => 'required|string|max:100',
            'site_description' => 'nullable|string|max:255',
        ]);

        settings_table::set('site_name',        $this->site_name);
        settings_table::set('site_description', $this->site_description);

        $this->success();
    }

    public function saveSocial(): void
    {
        $this->validate([
            'facebook_url'  => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'twitter_url'   => 'nullable|url',
        ]);

        settings_table::set('facebook_url',  $this->facebook_url);
        settings_table::set('instagram_url', $this->instagram_url);
        settings_table::set('twitter_url',   $this->twitter_url);

        $this->success();
    }


    private function success(): void
    {
        $this->dispatch('alert',
            type: 'success',
            title: __('word.success'),
            text: __('word.settings_tables_saved'),
            icon: 'success',
            postion: 'top-end',
            timer: 2500
        );
    }

    public function render()
    {
        return view('livewire.admins.settings');
    }
}