<div class="d-flex flex-column">
    <div class="profile mt-3">
        <img src="{{ asset("images/profile image.jpg") }}" alt="">
        <h2 class="mb-2 text-center">{{ request()->cookie('username')}}</h2>
    </div>
    <div class="mt-4 menues">
        <a class="px-4 py-3 menu" href="{{ route('tricefAdmin.dashboard') }}">Dashboard</a>
        <a class="px-4 py-3 menu" href="{{ route('tricefAdmin.addCategory') }}">Add Categories</a>
        <a class="px-4 py-3 menu" href="{{ route('tricefAdmin.addProduct') }}">Add Products</a> 
        <a class="px-4 py-3 menu" href="{{ route('tricefAdmin.allProducts') }}">All Products</a>
        <a class="px-4 py-3 menu" href="{{ route('tricefAdmin.orders') }}">Orders</a>


    </div>
    <div class="fixed bottom-5 right-0 left-3">
        <button class="logout-btn"><a href="{{ route('tricefAdmin.logout') }}">Logout</a></button>
    </div>
</div>