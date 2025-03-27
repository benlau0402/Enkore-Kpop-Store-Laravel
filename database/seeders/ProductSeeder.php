<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Product::insert([
            [
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Kim Chaewon ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/chaewon.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Hong Eunchae ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/eunchae.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Kazuha ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/kazuha.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Sakura ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/sakura.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'name' => 'iKON - iKON 2024 Season Greeting (KON HOUSE)',
                'price' => 200,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-2024-season-greeting/album.jpg',
                'img_desc' => 'picture/ikon/ikon-2024-season-greeting/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'name' => "iKON - iKON's The DreamPing PHOTOBOOK",
                'price' => 150,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon_s-the-dreamping-photobook/album.jpg',
                'img_desc' => 'picture/ikon/ikon_s-the-dreamping-photobook/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'name' => 'iKON - FLASHBACK KiT',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-flashback-kit-album/album.jpg',
                'img_desc' => 'picture/ikon/ikon-flashback-kit-album/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'name' => 'iKON - Official Light Stick VER.2023',
                'price' => 250,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-light-stick/lightstick.jpg',
                'img_desc' => 'picture/ikon/ikon-light-stick/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'name' => 'NewJeans - Get Up 2nd EP The POWERPUFF GIRLS X NJ BOX Ver.',
                'price' => 120,
                'quantity' => 50,
                'img_album' => 'picture/newjeans/newjeans-get up/album.jpg',
                'img_desc' => 'picture/newjeans/newjeans-get up/product-desc.jpg',
                'img_group' => 'picture/newjeans/group-photo.jpg',
                'category' => 'NCT DREAM',
            ],
            [
                'name' => 'New Jeans (Weverse Albums ver.)',
                'price' => 130,
                'quantity' => 50,
                'img_album' => 'picture/newjeans/newjeans-get up/album.jpg',
                'img_desc' => 'picture/newjeans/newjeans-get up/product-desc.jpg',
                'img_group' => 'picture/newjeans/group-photo.jpg',
                'category' => 'NCT DREAM',
            ],
            [
                'name' => 'NewJeans Yearbook 22-23',
                'price' => 140,
                'quantity' => 50,
                'img_album' => 'picture/newjeans/newjeans yearbook 22-23/album.jpg',
                'img_desc' => 'picture/newjeans/newjeans yearbook 22-23/product-desc.jpg',
                'img_group' => 'picture/newjeans/group-photo.jpg',
                'category' => 4,
            ],
            [
                'name' => "NewJeans - 2024 Season's Greetings [24/7 With NEWJEANS]",
                'price' => 180,
                'quantity' => 50,
                'img_album' => 'picture/newjeans/newjeans-2024 season_s greetings/album.jpg',
                'img_desc' => 'picture/newjeans/newjeans-2024 season_s greetings/product-desc.png',
                'img_group' => 'picture/newjeans/group-photo.jpg',
                'category' => 5,
            ]
        ]);
    }
}
