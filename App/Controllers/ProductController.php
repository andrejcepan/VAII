<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProductController extends BaseController
{
    // Zmeny prijímame iba z formulára otvoreného v tejto návšteve stránky.
    public function authorize(Request $request, string $action): bool
    {
        if (!in_array($action, ['index', 'form', 'save', 'delete'], true)) {
            throw new HttpException(404);
        }
        // Katalóg je verejný, všetky ostatné akcie sú iba pre správcu.
        if ($action !== 'index' && (!$this->user->isLoggedIn() || !$this->user->isAdmin())) {
            return false;
        }
        if ($request->isPost()) {
            $token = $request->post('token');
            if (!is_string($token) || !hash_equals($this->formToken(), $token)) {
                throw new HttpException(403);
            }
        }
        return true;
    }

    // READ: načíta aktuálne produkty z databázy.
    public function index(Request $request): Response
    {
        return $this->html([
            'products' => Product::getAll(orderBy: 'id DESC'),
            'categories' => Category::getAll(orderBy: 'name'),
        ]);
    }

    // Bez id zobrazíme prázdny formulár, s id údaje existujúceho produktu.
    public function form(Request $request): Response
    {
        $id = $request->get('id');
        $product = $id === null ? new Product() : $this->loadProduct($id);

        return $this->html([
            'product' => $product,
            'categories' => Category::getAll(orderBy: 'name'),
            'errors' => [],
            'token' => $this->formToken(),
        ]);
    }

    // CREATE / UPDATE: ORM podľa načítaného objektu zvolí INSERT alebo UPDATE.
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $product = $id === '' || $id === null ? new Product() : $this->loadProduct($id);

        // Z formulára preberáme iba tieto štyri atribúty, nikdy primárny kľúč.
        foreach (['name', 'description', 'price', 'stock'] as $field) {
            $value = $request->post($field);
            $product->$field = is_string($value) ? trim($value) : '';
        }
        $product->price = str_replace(',', '.', $product->price);

        $errors = [];
        $categoryId = $request->post('categoryId');
        $product->categoryId = null;
        if ($categoryId !== '' && $categoryId !== null) {
            $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($categoryId === false || Category::getOne($categoryId) === null) {
                $errors[] = 'Vybraná kategória neexistuje.';
            } else {
                $product->categoryId = $categoryId;
            }
        }
        if (!preg_match('/^.{1,100}$/us', $product->name)) {
            $errors[] = 'Názov musí obsahovať 1 až 100 znakov.';
        }
        if (!preg_match('/^.{1,2000}$/us', $product->description)) {
            $errors[] = 'Opis musí obsahovať 1 až 2 000 znakov.';
        }
        if (!preg_match('/^[0-9]{1,6}(\.[0-9]{1,2})?$/D', $product->price)) {
            $errors[] = 'Cena musí byť od 0 do 999 999,99 € s najviac dvoma desatinnými miestami.';
        }
        if (!preg_match('/^[0-9]{1,6}$/D', $product->stock)) {
            $errors[] = 'Počet kusov musí byť celé číslo od 0 do 999 999.';
        }

        if ($errors) {
            return $this->html([
                'product' => $product,
                'categories' => Category::getAll(orderBy: 'name'),
                'errors' => $errors,
                'token' => $this->formToken(),
            ], 'form');
        }

        $product->save();
        // Presmerovanie načíta čerstvý zoznam; obnovenie stránky neopakuje zápis.
        return $this->redirect($this->url('product.index'))->setStatusCode(303);
    }

    // DELETE: GET zobrazí potvrdenie, až POST skutočne odstráni produkt.
    public function delete(Request $request): Response
    {
        if (!$request->isGet() && !$request->isPost()) {
            throw new HttpException(405);
        }
        $product = $this->loadProduct($request->isPost() ? $request->post('id') : $request->get('id'));

        if ($request->isPost()) {
            $product->delete();
            return $this->redirect($this->url('product.index'))->setStatusCode(303);
        }

        return $this->html(['product' => $product, 'token' => $this->formToken()]);
    }

    private function loadProduct(mixed $id): Product
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $product = $id === false ? null : Product::getOne($id);
        if ($product === null) {
            throw new HttpException(404);
        }
        return $product;
    }

    private function formToken(): string
    {
        $session = $this->app->getSession();
        if (!$session->hasKey('product_form_token')) {
            $session->set('product_form_token', bin2hex(random_bytes(32)));
        }
        return $session->get('product_form_token');
    }
}
