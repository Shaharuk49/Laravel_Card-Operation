<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="bg-dark text-center text-white py-3">
         <h1 class="h2">Card</h1>
    </div>

    <div class="container mt-4">
      <div class="row">
        <div class="d-flex justify-content-end p-0 mt-0">
               <a href="{{ route('products.create') }}" class="btn btn-dark">Add Product</a>
        </div>
         <div>
            @if(Session::has('success'))

               <div class="alert alert-success alert-dismissible fade show" role="alert">
                   {{ session('success') }}
                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>
            @endif
         </div>
          <div>
            @if(Session::has('error'))

               <div class="alert alert-danger alert-dismissible fade show" role="alert">
                   {{ session('error') }}
                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>
            @endif
         </div>
            
        <div class="card p-0 mt-3">
          <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Products</h4>
          </div>
          <div class="card-body shadow-lg">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Sku</th>
                            <th>Price</th>
                            <th width="100">status</th>
                            <th width="100" class="text-center">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @if($products->isNotEmpty())
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if(!empty($product->image))
                                            <img class="rounded" src="{{ asset('uploads/products/'.$product->image) }}" alt="{{ $product->name }}" width="50">
                                        @else
                                            <img src="https://placehold.co/600x400" alt="" width="50">
                                        @endif
                                        
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>${{ $product->price }}</td>
                                    <td>{{ ucfirst($product->status) }}</td>
                                    <td>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('are you sure delete')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger ">Delete</button>
                                        </form> 
                                       
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">No products available.</td>
                            </tr>
                        @endif
                    </tbody>

                </table>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>