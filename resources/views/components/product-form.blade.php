@props(['product'=>null])
@if($errors->any())<div role="alert" class="form-errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="editor" method="POST" action="{{ $product ? route('product.update',$product->id) : route('product.store') }}" enctype="multipart/form-data">@csrf @if($product) @method('PUT') @endif
<label for="title">Product title</label><input id="title" name="title" maxlength="255" required value="{{ old('title',$product?->title) }}">
<label for="name">Creator / artist / studio</label><input id="name" name="name" maxlength="255" required value="{{ old('name',$product?->name) }}">
<label for="product_type_id">Category</label><select id="product_type_id" name="product_type_id" required>@foreach(\App\Models\ProductType::orderBy('type')->get() as $type)<option value="{{ $type->id }}" @selected((string)old('product_type_id',$product?->product_type_id)===(string)$type->id)>{{ $type->type }}</option>@endforeach</select>
<label for="price">Price (£, whole pounds)</label><input id="price" name="price" type="number" min="0" max="1000" step="1" required value="{{ old('price',$product?->price) }}">
<label for="image">Cover image (JPEG, PNG or GIF, up to 2 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif">
<div class="card-bottom"><button class="replay-btn">{{ $product ? 'Save changes' : 'Create product' }}</button><a href="{{ route('home') }}">Cancel</a></div></form>