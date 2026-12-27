
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pending Pickups</title>

    
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 11px;
            margin: 0;
        }

        h1 {
            text-align: center;
            font-size: 19px;
            margin: 0 0 16px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #333;
        }

        h2 {
            font-size: 14px;
            margin: 0 0 8px 0;
            border-bottom: 1px solid #999;
            padding-bottom: 5px;
            text-align: right;
        }

        .customer {
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .order {
            border: 1px solid #ccc;
            padding: 7px 9px;
            margin-bottom: 7px;
            border-radius: 4px;
            page-break-inside: avoid;
        }

        .order-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .item {
            text-align: right;
            font-size: 11px;
            margin: 3px 0;
        }

        .empty {
            text-align: center;
            margin-top: 35px;
            color: #777;
        }
    </style>

</head>
<body>

    <h1>Pickups</h1>

    @php
        $allOrders = $orders->flatten();

        $orderNumbers = $allOrders->values()->mapWithKeys(function ($order, $index) {
            return [$order->id => $index + 1];
        });
    @endphp

    @forelse ($orders as $customerOrders)

        @php
            $customer = $customerOrders->first()->customer;
        @endphp

        <div class="customer">

            @foreach ($customerOrders as $order)

                <div class="order">

                    <div class="order-title">
                        {{ $customer->name }}
                    </div>

                    @foreach ($order->items as $item)
                        <p class="item">
                            {{ $item->flavor->name }} × {{ $item->quantity }}
                        </p>
                    @endforeach

                    @foreach ($order->addOns as $addOn)
                        <p class="item">
                            {{ ucfirst(str_replace('_', ' ', $addOn->type)) }}
                            × {{ $addOn->quantity }}
                        </p>
                    @endforeach

                </div>

            @endforeach

        </div>

    @empty

        <p class="empty">No pending pickups!</p>

    @endforelse

</body>
</html>
