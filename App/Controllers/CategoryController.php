<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;
use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CategoryController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!in_array($action, ['index', 'form', 'save', 'delete'], true)) {
            throw new HttpException(404);
        }
        // Celá správa kategórií vrátane zmien prepojení je iba pre správcu.
        if (!$this->user->isLoggedIn() || !$this->user->isAdmin()) {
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

    // READ: kategórie aj ich priradené produkty zobrazí pohľad.
    public function index(Request $request): Response
    {
        return $this->html(['categories' => Category::getAll(orderBy: 'name')]);
    }

    public function form(Request $request): Response
    {
        $id = $request->get('id');
        $category = $id === null ? new Category() : $this->loadCategory($id);
        $selectedIds = $category->id === null ? [] : array_column($category->getProducts(), 'id');

        return $this->html([
            'category' => $category,
            'products' => Product::getAll(orderBy: 'name'),
            'selectedIds' => $selectedIds,
            'errors' => [],
            'token' => $this->formToken(),
        ]);
    }

    // CREATE / UPDATE: uloží kategóriu a výber jej produktov.
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $id = $request->post('id');
        $category = $id === '' || $id === null ? new Category() : $this->loadCategory($id);
        foreach (['name', 'description'] as $field) {
            $value = $request->post($field);
            $category->$field = is_string($value) ? trim($value) : '';
        }

        $errors = [];
        if (!preg_match('/^.{1,100}$/us', $category->name)) {
            $errors[] = 'Názov musí obsahovať 1 až 100 znakov.';
        }
        if (!preg_match('/^.{1,2000}$/us', $category->description)) {
            $errors[] = 'Opis musí obsahovať 1 až 2 000 znakov.';
        }

        // Ak nič nie je zaškrtnuté, formulár neposiela productIds.
        $products = Product::getAll(orderBy: 'name');
        $availableIds = array_column($products, 'id');
        $submittedIds = $request->post('productIds') ?? [];
        $selectedIds = [];
        if (!is_array($submittedIds)) {
            $errors[] = 'Neplatný výber produktov.';
        } else {
            foreach ($submittedIds as $value) {
                $productId = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($productId === false || !in_array($productId, $availableIds, true)) {
                    $errors[] = 'Vybraný produkt neexistuje. Skontrolujte výber.';
                    break;
                }
                $selectedIds[] = $productId;
            }
        }

        if ($errors) {
            return $this->html([
                'category' => $category,
                'products' => $products,
                'selectedIds' => $selectedIds,
                'errors' => $errors,
                'token' => $this->formToken(),
            ], 'form');
        }

        // Transakcia uloží kategóriu a prepojenia spoločne, alebo vráti všetky zmeny.
        $db = Connection::getInstance();
        $db->beginTransaction();
        try {
            $category->save();
            foreach ($products as $product) {
                if (in_array($product->id, $selectedIds, true)) {
                    $newCategoryId = $category->id;
                } elseif ($product->categoryId === $category->id) {
                    $newCategoryId = null;
                } else {
                    continue; // Produkty iných kategórií nemeníme, pokiaľ nie sú vybrané.
                }
                if ($product->categoryId !== $newCategoryId) {
                    $product->categoryId = $newCategoryId;
                    $product->save();
                }
            }
            $db->commit();
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }

        return $this->redirect($this->url('category.index'))->setStatusCode(303);
    }

    // GET zobrazí potvrdenie; POST odstráni kategóriu. Produkty zachová cudzí kľúč.
    public function delete(Request $request): Response
    {
        if (!$request->isGet() && !$request->isPost()) {
            throw new HttpException(405);
        }
        $category = $this->loadCategory($request->isPost() ? $request->post('id') : $request->get('id'));
        if ($request->isPost()) {
            $category->delete();
            return $this->redirect($this->url('category.index'))->setStatusCode(303);
        }
        return $this->html(['category' => $category, 'token' => $this->formToken()]);
    }

    private function loadCategory(mixed $id): Category
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $category = $id === false ? null : Category::getOne($id);
        if ($category === null) {
            throw new HttpException(404);
        }
        return $category;
    }

    private function formToken(): string
    {
        $session = $this->app->getSession();
        if (!$session->hasKey('category_form_token')) {
            $session->set('category_form_token', bin2hex(random_bytes(32)));
        }
        return $session->get('category_form_token');
    }
}
