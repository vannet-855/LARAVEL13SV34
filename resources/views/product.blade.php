<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --text-color: #f8fafc;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --card-bg: rgba(255, 255, 255, 0.05);
            --dialog-bg: rgba(15, 23, 42, 0.7);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: radial-gradient(circle at top right, #1e293b, #0f172a);
        }

        .container {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            margin-top: 0;
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            line-height: 1.2;
        }

        .product-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .product-list li a {
            display: block;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-color);
            text-decoration: none;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .product-list li a:hover {
            background: rgba(59, 130, 246, 0.15);
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
        }

        /* Dialog styles */
        dialog {
            background: var(--card-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            color: var(--text-color);
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        dialog::backdrop {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
        }

        dialog[open] {
            animation: dialogPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes dialogPop {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }

        .dialog-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #93c5fd;
        }

        .dialog-id {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #34d399, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1.5rem 0;
            line-height: 1.2;
        }

        .btn-close {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 1rem;
        }

        .btn-close:hover {
            background: var(--accent-hover);
            transform: scale(1.05);
        }
        
        .direct-visit {
            margin-top: 2rem; 
            color: #94a3b8;
            font-size: 0.9rem;
            padding: 1rem;
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Product Form</h1>
        <ul class="product-list">
            <li><a href="/product/1" data-id="1">Product 1</a></li>
            <li><a href="/product/2" data-id="2">Product 2</a></li>
            <li><a href="/product/3" data-id="3">Product 3</a></li>
        </ul>

        @if(isset($productID))
            <div class="direct-visit">
                You navigated directly. Viewing Product ID: <strong style="color: #60a5fa">{{ $productID }}</strong>
            </div>
        @endif
    </div>

    <!-- The native Dialog Modal -->
    <dialog id="productDialog">
        <div class="dialog-title">Product Details</div>
        <div>You selected product ID:</div>
        <div class="dialog-id" id="dialogProductId"></div>
        <button class="btn-close" id="closeDialog">Awesome!</button>
    </dialog>

    <script>
        const dialog = document.getElementById('productDialog');
        const dialogProductId = document.getElementById('dialogProductId');
        const closeBtn = document.getElementById('closeDialog');
        const productLinks = document.querySelectorAll('.product-list a');

        // Check if there's a product ID provided by Laravel directly on page load
        @if(isset($productID))
            dialogProductId.textContent = "{{ $productID }}";
            dialog.showModal();
        @endif

        productLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault(); 
                const productId = this.getAttribute('data-id');
                const href = this.getAttribute('href');
                
                // Update the URL in the browser without reloading the page
                window.history.pushState({ path: href }, '', href);
                
                dialogProductId.textContent = productId;
                dialog.showModal();
            });
        });

        closeBtn.addEventListener('click', () => {
            dialog.close();
        });

        // Close dialog when clicking outside of it
        dialog.addEventListener('click', (e) => {
            const dialogDimensions = dialog.getBoundingClientRect();
            if (
                e.clientX < dialogDimensions.left ||
                e.clientX > dialogDimensions.right ||
                e.clientY < dialogDimensions.top ||
                e.clientY > dialogDimensions.bottom
            ) {
                dialog.close();
            }
        });
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
            // When navigating back, either reload or just close the dialog
            location.reload();
        });
    </script>
</body>
</html>