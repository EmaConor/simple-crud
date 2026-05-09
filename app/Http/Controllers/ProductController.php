<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

  public function read() {
    $products = Product::all();

    return view("products.index", compact('products'));
  }

  public function create() {
    return view("products.create");
  }

  public function store(Request $req) {
    $req->validate([
      "name"        => "required|string|max:255",
      "price"       => ["required", "numeric", "min:0", "regex:/^\d+(\.\d{1,2})?$/"],
      "description" => "required|string|max:255"
    ]);

    $product = Product::create([
      "name"        => $req->input("name"),
      "price"       => $req->input("price"),
      "description" => $req->input("description"),
    ]);

    // return redirect()->route("products.index")->with("success", "Product created successfully");
    return redirect()->back()->with("success", "Product created successfully");
  }

  public function update(Request $req, Product $product) {
    $req->validate([
      "name"        => "required|string|max:255",
      "price"       => ["required", "numeric", "min:0", "regex:/^\d+(\.\d{1,2})?$/"],
      "description" => "required|string|max:255"
    ]);

    // $product->update($req->only(["name", "price", "description"]));
    $product->update($req->all());

    // return redirect()->route("products.index")->with("success", "Product updated successfully");
    return redirect()->back()->with("success", "Product updated successfully");
  }

  public function destroy(Product $product) {
    // $product->update($req->only(["name", "price", "description"]));
    $product->delete();

    // return redirect()->route("products.index")->with("success", "Product updated successfully");
    return redirect()->back()->with("success", "Product deleted successfully");
  }
}
