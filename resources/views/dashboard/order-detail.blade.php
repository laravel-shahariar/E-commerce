<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - LUXORA Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #000000;
            --secondary: #ffffff;
            --accent: #ff006e;
            --accent-alt: #00d9ff;
            --gray-900: #0f0f0f;
            --gray-800: #1a1a1a;
            --gray-700: #2d2d2d;
            --gray-600: #404040;
            --gray-500: #636363;
            --gray-400: #8f8f8f;
            --gray-300: #b3b3b3;
            --gray-200: #d9d9d9;
            --gray-100: #f5f5f5;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--gray-100);
            color: var(--gray-900);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: var(--primary);
            color: var(--secondary);
            padding: 30px 20px;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            font-size: 22px;
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255, 0, 110, 0.2);
            color: var(--secondary);
            border-left-color: var(--accent);
        }

        .sidebar-link-icon {
            font-size: 18px;
            min-width: 20px;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 70px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            z-index: 999;
            transition: left 0.3s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            height: 100%;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--gray-900);
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--gray-900);
            margin-right: 10px;
        }

        .navbar-title {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            margin-top: 70px;
            padding: 40px;
            transition: margin-left 0.3s ease;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .order-title-section h1 {
            font-size: 32px;
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .order-meta {
            font-size: 14px;
            color: var(--gray-600);
        }

        .order-status {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-delivered {
            background: rgba(0, 179, 119, 0.2);
            color: #00b377;
        }

        .badge-shipped {
            background: rgba(0, 217, 255, 0.2);
            color: var(--accent-alt);
        }

        .badge-processing {
            background: rgba(255, 165, 0, 0.2);
            color: #ff9800;
        }

        .badge-confirmed {
            background: rgba(0, 179, 119, 0.2);
            color: #00b377;
        }

        .badge-cancelled {
            background: rgba(255, 100, 100, 0.2);
            color: #ff6464;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 10px 20px;
            border: 1px solid var(--gray-300);
            background: var(--secondary);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: var(--gray-100);
            border-color: var(--accent);
            color: var(--accent);
        }

        .action-btn.primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-alt) 100%);
            color: var(--secondary);
            border: none;
        }

        /* Grid Layout */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .card {
            background: var(--secondary);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 25px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-divider {
            border-top: 1px solid var(--gray-200);
            margin: 20px 0;
        }

        /* Order Items */
        .order-items {
            margin-bottom: 20px;
        }

        .item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(255, 0, 110, 0.1) 0%, rgba(0, 217, 255, 0.1) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            flex-shrink: 0;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .item-meta {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 5px;
        }

        .item-price {
            font-weight: 600;
            color: var(--accent);
        }

        /* Summary */
        .summary {
            background: var(--gray-100);
            padding: 15px;
            border-radius: 8px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 1px solid var(--gray-300);
            padding-top: 12px;
            font-size: 16px;
            font-weight: 600;
            color: var(--accent);
        }

        /* Customer Info */
        .customer-card {
            background: var(--gray-100);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .customer-name {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .customer-detail {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 5px;
        }

        .customer-detail strong {
            color: var(--gray-900);
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -30px;
            top: 8px;
            width: 12px;
            height: 12px;
            background: var(--accent);
            border-radius: 50%;
            border: 3px solid var(--secondary);
            box-shadow: 0 0 0 2px var(--accent);
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-time {
            font-size: 12px;
            font-weight: 600;
            color: var(--accent);
        }

        .timeline-description {
            font-size: 13px;
            color: var(--gray-600);
            margin-top: 3px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 30px;
            color: var(--gray-600);
            font-size: 12px;
            border-top: 1px solid var(--gray-200);
            margin-top: 60px;
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            header {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 25px 15px;
            }

            .menu-toggle {
                display: block;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-title-section h1 {
                font-size: 24px;
            }

            .action-buttons {
                width: 100%;
            }

            .action-btn {
                flex: 1;
            }

            .item {
                gap: 10px;
            }

            .item-image {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 15px 10px;
            }

            .order-title-section h1 {
                font-size: 20px;
            }

            .card {
                padding: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }

            .item-image {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }

            .item-name {
                font-size: 13px;
            }
        }

        /* Print View */
        @media print {
            @page {
                size: auto;
                margin: 12mm;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .sidebar,
            header,
            footer,
            .no-print,
            .action-buttons,
            button,
            form,
            select {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .order-header {
                margin-bottom: 18px !important;
                padding-bottom: 0 !important;
                border-bottom: none !important;
                align-items: center !important;
            }

            .order-title-section h1 {
                font-size: 24px !important;
                font-weight: 600 !important;
                letter-spacing: 1px !important;
                margin-bottom: 4px !important;
            }

            .order-meta {
                font-size: 12px !important;
            }

            .content-grid {
                display: grid !important;
                grid-template-columns: 1.6fr 1fr !important;
                gap: 18px !important;
                margin-bottom: 0 !important;
            }

            .card {
                background: #ffffff !important;
                border: 1px solid #d9d9d9 !important;
                border-radius: 8px !important;
                padding: 16px !important;
                box-shadow: none !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .card + .card {
                margin-top: 16px !important;
            }

            .card-title {
                font-size: 14px !important;
                margin-bottom: 12px !important;
            }

            .item {
                padding: 10px 0 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .item-image {
                width: 54px !important;
                height: 54px !important;
                font-size: 24px !important;
            }

            .summary,
            .customer-card {
                background: #f7f7f7 !important;
                padding: 12px !important;
            }

            .summary-row {
                padding: 5px 0 !important;
                font-size: 13px !important;
            }

            .timeline-item {
                margin-bottom: 12px !important;
            }
        }
    </style>
</head>
<body>
    <x-dashboard-menu active="orders" />

    <!-- Header -->
    <header>
        <div class="navbar">
            <div class="navbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                <button class="back-btn" onclick="goBack()">←</button>
                <div class="navbar-title">Order Details</div>
            </div>
            <div style="font-size: 20px; cursor: pointer;">🔔</div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @php
            $orderYear = $order->created_at ? $order->created_at->format('Y') : date('Y');
            $orderCode = '#ORD-' . $orderYear . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT);
            $displayStatus = $order->status === 'pending' ? 'confirmed' : strtolower($order->status);
            $customerName = $order->user->name ?? ($order->address->name ?? 'Guest');
            $shippingName = $order->address->name ?? $customerName;
            $customerEmail = $order->user->email ?? ($order->address->email ?? 'N/A');
            $customerPhone = $order->address->phone_number ?? ($order->user->phone_number ?? 'N/A');
            $memberSince = $order->user && $order->user->created_at ? $order->user->created_at->format('M Y') : 'N/A';
            $placedAtIso = $order->created_at ? $order->created_at->copy()->utc()->toIso8601String() : '';
            $updatedAtIso = $order->updated_at ? $order->updated_at->copy()->utc()->toIso8601String() : '';
            $memberSinceIso = $order->user && $order->user->created_at ? $order->user->created_at->copy()->utc()->toIso8601String() : '';
        @endphp

        @if (session('success'))
            <div class="no-print" style="background: rgba(0, 179, 119, 0.15); border: 1px solid #00b377; color: #008a5c; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Order Header -->
        <div class="order-header">
            <div class="order-title-section">
                <h1>{{ $orderCode }}</h1>
                <div class="order-meta" @if($placedAtIso) data-utc="{{ $placedAtIso }}" data-date-format="placed" @endif>Placed on {{ $order->created_at ? $order->created_at->format('F j, Y \a\t g:i A') : 'N/A' }}</div>
            </div>
            <div class="order-status">
                <span class="badge badge-{{ $displayStatus }}">{{ ucfirst($displayStatus) }}</span>
                <form class="no-print" method="POST" action="{{ route('dashboard.order.status', $order->id) }}" style="margin: 0;">
                    @csrf
                    <select name="status" class="action-btn" onchange="this.form.submit()" aria-label="Change order status">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Packed / Processing</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </form>
                <div class="action-buttons no-print">
                    <button class="action-btn primary" onclick="window.print()">Print</button>
                    <button class="action-btn" onclick="window.print()">Invoice</button>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Left Column -->
            <div>
                <!-- Order Items -->
                <div class="card">
                    <div class="card-title">📦 Order Items</div>
                    <div class="order-items">
                        @forelse ($order->items as $item)
                            @php
                                $itemImage = $item->image ?? ($item->product ? $item->product->image : null);
                            @endphp
                            <div class="item">
                                <div class="item-image">
                                    @if ($itemImage && file_exists(public_path('photo/' . $itemImage)))
                                        <img src="{{ asset('photo/' . $itemImage) }}" alt="{{ $item->product->name ?? 'Product' }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                    @elseif ($itemImage && file_exists(public_path($itemImage)))
                                        <img src="{{ asset($itemImage) }}" alt="{{ $item->product->name ?? 'Product' }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                    @elseif ($itemImage && (filter_var($itemImage, FILTER_VALIDATE_URL) || str_starts_with($itemImage, 'http')))
                                        <img src="{{ $itemImage }}" alt="{{ $item->product->name ?? 'Product' }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                    @else
                                        {{ $itemImage ?: '📦' }}
                                    @endif
                                </div>
                                <div class="item-details">
                                    <div class="item-name">{{ $item->product->name ?? 'Product #' . $item->product_id }}</div>
                                    @if ($item->product && ($item->product->size || $item->product->brand))
                                        <div class="item-meta">
                                            @if ($item->product->size)
                                                Size: {{ $item->product->size->name }}
                                            @endif
                                            @if ($item->product->size && $item->product->brand)
                                                |
                                            @endif
                                            @if ($item->product->brand)
                                                Brand: {{ $item->product->brand->name }}
                                            @endif
                                        </div>
                                    @endif
                                    <div class="item-meta">Quantity: {{ $item->quantity }}</div>
                                    <div class="item-price">₹{{ number_format($item->total_price, 0) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="item-meta">No items found for this order.</div>
                        @endforelse
                    </div>

                    <div class="card-divider"></div>

                    <!-- Summary -->
                    <div class="summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($order->sub_total, 0) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>₹{{ number_format($order->delivery_charge, 0) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <span>₹{{ number_format($order->vat, 0) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Discount</span>
                            <span>-₹{{ number_format($order->discount, 0) }}</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>₹{{ number_format($order->grand_total, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="card" style="margin-top: 25px;">
                    <div class="card-title">📍 Shipping Address</div>
                    <div class="customer-card">
                        <div class="customer-name">{{ $shippingName }}</div>
                        @if ($order->address)
                            <div class="customer-detail">{{ $order->address->address }}</div>
                            <div class="customer-detail">
                                {{ collect([$order->address->district, $order->address->city, $order->address->province])->filter()->unique()->implode(', ') }}
                                {{ $order->address->postal_code }}
                            </div>
                        @else
                            <div class="customer-detail">No shipping address available.</div>
                        @endif
                        <div class="customer-detail" style="margin-top: 8px;"><strong>Phone:</strong> {{ $customerPhone }}</div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="card" style="margin-top: 25px;">
                    <div class="card-title">💳 Payment Details</div>
                    <div class="customer-detail" style="margin-bottom: 10px;"><strong>Method:</strong> Standard Checkout</div>
                    <div class="customer-detail" style="margin-bottom: 10px;"><strong>Amount:</strong> ₹{{ number_format($order->grand_total, 0) }}</div>
                    <div class="customer-detail"><strong>Status:</strong> <span class="badge badge-{{ $displayStatus }}" style="font-size: 11px;">{{ $order->status === 'cancelled' ? 'Cancelled' : ($order->status === 'delivered' ? 'Paid' : ucfirst($displayStatus)) }}</span></div>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <!-- Customer Info -->
                <div class="card">
                    <div class="card-title">👤 Customer Info</div>
                    <div class="customer-card">
                        <div class="customer-name">{{ $customerName }}</div>
                        <div class="customer-detail"><strong>Email:</strong> {{ $customerEmail }}</div>
                        <div class="customer-detail"><strong>Phone:</strong> {{ $customerPhone }}</div>
                        <div class="customer-detail"><strong>Member Since:</strong> <span @if($memberSinceIso) data-utc="{{ $memberSinceIso }}" data-date-format="month-year" @endif>{{ $memberSince }}</span></div>
                    </div>
                    <div style="padding: 15px; background: var(--gray-100); border-radius: 8px;">
                        <div class="summary-row" style="margin-bottom: 8px;">
                            <span>Total Orders</span>
                            <span style="font-weight: 600;">{{ number_format($customerOrderCount ?? 0) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Total Spent</span>
                            <span style="font-weight: 600; color: var(--accent);">₹{{ number_format($customerTotalSpent ?? 0, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="card" style="margin-top: 25px;">
                    <div class="card-title">📅 Order Timeline</div>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <div class="timeline-time" @if($placedAtIso) data-utc="{{ $placedAtIso }}" data-date-format="timeline" @endif>{{ $order->created_at ? $order->created_at->format('M j, g:i A') : 'N/A' }}</div>
                                <div class="timeline-description">Order Placed</div>
                            </div>
                        </div>

                        @if (in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']))
                            <div class="timeline-item">
                                <div class="timeline-content">
                                    <div class="timeline-time" @if($placedAtIso) data-utc="{{ $placedAtIso }}" data-date-format="timeline" @endif>{{ $order->created_at ? $order->created_at->format('M j, g:i A') : 'N/A' }}</div>
                                    <div class="timeline-description">Order Confirmed</div>
                                </div>
                            </div>
                        @endif

                        @if (in_array($order->status, ['processing', 'shipped', 'delivered']))
                            <div class="timeline-item">
                                <div class="timeline-content">
                                    <div class="timeline-time" @if($updatedAtIso) data-utc="{{ $updatedAtIso }}" data-date-format="timeline" @endif>{{ $order->updated_at ? $order->updated_at->format('M j, g:i A') : 'N/A' }}</div>
                                    <div class="timeline-description">Processing Started</div>
                                </div>
                            </div>
                        @endif

                        @if (in_array($order->status, ['shipped', 'delivered']))
                            <div class="timeline-item">
                                <div class="timeline-content">
                                    <div class="timeline-time" @if($updatedAtIso) data-utc="{{ $updatedAtIso }}" data-date-format="timeline" @endif>{{ $order->updated_at ? $order->updated_at->format('M j, g:i A') : 'N/A' }}</div>
                                    <div class="timeline-description">Shipped</div>
                                </div>
                            </div>
                        @endif

                        @if ($order->status === 'delivered')
                            <div class="timeline-item">
                                <div class="timeline-content">
                                    <div class="timeline-time" @if($updatedAtIso) data-utc="{{ $updatedAtIso }}" data-date-format="timeline" @endif>{{ $order->updated_at ? $order->updated_at->format('M j, g:i A') : 'N/A' }}</div>
                                    <div class="timeline-description">Delivered</div>
                                </div>
                            </div>
                        @endif

                        @if ($order->status === 'cancelled')
                            <div class="timeline-item">
                                <div class="timeline-content">
                                    <div class="timeline-time" @if($updatedAtIso) data-utc="{{ $updatedAtIso }}" data-date-format="timeline" @endif>{{ $order->updated_at ? $order->updated_at->format('M j, g:i A') : 'N/A' }}</div>
                                    <div class="timeline-description">Cancelled</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card no-print" style="margin-top: 25px;">
                    <div class="action-buttons" style="flex-direction: column; gap: 10px;">
                        <button class="action-btn" style="width: 100%;">📧 Send Email</button>
                        <button class="action-btn" style="width: 100%;">📞 Contact Customer</button>
                        <button class="action-btn" style="width: 100%;">📝 Add Note</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 LUXORA Admin Dashboard. All rights reserved.</p>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
            }
        }

        function goBack() {
            window.history.back();
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'modern-index.html';
            }
        }

        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('active');
            }
        });

        // Convert UTC timestamps to viewer's local date and time
        document.querySelectorAll('[data-utc]').forEach(el => {
            const utcValue = el.getAttribute('data-utc');
            const format = el.getAttribute('data-date-format');
            if (!utcValue) return;

            const date = new Date(utcValue);
            if (isNaN(date.getTime())) return;

            if (format === 'placed') {
                const datePart = date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
                const timePart = date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
                el.textContent = `Placed on ${datePart} at ${timePart}`;
            } else if (format === 'timeline') {
                const datePart = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                const timePart = date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
                el.textContent = `${datePart}, ${timePart}`;
            } else if (format === 'month-year') {
                el.textContent = date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
            }
        });
    </script>
</body>
</html>
