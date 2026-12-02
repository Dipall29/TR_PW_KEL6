<?php
class PageController extends Controller {
    public function home(): void {
        $this->view('home', [
            'favorites' => Product::favorites(3),
            'board'     => Product::startingPrices(),
            'combo'     => array_values(array_filter(Promo::active(), fn($p) => $p['type'] === 'combo'))[0] ?? null,
        ], 'Beranda', 'home');
    }
    public function tentang(): void { $this->view('tentang', [], 'Tentang Kami', 'tentang'); }
    public function galeri(): void {
        $files = [];
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $files = array_merge($files, glob(BASE_PATH . "/assets/img/gallery/*.$ext") ?: []);
        }
        sort($files);
        $this->view('galeri', ['images' => array_map('basename', $files)], 'Galeri Foto', 'galeri');
    }
    public function promo(): void { $this->view('promo', ['promos' => Promo::active()], 'Promo & Paket', 'promo'); }
    public function kontak(): void { $this->view('kontak', [], 'Kontak & Lokasi', 'kontak'); }
    public function notFound(): void {
        http_response_code(404);
        $this->view('404', [], 'Halaman tidak ditemukan');
    }
}
