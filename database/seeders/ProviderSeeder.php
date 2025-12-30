<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            ['name' => 'Amazon Web Services (AWS)', 'slug' => 'aws'],
            ['name' => 'DigitalOcean', 'slug' => 'digitalocean'],
            ['name' => 'Vultr', 'slug' => 'vultr'],
            ['name' => 'Linode', 'slug' => 'linode'],
            ['name' => 'Hetzner', 'slug' => 'hetzner'],
            ['name' => 'Google Cloud Platform', 'slug' => 'gcp'],
            ['name' => 'Microsoft Azure', 'slug' => 'azure'],
            ['name' => 'Custom/Other', 'slug' => 'custom'],
        ];

        foreach ($providers as $provider) {
            Provider::create([
                'name' => $provider['name'],
                'slug' => $provider['slug'],
                'is_active' => true,
            ]);
        }
    }
}