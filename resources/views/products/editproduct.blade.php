<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Edit Product Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <style>
        .form-card {
            max-width: 580px;
            width: 100%;
        }
        .action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        .action-bar > * {
            flex: 1 1 140px;
        }
    </style>
</head>
<body class="liquid-glass-body">
    <div class="d-flex justify-content-center align-items-center page-shell">
        <div class="glass-surface form-card p-3 p-sm-4 p-md-5">
            @if($errors->any())
                <div class="alert alert-danger alert-glass alert-dismissible fade show" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('product.update', $product->productid) }}" class="glass-form">
                @csrf
                @method('PUT')
                <h1 class="text-center mb-4 glass-title glass-title-edit">UPDATE PRODUCT INFORMATION</h1>

                <div class="field-group">
                    <label for="productname" class="form-label">ProductName: <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="input-group @error('productname') is-invalid-group @enderror">
                        <span class="input-group-text text-info">
                            <i class="bi bi-cart" aria-hidden="true"></i>
                        </span>
                        <input type="text" class="form-control @error('productname') is-invalid @enderror"
                               name="productname" id="productname"
                               value="{{ old('productname', $product->productname) }}" enterkeyhint="next" autocomplete="off"
                               @error('productname') aria-invalid="true" aria-describedby="productname-error" @enderror required>
                    </div>
                    @error('productname')
                        <div id="productname-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="price" class="form-label">Price: <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="input-group @error('price') is-invalid-group @enderror">
                        <span class="input-group-text text-success">
                            <i class="bi bi-currency-dollar" aria-hidden="true"></i>
                        </span>
                        <input type="number" step="0.01" min="0" inputmode="decimal"
                               class="form-control @error('price') is-invalid @enderror"
                               name="price" id="price"
                               value="{{ old('price', $product->price) }}" enterkeyhint="next"
                               @error('price') aria-invalid="true" aria-describedby="price-error" @enderror required>
                    </div>
                    @error('price')
                        <div id="price-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="quantity" class="form-label">Quantity: <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="input-group @error('quantity') is-invalid-group @enderror">
                        <span class="input-group-text text-danger">
                            <i class="bi bi-basket" aria-hidden="true"></i>
                        </span>
                        <input type="number" min="0" inputmode="numeric"
                               class="form-control @error('quantity') is-invalid @enderror"
                               name="quantity" id="quantity"
                               value="{{ old('quantity', $product->quantity) }}" enterkeyhint="next"
                               @error('quantity') aria-invalid="true" aria-describedby="quantity-error" @enderror required>
                    </div>
                    @error('quantity')
                        <div id="quantity-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="description" class="form-label">Description:</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              name="description" id="description" rows="3"
                              placeholder="Enter your description"
                              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div id="description-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="catid" class="form-label">CategoryName: <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="input-group @error('catid') is-invalid-group @enderror">
                        <span class="input-group-text text-primary">
                            <i class="bi bi-bag-check" aria-hidden="true"></i>
                        </span>
                        <select class="form-select @error('catid') is-invalid @enderror"
                                name="catid" id="catid"
                                @error('catid') aria-invalid="true" aria-describedby="catid-error" @enderror required>
                            @foreach($categories as $category)
                                <option value="{{ $category->categoryid }}" {{ old('catid', $product->catid) == $category->categoryid ? 'selected' : '' }}>
                                    {{ $category->categoryname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('catid')
                        <div id="catid-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="action-bar">
                    <button type="submit" class="btn btn-glass btn-glass-primary">
                        <i class="bi bi-check-circle" aria-hidden="true"></i> Update
                    </button>
                    <a href="{{ route('product.list') }}" class="btn btn-glass btn-glass-secondary">
                        <i class="bi bi-arrow-left-circle" aria-hidden="true"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
