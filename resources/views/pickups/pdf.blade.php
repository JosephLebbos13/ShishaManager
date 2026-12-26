
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pending Pickups</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 13px;
        }

        .customer h2,
        .item {
            text-align: right;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 17px;
            margin-bottom: 10px;
            border-bottom: 1px solid #999;
            padding-bottom: 6px;
        }

        .customer {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .order {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .order-title {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .item {
            margin: 4px 0;
        }

        .empty {
            text-align: center;
            margin-top: 50px;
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

            <h2>{{ $customer->name }}</h2>

            @foreach ($customerOrders as $order)

                <div class="order">

                    <div class="order-title">
                        Order #{{ $orderNumbers[$order->id] }}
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
