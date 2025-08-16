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

                            <h1>Add Catagory</h1>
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

                            <form action="{{url('tricefAdmin/adminPages/addcategory')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="catogary_name" class="mb-2">Category Name</label>
                                    <input type="text" class="form-control mb-2" id="category_name" name="category_name"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="catogary_desc" class="mb-2">Category Description</label>
                                    <input type="text" class="form-control mb-2" id="catogary_desc" name="catogary_desc"
                                        required>
                                </div>
                    

                                <button type="submit" class="btn btn-primary mt-4 cat_btn">Add Category</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="box p-4">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Catagory Name</th>
                                        <th scope="col">Edit</th>
                                        <th scope="col">Delete</th>
                                    </tr>

                                    @foreach ($category as $cat)
                                        <tr>
                                            <th scope="col">{{ $cat->id }}</th>
                                            <th scope="col">{{ $cat->name }}</th>
                                            <th scope="col"><img class="edit-img" id="{{ $cat->id }}"
                                                    src="{{ asset('images/edit.png') }}" alt=""> </th>
                                            <th scope="col"> <img class="delete-img" id="{{ $cat->id }}"
                                                    src="{{ asset('images/delete.png') }}" alt=""> </th>
                                        </tr>

                                    @endforeach

                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>


    <div class="modal" id="edit-model" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-category-form">
                    @csrf
                    <div class="modal-body" id="editModelBody">
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal" id="delete-model" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="deleteModelBody">
                </div>

            </div>
        </div>
    </div>


    <script>
        $(document).ready(function () {
            var myModal = new bootstrap.Modal(document.getElementById('edit-model'));
            var deleteModal = new bootstrap.Modal(document.getElementById('delete-model'));
            $(".edit-img").each(function () {
                $(this).click(function (e) {
                    e.preventDefault();
                    let id = $(this).attr('id');
                    // alert(id);
                    $.get("/tricefAdmin/adminPages/addcategory/edit/" + id, function (response) {
                        $("#editModelBody").html(response);
                        myModal.show();
                    });
                });

            });

            $("#update-category-form").submit(function (e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.post("/tricefAdmin/adminPages/addcategory/update", formData, function (response) {
                    alert("Update Sucessfully");
                    myModal.hide();
                    location.reload();
                });
            });





            $(".delete-img").each(function () {
                $(this).click(function (e) {
                    e.preventDefault();
                    let id = $(this).attr('id');
                    // alert(id);
                    $.get("/tricefAdmin/adminPages/addcategory/delete/" + id, function (response) {
                        $("#deleteModelBody").html(response);
                        deleteModal.show();
                    });
                });

            });

            $(".btnyes").click(function () {
                let id = $(this).attr('id');
                alert(id);
                $.get("/tricefAdmin/adminPages/addcategory/deletedb/" + id, function (response) {
                    alert("Category Deleted Successfully");
                    deleteModal.hide();
                    location.reload();
                });

            });

            $(document).on('click', '.btnyes', function () {
                var id = $(this).attr('id');
                $.get("/tricefAdmin/adminPages/addcategory/deletedb/" + id, function (response) {
                    alert("Category Deleted Successfully");
                    deleteModal.hide();
                    location.reload();
                });
            });

        });
    </script>


@endsection