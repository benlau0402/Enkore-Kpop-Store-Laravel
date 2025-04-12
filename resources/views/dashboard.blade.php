<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="container my-5">
        <div class="row g-3">
            <!-- Total Visitors Card -->
            <div class="col-md-3">
                <div class="p-3 bg-white dashboard-card text-center" style="height: 126px;">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-eye dashboard-icon icon-visitors"></i>
                        <div class="text-start">
                            <div class="dashboard-title">Total Visitors</div>
                            <div class="dashboard-value">{{ $visitors }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Card -->
            <div class="col-md-3">
                <div class="p-3 bg-white dashboard-card text-center">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-box-seam dashboard-icon icon-products"></i>
                        <div class="text-start">
                            <div class="dashboard-title">Products</div>
                            <div class="dashboard-value">{{ $products }}</div>
                        </div>
                    </div>
                    <a href="{{ route('inventory-management') }}" class="dashboard-link">Details</a>
                </div>
            </div>

            <!-- Orders Card -->
            <div class="col-md-3">
                <div class="p-3 bg-white dashboard-card text-center">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-cart-check dashboard-icon icon-orders"></i>
                        <div class="text-start">
                            <div class="dashboard-title">Orders</div>
                            <div class="dashboard-value">{{ $orders }}</div>
                        </div>
                    </div>
                    <a href="{{ route('shipping-management') }}" class="dashboard-link">Orders</a>
                </div>
            </div>

            <!-- Users Card -->
            <div class="col-md-3">
                <div class="p-3 bg-white dashboard-card text-center">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-people dashboard-icon icon-users"></i>
                        <div class="text-start">
                            <div class="dashboard-title">Users</div>
                            <div class="dashboard-value">{{ $users }}</div>
                        </div>
                    </div>
                    <a href="{{ route('user-management') }}" class="dashboard-link">Users</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <style>
      .dashboard-card {
        box-shadow: 0 1px 3px rgba(0,0,0,.1);
        border-radius: 5px;
        transition: box-shadow 0.2s ease;
      }
      .dashboard-card:hover {
        box-shadow: 0 3px 6px rgba(0,0,0,.2);
      }
      .dashboard-icon {
        font-size: 2rem;
        margin-right: 1rem;
      }
      .dashboard-title {
        font-size: 1.2rem;
        font-weight: 600;
      }
      .dashboard-value {
        font-size: 1.5rem;
        font-weight: 700;
      }
      .icon-visitors { color: #f59e0b; }
      .icon-products { color: #10b981; }
      .icon-orders   { color: #f97316; }
      .icon-users    { color: #3b82f6; }

      .dashboard-link {
          display: inline-block;
          margin-top: 0.5rem;
          color: #6b7280;
          font-size: 0.9rem;
          text-decoration: none;
      }
      .dashboard-link:hover {
          text-decoration: underline;
          color: #374151;
      }
    </style>
</x-app-layout>
