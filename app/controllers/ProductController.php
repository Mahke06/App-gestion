<?php
class ProductController
{
    public static function index(): void
    {
        $repository = new ProductRepository(Flight::db());
        $produits = $repository->lister();
        Flight::render('product/liste', ['produits' => $produits]);
    }
}
