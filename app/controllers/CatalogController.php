<?php
class CatalogController extends Controller {
    public function index(): void {
        $this->view('katalog', [
            'categories' => Category::all(),
            'products'   => Product::all(),
        ], 'Katalog Menu', 'katalog');
    }
    public function show(string $id): void {
        $product = ctype_digit($id) ? Product::find((int)$id) : null;
        if (!$product) { (new PageController())->notFound(); return; }
        $this->view('produk', [
            'p'       => $product,
            'related' => Product::related((int)$product['category_id'], (int)$product['id']),
        ], $product['name'], 'katalog');
    }
}
