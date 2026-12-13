<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('main.home', [
            'heroSlides' => [
                ['file' => 'DIA00001.jpg', 'sizes' => '100vw'],
                ['file' => 'DIA00003.jpg', 'sizes' => '100vw'],
                ['file' => 'DIA00007.jpg', 'sizes' => '(max-width: 800px) 100vw, 60vw'],
                ['file' => 'DIA00021.jpg', 'sizes' => '(max-width: 800px) 100vw, 60vw'],
                ['file' => 'DIA00039.jpg', 'sizes' => '(max-width: 800px) 100vw, 60vw'],
            ],
            'galleryPhotos' => [
                'DSC04594.jpg', 'DSC04648-2.jpg', 'DSC00805.jpg', 'DSC07592.jpg', 'DSC07262.jpg',
                'DSC04764.jpg', '_DSC8877.jpg', 'DSC09092.jpg', 'DSC04691.jpg', '_DSC0580.jpg',
                'DSC08138.jpg', 'DSC05531.jpg', '_DSC9329.jpg', 'DSC04659.jpg', 'DSC06930.jpg',
                'DSC07328.jpg', 'DSC07050.jpg', 'DSC09358.jpg', '_DSC7968.jpg', 'DSC04726-ps.jpg',
            ],
            'collageFrames' => [
                ['class' => 'one', 'file' => 'DIA08913.jpg'],
                ['class' => 'two', 'file' => 'DIA08966.jpg'],
                ['class' => 'three', 'file' => 'DIA09013.jpg'],
                ['class' => 'four', 'file' => 'DIA09069.jpg'],
            ],
        ]);
    }
}
