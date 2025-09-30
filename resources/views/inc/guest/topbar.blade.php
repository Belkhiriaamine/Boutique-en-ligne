<div class="container-fluid">
    <div class="row align-items-center py-3 px-xl-5">
        <!-- Logo -->
        <div class="col-lg-3 d-none d-lg-block">
            <a href="/" class="text-decoration-none">
                <h1 class="m-0 display-5 font-weight-semi-bold">
                    <span class="text-primary font-weight-bold border px-3 mr-1">F</span>riperie
                </h1>
            </a>
        </div>

        <!-- Search Bar -->
        <div class="col-lg-6 col-12 text-center mb-3 mb-lg-0">
            <form action="/products/search" method="POST">
                @csrf
                <div class="input-group">
                    <input 
                        type="text" 
                        class="form-control" 
                        placeholder="Search for products" 
                        name="keywords" 
                        style="border: 1px solid #ddd; border-right: none;">
                    <div class="input-group-append">
                        <button class="btn btn-primary px-4" type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
