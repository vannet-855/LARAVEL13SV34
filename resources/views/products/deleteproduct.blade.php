<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Delete Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <style>
        .delete-card {
            max-width: 440px;
            width: 100%;
            overflow: hidden;
        }
        .product-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #475569;
            text-transform: uppercase;
        }
        .confirm-title {
            text-wrap: balance;
        }
        .confirm-copy {
            text-wrap: pretty;
        }
        .action-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.65rem;
        }
        .action-bar > * {
            flex: 1 1 130px;
        }
        .product-name {
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .action-bar form {
            min-width: 0;
        }
        @media (max-width: 575.98px) {
            .page-shell {
                align-items: flex-start !important;
            }
            .delete-glass-header {
                padding-inline: 1rem !important;
            }
            .delete-content {
                padding: 1.25rem !important;
            }
            .action-bar {
                flex-direction: column;
            }
            .action-bar > *,
            .action-bar form {
                flex: 1 1 auto;
                width: 100%;
            }
            .action-bar .btn {
                min-height: 48px;
                width: 100%;
            }
        }
        @media (max-height: 520px) {
            .page-shell {
                align-items: flex-start !important;
            }
        }
    </style>
</head>
<body class="liquid-glass-body liquid-glass-backdrop">
    <div class="d-flex justify-content-center align-items-center page-shell">
        <div class="glass-surface delete-card">
            <div class="delete-glass-header d-flex justify-content-between align-items-center py-3 px-4">
                <span class="fw-semibold fs-6">
                    <i class="bi bi-trash me-2" aria-hidden="true"></i>Delete Product
                </span>
                <a href="{{ route('product.list') }}" class="btn-close btn-close-white close-hit" aria-label="Close"></a>
            </div>

            <div class="delete-content p-4 text-center">
                <div class="delete-icon-circle mb-3">
                    <i class="bi bi-trash text-danger fs-2" aria-hidden="true"></i>
                </div>

                <h4 class="fw-bold text-dark mb-2 confirm-title">Are you sure?</h4>
                <p class="text-secondary small mb-4 confirm-copy">
                    You are about to permanently delete this product. Please confirm that you want to continue.
                </p>

                <div class="product-info-box d-flex align-items-center text-start mb-3">
                    <i class="bi bi-box-seam text-warning-emphasis fs-4 me-3" aria-hidden="true"></i>
                    <div class="min-w-0">
                        <div class="product-label">Product Name</div>
                        <div class="product-name fw-bold text-dark">{{ $product->productname }}</div>
                    </div>
                </div>

                <p class="text-danger small fw-semibold mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>This action cannot be undone.
                </p>

                <div class="action-bar">
                    <a href="{{ route('product.list') }}" class="btn btn-glass btn-glass-secondary px-4">
                        <i class="bi bi-x-circle" aria-hidden="true"></i>Cancel
                    </a>
                    <form action="{{ route('product.destroy', $product->productid) }}" method="POST" class="d-flex">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-glass btn-glass-danger px-4 w-100">
                            <i class="bi bi-trash" aria-hidden="true"></i>Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
