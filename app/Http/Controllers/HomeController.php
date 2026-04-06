<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Data berita utama (Feature News)
        $mainNews = (object)[
            'title' => 'APA SAJA MAKANAN KHAS NUSANTARA?',
            // Pastikan gambar ini ada di folder public/images/
            'image' => 'https://images.unsplash.com/photo-1490818387583-1baba5e638af', 
            'excerpt' => 'Temukan berbagai inovasi kuliner berbasis tanaman yang tidak hanya sehat tapi juga memanjakan lidah Anda.',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus.',
        ];

        // Data berita lain (Grid News)
        $otherNews = [];
        
        // Kita buat data dummy untuk 4 item agar pas dengan desain grid
        $newsTitles = [
            'Tips Memilih Sayur', 
            'Resep Salad Spesial', 
            'Manfaat Buah Naga', 
            'Event Makan Sehat'
        ];
        
        $newsImages = [
            'https://images.unsplash.com/photo-1493770348161-369560ae357d?w=400',
            'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400',
            'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400',
            'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400'
        ];

        for ($i = 0; $i < 4; $i++) {
            $otherNews[] = (object)[
                'title' => $newsTitles[$i],
                'image' => $newsImages[$i],
                'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            ];
        }

        // Pastikan file 'home.blade.php' ada di resources/views/
        return view('home', compact('mainNews', 'otherNews'));
    }
}