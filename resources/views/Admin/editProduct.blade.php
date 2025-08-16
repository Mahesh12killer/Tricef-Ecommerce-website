@extends('Admin.common')

@section('content')
    <section>
        <div class="w-100 d-flex">
            <div class="left">
                @include('Admin.layout')
            </div>
            <div class="right">
                <div class="row">
                    <div class="col-md-6">
                        <div class="box p-4">

                            <h1>Update Products</h1>

                            <form action="{{ url('tricefAdmin/adminPages/addProduct/update') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <div class="form-group">
                                        <label class="mb-2">Select Category</label>
                                        <select class="form-control mb-2" name="category" id="category" required>
                                            <option>Select Category</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}" {{ $cat->id == $productdata->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="product_name" class="mb-2">Product Name</label>
                                        <input type="text" class="form-control mb-2" id="product_name"
                                            value="{{ $productdata->name }}" name="product_name">
                                    </div>
                                    <div class="form-group">
                                        <label for="product_img" class="mb-2">Product Image</label>
                                        <input type="file" class="form-control mb-2" id="product_img" name="product_img"
                                            accept="image/*">
                                    </div>
                                    <div class="form-group">
                                        <label for="product_desc" class="mb-2">Product Description</label><br>
                                        <textarea class="form-control mb-2" name="product_desc" rows="5"
                                            id="product_desc">{{ $productdata->description }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="product_qty" class="mb-2">Product Quantity</label>
                                        <input type="number" class="form-control mb-2" id="product_qty"
                                            value="{{ $productdata->stock_qty }}" name="product_qty">
                                    </div>
                                    <div class="form-group">
                                        <label for="product_price" class="mb-2">Product Price</label>
                                        <input type="number" class="form-control mb-2" id="product_price"
                                            value="{{ $productdata->price }}" name="product_price">
                                    </div>
                                    <input type="number" name="product_id" value="{{ $productdata->id }}" id="product_id"
                                        hidden>
                                    <input type="text" name="old_pic" id="old_pic" value="{{ $productdata->img_url }}"
                                        hidden>
                                    <button type="submit" class="btn btn-warning mt-4 px-3 py-2  fw-bold product_btn">Update
                                        Product</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection