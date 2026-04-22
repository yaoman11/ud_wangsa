<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Request - UD Wangsa Jaya Food</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .brand-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .brand-header p {
            font-size: 1.1rem;
            font-weight: 300;
            opacity: 0.95;
        }

        .order-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .card-header-custom h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.75rem;
        }

        .card-body-custom {
            padding: 2.5rem;
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        @media (max-width: 576px) {
            .brand-header h1 {
                font-size: 1.75rem;
            }

            .card-body-custom {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="brand-header">
            <h1>UD Wangsa Jaya Food</h1>
            <p>Quality Food Products for Your Business</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card order-card">
                    <div class="card-header-custom">
                        <h3>Order Request</h3>
                    </div>
                    <div class="card-body-custom">

                        @if(session('success'))
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('public.order.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">Your Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" placeholder="e.g., 08123456789" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-submit w-100">Submit Order Request</button>
                            
                            <a href="{{ route('public.home') }}" class="btn btn-outline-secondary w-100 mt-3" style="border-radius: 10px; padding: 0.875rem 2rem; font-weight: 600;">
                                <i class="bi bi-arrow-left me-2"></i>Back to Home
                            </a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>