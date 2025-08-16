@extends('Admin.common')

@section('content')
    <section>
        <div class="w-100 d-flex">
            <div class="left">
                @include('Admin.layout')
            </div>
            <div class="right">

                <div class="box p-3">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}

                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <table class="table overflow-auto table-hover ">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Admin ID</th>
                                <th scope="col">Category ID</th>
                                <th scope="col">Photo</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Edit</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="col">{{ $product->id }}</td>
                                    <td class="col">{{ $product->admin_id }}</td>
                                    <td class="col">{{ $product->category_id }}</td>
                                    <td class="col"><img class="product_img"
                                            src="{{ url(asset("storage/" . $product->img_url)) }}" alt=""></td>
                                    <td class="col">{{ $product->name }}</td>
                                    <td class="col">{{ $product->description }}</td>
                                    <td class="col">{{ $product->price }}</td>
                                    <td class="col">{{ $product->stock_qty }}</td>
                                    <td class="col"><a
                                            href="{{ url("/tricefAdmin/adminPages/addProduct/edit/" . $product->id) }}"> <img
                                                class="edit-img" src="{{ url(asset('images/edit.png')) }}" alt=""></a> </td>
                                    <td class="col"><img class="delete-img" id="{{ $product->id }}"
                                            src="{{ url(asset('images/delete.png')) }}" alt=""></td>
                                </tr>

                            @endforeach


                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </section>


    <div class="modal" id="delete-model" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="deleteModelBody">
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            var deleteModal = new bootstrap.Modal(document.getElementById('delete-model'));
            $(".delete-img").each(function () {
                $(this).click(function (e) {
                    e.preventDefault();
                    let id = $(this).attr('id');
                    // alert(id);
                    $.get("/tricefAdmin/adminPages/allProduct/delete/" + id, function (response) {
                        $("#deleteModelBody").html(response);
                        deleteModal.show();
                    });
                });

            });

            $(document).on('click', '.btnyes', function () {
                var id = $(this).attr('id');
                $.get("/tricefAdmin/adminPages/allProduct/deletedb/" + id, function (response) {
                    alert("Product Deleted Successfully");
                    deleteModal.hide();
                    location.reload();
                });
            });

        });
    </script>



@endsection