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
        Product::table('products')->insert([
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
                'productId' => 3,
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Kazuha ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/kazuha.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'productId' => 4,
                'name' => 'LE SSERAFIM - 3rd Mini Album EASY (COMPACT Ver.) [Sakura ver.]',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/lesserafim/easy/sakura.jpeg',
                'img_desc' => 'picture/lesserafim/easy/product-desc.jpg',
                'img_group' => 'picture/lesserafim/group-photo.jpg',
                'category' => 'LE SSERAFIM',
            ],
            [
                'productId' => 5,
                'name' => 'iKON - iKON 2024 Season Greeting (KON HOUSE)',
                'price' => 200,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-2024-season-greeting/album.jpg',
                'img_desc' => 'picture/ikon/ikon-2024-season-greeting/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'productId' => 6,
                'name' => "iKON - iKON's The DreamPing PHOTOBOOK",
                'price' => 150,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon_s-the-dreamping-photobook/album.jpg',
                'img_desc' => 'picture/ikon/ikon_s-the-dreamping-photobook/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'productId' => 7,
                'name' => 'iKON - FLASHBACK KiT',
                'price' => 70,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-flashback-kit-album/album.jpg',
                'img_desc' => 'picture/ikon/ikon-flashback-kit-album/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'productId' => 8,
                'name' => 'iKON - Official Light Stick VER.2023',
                'price' => 250,
                'quantity' => 50,
                'img_album' => 'picture/ikon/ikon-light-stick/lightstick.jpg',
                'img_desc' => 'picture/ikon/ikon-light-stick/product-desc.jpg',
                'img_group' => 'picture/ikon/group-photo.jpg',
                'category' => 'iKON',
            ],
            [
                'productId' => 9,
                'name' => 'NCT DREAM - ISTJ (Photobook Ver.)',
                'price' => 120,
                'quantity' => 50,
                'img_album' => 'picture/nctdream/istj/album.jpg',
                'img_desc' => 'picture/nctdream/istj/product-desc.jpg',
                'img_group' => 'picture/nctdream/group-photo.jpg',
                'category' => 'NCT DREAM',
            ],
            [
                'productId' => 10,
                'name' => 'NCT 127 - Fact Check (Photobook Ver.)',
                'price' => 130,
                'quantity' => 50,
                'img_album' => 'picture/nct127/factcheck/album.jpg',
                'img_desc' => 'picture/nct127/factcheck/product-desc.jpg',
                'img_group' => 'picture/nct127/group-photo.jpg',
                'category' => 'NCT DREAM',
            ],
            [
                'productId' => 11,
                'name' => 'SEVENTEEN - SEVENTEENTH HEAVEN (Weverse Ver.)',
                'price' => 140,
                'quantity' => 50,
                'img_album' => 'picture/seventeen/seventeenthheaven/album.jpg',
                'img_desc' => 'picture/seventeen/seventeenthheaven/product-desc.jpg',
                'img_group' => 'picture/seventeen/group-photo.jpg',
                'category' => 4,
            ],
            [
                'productId' => 12,
                'name' => 'BLACKPINK - BLACKPINK 2024 Welcoming Collection',
                'price' => 180,
                'quantity' => 50,
                'img_album' => 'picture/blackpink/2024welcoming/album.jpg',
                'img_desc' => 'picture/blackpink/2024welcoming/product-desc.jpg',
                'img_group' => 'picture/blackpink/group-photo.jpg',
                'category' => 5,
            ],
            [
                'productId' => 13,
                'name' => 'TWICE - Ready to Be (Digipack Ver.)',
                'price' => 100,
                'quantity' => 50,
                'img_album' => 'picture/twice/readytobe/album.jpg',
                'img_desc' => 'picture/twice/readytobe/product-desc.jpg',
                'img_group' => 'picture/twice/group-photo.jpg',
                'category' => 6,
            ],
        ]);
    }
}
