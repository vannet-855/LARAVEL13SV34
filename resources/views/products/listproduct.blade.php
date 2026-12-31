<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>LIST PRODUCT INFORMATION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <style>
        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        #example {
            --label-1: "ID";
            --label-2: "Product";
            --label-3: "Price";
            --label-4: "Quantity";
            --label-5: "Amount";
            --label-6: "Description";
            --label-7: "Category";
        }
        .action-group {
            display: inline-flex;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .action-group .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
        }

        /* Mobile stacked card view via container query */
        @container product-table (width < 768px) {
            .dt-layout-row {
                display: flex;
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.65rem;
            }
            .dt-layout-cell {
                width: 100%;
                justify-content: space-between !important;
            }
            .dt-search {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                width: 100%;
            }
            .dt-search input {
                flex: 1;
                font-size: 16px;
            }
            .dt-length select {
                font-size: 16px;
            }
            .dt-paging .pagination {
                justify-content: center;
                flex-wrap: wrap;
            }

            #example,
            #example thead,
            #example tbody,
            #example tfoot,
            #example tr,
            #example th,
            #example td {
                display: block;
                width: 100%;
            }
            #example thead,
            #example tfoot {
                display: none;
            }
            #example tbody tr {
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0.68));
                border: 1px solid rgba(255, 255, 255, 0.85);
                border-radius: 18px;
                padding: 0.75rem 1rem;
                margin-block-end: 0.9rem;
                box-shadow: inset 0 1px 0 #ffffff, 0 8px 20px rgba(15, 23, 42, 0.08);
            }
            #example.table-striped > tbody > tr:nth-of-type(odd) > * {
                --bs-table-bg-type: transparent;
                box-shadow: none;
            }
            #example tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 0.75rem;
                padding: 0.5rem 0;
                border: 0;
                border-bottom: 1px solid rgba(148, 163, 184, 0.22);
                text-align: end;
                font-size: 0.95rem;
            }
            #example tbody td:nth-child(1)::before { content: var(--label-1); }
            #example tbody td:nth-child(2)::before { content: var(--label-2); }
            #example tbody td:nth-child(3)::before { content: var(--label-3); }
            #example tbody td:nth-child(4)::before { content: var(--label-4); }
            #example tbody td:nth-child(5)::before { content: var(--label-5); }
            #example tbody td:nth-child(6)::before { content: var(--label-6); }
            #example tbody td:nth-child(7)::before { content: var(--label-7); }

            #example tbody td:nth-child(-n+7)::before {
                font-weight: 700;
                font-size: 0.76rem;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                color: #475569;
                text-align: start;
                flex-shrink: 0;
            }
            #example tbody td:nth-child(2) {
                font-weight: 700;
                color: #0f172a;
            }
            #example tbody td:nth-child(5) {
                font-weight: 700;
                color: #15803d;
            }
            #example tbody td:last-child {
                border-bottom: 0;
                padding-top: 0.75rem;
                padding-bottom: 0.2rem;
                justify-content: stretch;
            }
            .action-group {
                display: flex;
                width: 100%;
                gap: 0.5rem;
            }
            .action-group .btn {
                flex: 1;
                min-block-size: 44px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body class="liquid-glass-body">
    <div class="container py-3 py-md-4 px-3">
        <div class="glass-toolbar page-header mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="glass-icon-badge">
                    <i class="bi bi-cart text-success fs-5" aria-hidden="true"></i>
                </span>
                <h2 class="glass-title glass-title-list mb-0">LIST PRODUCT INFORMATION</h2>
            </div>
            <a class="btn btn-glass btn-glass-primary px-3" href="{{ route('product.create') }}">
                <i class="bi bi-plus-circle" aria-hidden="true"></i>CREATE
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-glass alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="glass-surface glass-table-card">
            <div tabindex="0" role="region" aria-label="Product information list" class="table-wrapper">
                <table id="example" class="table table-striped table-hover align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th>PRODUCTID</th>
                            <th>PRODUCTNAME</th>
                            <th>PRICE($)</th>
                            <th>QUANTITY</th>
                            <th>AMOUNT($)</th>
                            <th>DESCRIPTION</th>
                            <th>CATEGORYNAME</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product as $listproduct)
                            <tr>
                                <td>{{ $listproduct->productid }}</td>
                                <td class="fw-semibold">{{ $listproduct->productname }}</td>
                                <td>${{ number_format((float) $listproduct->price, 2) }}</td>
                                <td>{{ $listproduct->quantity }} Unit</td>
                                <td class="fw-semibold text-success">${{ number_format((float) $listproduct->amount, 2) }}</td>
                                <td>{{ $listproduct->description ?: 'N/A' }}</td>
                                <td>
                                    <span class="category-pill">{{ $listproduct->category?->categoryname ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('product.edit', $listproduct->productid) }}" class="btn btn-glass btn-glass-primary btn-sm">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit
                                        </a>
                                        <a href="{{ route('product.delete', $listproduct->productid) }}" class="btn btn-glass btn-glass-danger btn-sm">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>PRODUCTID</th>
                            <th>PRODUCTNAME</th>
                            <th>PRICE($)</th>
                            <th>QUANTITY</th>
                            <th>AMOUNT($)</th>
                            <th>DESCRIPTION</th>
                            <th>CATEGORYNAME</th>
                            <th>ACTIONS</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.min.js"></script>
    <script>
        new DataTable('#example', {
            columnDefs: [
                { orderable: false, targets: 7 }
            ]
        });
    </script>
</body>
</html>
