<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Product;
use File;
use GuzzleHttp\Cookie\SetCookie;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Cookie;
use PDOException;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Category;
use Illuminate\Support\Facades\Storage;


class DashboardController extends Controller
{


    function homepage(){
        $table = Product::all();
        return view('welcome',['products'=>$table]);
    }

    function index()
    {

        if (isset($_COOKIE['username'])) {
            return view('admin.dashboard');
        } else {
            return view('admin.login');
        }
    }
    function create()
    {
        return view('Admin.create');
    }
    function login()
    {
        return view('Admin.login');
    }
    function createAdmin(Request $request)
    {
        try {
            // echo $request['email'];
            $admin = new Admin();
            $admin->name = $request['username'];
            $admin->email = $request['email'];
            $admin->phone = $request['phone'];
            $admin->password = bcrypt($request['password']);
            $admin->save();
            if ($admin->save()) {
                return redirect()->back()->with('success', 'User Created successfully!');
            } else {
                return redirect()->back()->with('error', 'Failed to Create User. Please try again.');
            }
        } catch (PDOException $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    function loginAdmin(Request $request)
    {
        $admin = Admin::where('email', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            // Set session/cookie as needed

            Cookie::queue("username", $admin->name, 60 * 24 * 365);
            Cookie::queue("id", $admin->id, 60 * 24 * 365);
            // setcookie('username', $admin->name, time() + (60 * 60 * 365), '/');
            // SetCookie("id", $admin->id, time() + (60 * 60 * 365), '/');
            return redirect('/tricefAdmin');
        } else {
            return redirect()->back()->with('error', 'User Not Found or Invalid Credentials');
        }

    }
    function logout()
    {
        Cookie::queue(Cookie::forget('username'));
        Cookie::queue(Cookie::forget('id'));
        return view('admin.login');
    }



    // Pages For Admin 
    function dashboardPage()
    {
        return view('Admin.dashboard');
    }

    function addCategoryPage()
    {
        $category = Category::all();
        return view('Admin.addCategory', ['category' => $category]);
    }
    function addProductPage()
    {
        $table = Category::all();
        return view('admin.addProduct', ['category' => $table]);
    }

    function allProductsPage()
    {
        $adminid = Cookie::get('id');
        $table = Product::where('admin_id', '=', $adminid)->get();
        return view('Admin.allProducts', ['products' => $table]);
    }
    function ordersPage()
    {
        return view('Admin.orders');
    }


    function addCategory(Request $request)
    {
        try {
            $category = new Category();
            $category->name = $request['category_name'];
            $category->description = $request['catogary_desc'];

            if ($category->save()) {
                return redirect()->back()->with("success", "Added the category Successfully!");
                // return redirect('/adminPages/addCategory')->with('success', "Category Added Successfully!");
            } else {
                return redirect()->back()->with("error", "Category Not Added");
            }

        } catch (PDOException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    function editCat($id)
    {
        $table = Category::find($id);
        return view("Admin.Sublayout.editCategory", ['category' => $table]);
    }
    function updateCat(Request $request)
    {
        $table = Category::find($request->category_id);
        $table->name = $request->category_name;
        $table->description = $request->category_desc;
        $table->save();
        return response()->json(['success' => true]);
    }

    function deleteCat($id)
    {
        return view('Admin.Sublayout.delete', ['id' => $id]);
    }

    function deleteCatDb($id)
    {
        $table = Category::findOrFail($id);
        $table->delete();
        return response()->json(['success' => true]);

    }

    function addProduct(Request $request)
    {
        $table = new Product();
        try {
            $path = $request->file('product_img')->store('product_images', 'public');
            // return [$path, $filename = basename($path)];
            // $fileArr = explode('/', $path);
            // $filename = $fileArr[1];
            $table->admin_id = Cookie::get('id');
            $table->name = $request->product_name;
            $table->description = $request->product_desc;
            $table->price = $request->product_price;
            $table->stock_qty = $request->product_qty;
            $table->category_id = $request->category;
            $table->img_url = $path;

            if ($table->save()) {
                return redirect()->back()->with('success', "Product Added Sucessfully");
            } else {
                return redirect()->back()->with('error', 'Product Not Added');
            }
        } catch (PDOException $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }

    }

    function editProduct($id)
    {
        $table = Product::find($id);
        $catTable = Category::all();
        return view("Admin.editProduct", ['productdata' => $table, 'category' => $catTable]);
    }

    function updateProduct(Request $request)
    {
        $table = Product::find($request->product_id);
        // Update fields
        $table->name = $request->product_name;
        $table->description = $request->product_desc;
        $table->price = $request->product_price;
        $table->stock_qty = $request->product_qty;
        $table->category_id = $request->category;

        if ($request->hasFile('product_img') && $request->file('product_img')->isValid()) {
            // Delete old image if exists
            if ($table->img_url && Storage::disk('public')->exists($table->img_url)) {
                Storage::disk('public')->delete($table->img_url);
            }
            // Store new image
            $path = $request->file('product_img')->store('product_images', 'public');
            $table->img_url = $path;
        }

        if ($table->save()) {
            return redirect("/tricefAdmin/allProducts")->with(["success" => "Updated Sucessfully"]);
        } else {
            return redirect("/tricefAdmin/allProducts")->with(["error" => "Product Not Updated"]);
        }
    }

    function deleteProduct($id)
    {
        return view('Admin.Sublayout.delete', ['id' => $id]);
    }

    function deleteProductDb($id)
    {
        $table = Product::findOrFail($id);       
        Storage::disk('public')->delete($table->img_url);
        $table->delete();
        return response()->json(['success' => true]);
    }
}
