<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function handleDropdown(Request $request)
    {
        $query = Product::query()->with('seasons');
        $option = $request->input('option');
        $sort = request('sort', 'price');
        $option = request('direction');

            $result = '';
        // セレクトボックスの値に応じてソート
            switch ($option) {
                case '1':
                    // 「価格が高い順」でソート
                    $query->orderBy($sort, 'desc');
                    break;
                case '2':
                    // 「価格が低い順」でソート
                    $query->orderBy($sort, 'asc');
                    break;
                default :
                    // デフォルトはID順
                    $query->orderBy('id', 'asc');
                    break;
            }

            $products = $query->paginate(6)->withQueryString();;

        return view('index', compact('products', 'result'));
    }

    public function search(Request $request)
    {
        $query = Product::query();
        $query = $this->getSearchQuery($request, $query);
        $products = $query->paginate(6);
        $seasons = Season::all();
        return view('search', compact('products', 'seasons', 'request'));
    }

    public function register()
    {
        $seasons = Season::all();
        return view('register', compact('seasons'));
    }

    public function store(ProductRequest $request)
    {
        // アップロードされたファイルの取得
        $image = $request->file('image');
        // ファイルの保存とパスの取得
        $path = isset($image) ? $image->store('fruits-img', 'public') : '';

        //中間テーブルに登録
        $product->seasons()->sync($request->input('season_ids'));

        // 商品をデータベースに登録
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $path,
            'description' => $request->description
        ]);

        return redirect('/products');
    }

    public function detail($productId)
    {
        $seasons = Season::all();
        $product = Product::with('seasons')->find($productId);
        foreach ($product->seasons as $season) {
            echo $season->id;
        }
        return view('detail', compact('product', 'seasons'));
    }

    public function update(ProductRequest $request)
    {
        $form = $request->all();
        unset($form['_token']);
        Product::with('season')->find($request->id)->update($form);
        return redirect('/products');
    }

    public function destroy(Request $request)
    {
        Product::find($request->id)->delete();
        return redirect('/products');
    }

    private function getSearchQuery($request, $query)
    {
        if(!empty($request->keyword)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%');
            });
        }

        return $query;
    }
}
