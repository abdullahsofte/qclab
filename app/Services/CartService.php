<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $stockModel,
        $orderRepository,
        $viewDeliveryArea,
        $orderItemModel,
        $customerAddressModel,
        $voucherRepository;


    public function __construct(
        OrderRepository $orderRepository,
        OrderItem $orderItemModel,
    ) {
        $this->orderRepository = $orderRepository;
        $this->orderItemModel = $orderItemModel;
    }

    public function addToCart($request)
    {
        $quantity = $request->quantity;
        $stockId = $request->stockId;
        $stockInfo = $this->getStockInfo($stockId);
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';
        $item = $this->getProductInfo($stockInfo, $quantity);

        $cartKey = $this->getCartKey($userId);
        $cartItems = Session::get($cartKey, []);

        // Check if the item is already in the cart
        $existingItem = collect($cartItems)->first(function ($cartItem) use ($stockId) {
            return $cartItem['id'] == $stockId;
        });

        if ($existingItem) {
            // Update the quantity if the item is already in the cart
            $existingItem['quantity'] += $quantity;
        } else {
            // Add a new entry to the cart if the item is not in the cart
            $cartItems[] = $item;
        }

        Session::put($cartKey, $cartItems);

        return true;
    }

    private function getCartKey($userId)
    {
        return 'cart_' . $userId;
    }

    public function removeProduct($stockId)
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';
        $cartKey = $this->getCartKey($userId);
        $cartItems = Session::get($cartKey, []);

        // Find and remove the item with the given stockId
        $cartItems = array_filter($cartItems, function ($item) use ($stockId) {
            return $item['stock_id'] != $stockId;
        });

        Session::put($cartKey, $cartItems);

        return true;
    }

    public function clearCart()
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';

        $cartKey = $this->getCartKey($userId);

        Session::forget($cartKey);

        return true;
    }

    private function getStockInfo($stockId)
    {
        return $this->stockModel->where('stock_id', $stockId)->first();
    }

    private function getProductInfo($stockInfo, $quantity)
    {
        return [
            'id' => $stockInfo->stock_id,
            'name' => $stockInfo->product_name,
            'price' => $stockInfo->sell_rate * $quantity,
            'quantity' => $quantity,
            'stock_id' => $stockInfo->stock_id,
            'slug' => $stockInfo->slug,
            'thumbnail' => $stockInfo->thumbnail,
            'color' => $stockInfo->color_name,
            'size' => $stockInfo->size_name,
            'unit_price' => $stockInfo->sell_rate,
            'product_price' => $stockInfo->sell_rate * $quantity,
            'discount_rate' => ($this->discountAvailable($stockInfo)) ? ($stockInfo->discount) : 0.00,
            'discount' => ($this->discountAvailable($stockInfo)) ? ($quantity * $stockInfo->discount) : 0.00,
            'net_price' => (($stockInfo->sell_rate * $quantity) - (($this->discountAvailable($stockInfo)) ? ($quantity * $stockInfo->discount) : 0)),
        ];
    }

    private function discountAvailable($stockInfo)
    {
        if ($stockInfo->hasDiscount) {
            $currentTimestamp = strtotime(now()); // Assuming you are using strtotime

            $discountStartTimestamp = strtotime($stockInfo->discount_start_at);
            $discountEndTimestamp = strtotime($stockInfo->discount_end_at);

            return ($currentTimestamp >= $discountStartTimestamp && $currentTimestamp <= $discountEndTimestamp);
        }

        return false;
    }

    public function getCartInfos()
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';
        $cartKey = $this->getCartKey($userId);

        $cartItems = Session::get($cartKey, []);
        $totalItem = $this->totalItem($cartItems);
        $totalQuantity = $this->totalQuantity($cartItems);
        $totalPrice = $this->totalPrice($cartItems);
        $totalDiscount = $this->totalDiscount($cartItems);

        $cartInfos = [
            'items' => $cartItems,
            'totalItem' => $totalItem,
            'totalQuantity' => $totalQuantity,
            'totalPrice' => $totalPrice,
            'totalDiscount' => $totalDiscount,
        ];

        return $cartInfos;
    }

    private function totalItem($items)
    {
        return count($items);
    }

    private function totalPrice($items)
    {
        $totalPrice = 0;

        foreach ($items as $item) {
            $totalPrice += $item['product_price'];
        }

        return $totalPrice;
    }

    private function totalDiscount($items)
    {
        $totalDiscount = 0;

        foreach ($items as $item) {
            $totalDiscount += $item['discount'];
        }

        return $totalDiscount;
    }

    private function totalQuantity($items)
    {
        $totalQuantity = 0;

        foreach ($items as $item) {
            $totalQuantity += $item['quantity'];
        }

        return $totalQuantity;
    }



    function increaseProductQuantity($stockId)
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';
        $cartKey = $this->getCartKey($userId);
        $cartItems = Session::get($cartKey, []);

        foreach ($cartItems as &$item) {
            if ($item['stock_id'] == $stockId) {
                // Increment the quantity
                $item['quantity']++;
                // Update other values if needed
                $item['product_price'] = $item['unit_price'] * $item['quantity'];
                $item['discount'] = $this->calculateDiscount($item);
                $item['net_price'] = $item['product_price'] - $item['discount'];
                break; // Stop loop after finding the item
            }
        }

        Session::put($cartKey, $cartItems);

        return $this->getCartInfos(); // Return updated cart information
    }
    function reductProductQuantity($stockId)
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';
        $cartKey = $this->getCartKey($userId);
        $cartItems = Session::get($cartKey, []);

        foreach ($cartItems as &$item) {
            if ($item['stock_id'] == $stockId && $item['quantity'] > 1) {
                // Decrease the quantity
                $item['quantity']--;
                // Update other values if needed
                $item['product_price'] = $item['unit_price'] * $item['quantity'];
                $item['discount'] = $this->calculateDiscount($item);
                $item['net_price'] = $item['product_price'] - $item['discount'];
                break; // Stop loop after finding the item
            }
        }

        Session::put($cartKey, $cartItems);

        return $this->getCartInfos(); // Return updated cart information
    }

    // Helper function to calculate discount for an item
    private function calculateDiscount($item)
    {
        return ($this->discountAvailable($this->getStockInfo($item['stock_id']))) ? ($item['quantity'] * $item['discount_rate']) : 0.00;
    }
    public function reAddToCartAfterLogin($cartItems)
    {
        $userId = (auth()->guard('customer')->check()) ? 'customer-' . auth()->guard('customer')->user()->id : 'customer-0';

        $cartKey = $this->getCartKey($userId);

        Session::put($cartKey, $cartItems);

        return $this->getCartInfos(); // Return updated cart information
    }

    public function orderPlace($request)
    {
        $cartInfos = $this->getCartInfos();

        $request['customer_id'] = auth('customer')->user()->id;
        $request = $this->orderRequestInitiate($cartInfos, $request);
        $orderInfo = $this->orderRepository->create($request);
        if ($orderInfo) {
            $this->storeOrderStatusLog($orderInfo);
            if ($this->orderItemsStore($cartInfos, $orderInfo)) {
                return $orderInfo;
            } else {
                return false;
            }
        } else {
            return false;
        }
        return false;
    }

    public function getVoucherInfo($cartInfos, $request)
    {

        // $voucherCode = $request->voucher_code;
        $voucherCode = $request['voucher_code'];

        $discount = 0;

        $voucherInfo = $this->voucherRepository->query()
            ->where('voucher_code', $voucherCode)
            ->where('status', 'active')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->first();

        if ($voucherInfo) {


            $discount = $voucherInfo->is_discount_in_percent
                ? $cartInfos->total * ($voucherInfo->discount_amount / 100)
                : $voucherInfo->discount_amount;

            session()->put('voucher_code', $voucherCode);
            session()->put('voucher_discount', $discount);
            return ['voucher_discount' => $discount, 'voucher_id' => $voucherInfo->id];
        }


        session()->put('voucher_code', $voucherCode);
        session()->put('voucher_discount', $discount);

        return ['voucher_discount' => 0, 'voucher_id' => null];
    }
    private function orderRequestInitiate($cartInfos, $request)
    {
        $data = [
            'customer_id'      => auth('customer')->user()->id,
            'product_price'    => $cartInfos['totalPrice'],
            'product_discount' => $cartInfos['totalDiscount'],
            'invoice_discount' => $this->getVoucherInfo($cartInfos, $request)['voucher_discount'] ?? 0,
            'voucher_id'       => $this->getVoucherInfo($cartInfos, $request)['voucher_id'] ?? null,
            'delivery_charge'  => $this->getDeliveryCharge($request),
            'commission'       => $this->getOrderTotalCommission($cartInfos),
        ];

        $request = array_merge($request, $data);

        return $request;
    }

    private function getDeliveryCharge($request)
    {
        return $this->viewDeliveryArea
            ->where('union_id', $request['union_id'])
            ->where('union_status', 'Active')
            ->first()->delivery_charge ?? 150;
    }

    private function getOrderTotalCommission($cartInfos)
    {
        $totalCommission = 0;
        return $totalCommission;
    }

    private function orderItemsStore($cartInfos, $orderInfo)
    {
        //    dd($cartInfos);
        $items = $cartInfos['items'];
        $flag = false;
        foreach ($items as $itemKey => $item) {
            $stockInfo = $this->getStockInfo($item['stock_id']);

            $orderItem = [
                'seller_id' => $stockInfo->seller_id ?? null,
                'order_id' => $orderInfo->id ?? null,
                'stock_id' => $stockInfo->stock_id ?? null,
                'quantity' => $item['quantity'] ?? 0,
                'purchase_rate' => $stockInfo->purchase_rate ?? 0.00,
                'sell_rate' => $stockInfo->sell_rate ?? 0.00,
                'sell_price' => (($stockInfo->sell_rate ?? 0) * ($item['quantity'])),
                'discount' => $this->calculateDiscount($item),
                'commission' => $this->calculateCommission($item),
                'is_free' => 0,
            ];

            if ($this->orderItemModel->create($orderItem) && $this->reductStock($item)) {
                $flag = true;
            } else {
                $flag = false;
                break;
            }
        }

        return $flag;
    }
    private function calculateCommission($item)
    {
        $commission = 0;
        return $commission;
    }

    private function reductStock($item)
    {
        return true;
    }

    public function deliveryAreaList()
    {
        return $this->viewDeliveryArea;
    }

    public function customerLastDeliveryAddress($customerId)
    {
        $customerLastDeliveryAddress = $this->orderRepository->customerlastDeliveryAddress($customerId);

        if (!empty($customerLastDeliveryAddress)) {
            return $customerLastDeliveryAddress;
        } else {
            $customerLatestAddress = $this->customerAddressModel
                ->where('customer_id', $customerId)
                ->join('view_delivery_areas', 'view_delivery_areas.union_id', '=', 'customer_addresses.union_id')
                ->where('customer_addresses.status', 'Active')
                ->orderBy('customer_addresses.id', 'desc')
                ->selectRaw("customer_addresses.*,view_delivery_areas.*")
                ->latest()
                ->first();

            return $customerLatestAddress;
        }
    }

    public function customerAddresses($customerId)
    {
        return $this->customerAddressModel
            ->where('customer_id', $customerId)
            ->leftJoin('view_delivery_areas', 'customer_addresses.union_id', '=', 'view_delivery_areas.union_id')
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->latest()
            ->get()->take(4);
    }

    public function getOrderInfoForCustomer($order_no)
    {
        return $this->orderRepository->invoiceForCustomer($order_no);
    }

    private function storeOrderStatusLog($orderInfo)
    {
        return OrderStatusLog::create(['order_id' => $orderInfo->id, 'order_status_id' => 1]);
    }

    public function customerPurchaseStockIds($customerId)
    {

        // dd($this->orderRepository->list());

        return $this->orderRepository->list()
            ->where('customer_id', $customerId)
            ->where('orders.status', 'Active')
            ->where('orders.is_delivered', 1)
            ->whereNull('orders.deleted_at')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.status', 'Active')
            ->whereNull('order_items.deleted_at')
            ->pluck('order_items.stock_id')
            ->toArray();
    }
}
