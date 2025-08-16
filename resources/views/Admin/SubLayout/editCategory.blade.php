<div>
    <label for="">Enter Category</label>
    <input type="text" class="form-control my-2" id="category_name" value="{{ $category->name }}" name="category_name">
    <label for="">Enter Category Description</label>
    <input type="text" class="form-control my-2" id="category_desc" value="{{ $category->description }}" name="category_desc">

    <input type="text" value="{{ $category->id }}" id="category_id" name="category_id" hidden>
    <button type="submit" class="btn btn-primary update-category">Update Category</button>
</div>