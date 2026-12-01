<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Admin User',
            'full_name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@stylestock.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
            'phone' => '9876543210',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        $staff = User::create([
            'name' => 'Staff Member',
            'full_name' => 'Store Staff',
            'username' => 'staff',
            'email' => 'staff@stylestock.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'status' => 1,
            'phone' => '9876543211',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        $customerUser = User::create([
            'name' => 'Rahul Sharma',
            'full_name' => 'Rahul Sharma',
            'username' => 'rahul22',
            'email' => 'customer@stylestock.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'status' => 1,
            'phone' => '9820011223',
            'address' => 'Flat 402, Sunshine Apartments, Andheri West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        // 2. Categories
        $catMen = Category::create([
            'category_name' => "Men's Wear",
            'category_code' => 'MEN',
            'slug' => 'mens-wear',
            'description' => 'Latest collection of shirts, trousers, jackets and denim for men',
            'image' => 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=600&q=80',
            'status' => 1,
        ]);

        $catWomen = Category::create([
            'category_name' => "Women's Wear",
            'category_code' => 'WOMEN',
            'slug' => 'womens-wear',
            'description' => 'Trendy dresses, tops, bottoms and ethnic wear for women',
            'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80',
            'status' => 1,
        ]);

        $catKids = Category::create([
            'category_name' => "Kids' Wear",
            'category_code' => 'KIDS',
            'slug' => 'kids-wear',
            'description' => 'Comfortable, playful and colorful clothes for boys and girls',
            'image' => 'https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?auto=format&fit=crop&w=600&q=80',
            'status' => 1,
        ]);

        $catAcc = Category::create([
            'category_name' => 'Accessories',
            'category_code' => 'ACC',
            'slug' => 'accessories',
            'description' => 'Belts, caps, wallets, scarves and fashion essentials',
            'image' => 'https://images.unsplash.com/photo-1523779917675-b6ed3a42a561?auto=format&fit=crop&w=600&q=80',
            'status' => 1,
        ]);

        // 3. Suppliers
        $sup1 = Supplier::create([
            'supplier_name' => 'Vogue Textile Mills',
            'contact_person' => 'Suresh Kumar',
            'phone' => '9876500001',
            'email' => 'sales@voguetextile.com',
            'gst_number' => '27AAAAA1234A1Z5',
            'address' => 'Ring Road Textile Market, Ring Road',
            'city' => 'Surat',
            'state' => 'Gujarat',
            'status' => 1,
        ]);

        $sup2 = Supplier::create([
            'supplier_name' => 'Apex Garments Exports',
            'contact_person' => 'Rajesh Patel',
            'phone' => '9823400002',
            'email' => 'orders@apexgarments.com',
            'gst_number' => '24BBBBB5678B2Z6',
            'address' => 'GIDC Industrial Estate, Naroda',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'status' => 1,
        ]);

        $sup3 = Supplier::create([
            'supplier_name' => 'Modern Fabrics & Co',
            'contact_person' => 'Anjali Mehta',
            'phone' => '9812300003',
            'email' => 'info@modernfabrics.com',
            'gst_number' => '27CCCCC9999C3Z7',
            'address' => 'Lower Parel Business Hub',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'status' => 1,
        ]);

        // 4. Customers
        $c1 = Customer::create([
            'user_id' => $customerUser->id,
            'customer_name' => 'Rahul Sharma',
            'phone' => '9820011223',
            'email' => 'customer@stylestock.com',
            'address' => 'Flat 402, Sunshine Apartments, Andheri West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        $c2 = Customer::create([
            'user_id' => null,
            'customer_name' => 'Pooja Verma',
            'phone' => '9819922334',
            'email' => 'pooja.verma@example.com',
            'address' => 'B-12 Green Park Society, Viman Nagar',
            'city' => 'Pune',
            'state' => 'Maharashtra',
        ]);

        $c3 = Customer::create([
            'user_id' => null,
            'customer_name' => 'Amitabh Sen',
            'phone' => '9748833445',
            'email' => 'amitabh.sen@example.com',
            'address' => '14 Park Street, Flat 2B',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
        ]);

        // 5. Products & Variants
        $productsData = [
            [
                'product_code' => 'PRD-M-001',
                'product_name' => 'Slim-Fit Oxford Cotton Shirt',
                'category_id' => $catMen->id,
                'brand_name' => 'Arrow Modern',
                'supplier_id' => $sup1->id,
                'cost_price' => 650.00,
                'selling_price' => 1499.00,
                'discount_price' => 1199.00,
                'description' => 'A timeless classic tailored oxford shirt crafted from 100% breathable organic cotton. Features button-down collar and sleek modern cut.',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80',
                'season' => 'all_season',
                'is_trending' => true,
                'is_featured' => true,
                'views_count' => 142,
                'variants' => [
                    ['size' => 'M', 'color' => 'Navy Blue', 'sku' => 'PRD-M001-BLU-M', 'quantity' => 24, 'reorder' => 5],
                    ['size' => 'L', 'color' => 'Navy Blue', 'sku' => 'PRD-M001-BLU-L', 'quantity' => 18, 'reorder' => 5],
                    ['size' => 'M', 'color' => 'Classic White', 'sku' => 'PRD-M001-WHT-M', 'quantity' => 3, 'reorder' => 6], // low stock!
                    ['size' => 'L', 'color' => 'Classic White', 'sku' => 'PRD-M001-WHT-L', 'quantity' => 15, 'reorder' => 5],
                ]
            ],
            [
                'product_code' => 'PRD-M-002',
                'product_name' => 'Rugged Denim Trucker Jacket',
                'category_id' => $catMen->id,
                'brand_name' => "Levi's Craft",
                'supplier_id' => $sup2->id,
                'cost_price' => 1400.00,
                'selling_price' => 2999.00,
                'discount_price' => 2499.00,
                'description' => 'Heavyweight durable denim jacket with copper shank buttons, dual chest flap pockets and warm interior lining.',
                'image' => 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?auto=format&fit=crop&w=600&q=80',
                'season' => 'winter',
                'is_trending' => true,
                'is_featured' => true,
                'views_count' => 210,
                'variants' => [
                    ['size' => 'M', 'color' => 'Vintage Wash Blue', 'sku' => 'PRD-M002-VBL-M', 'quantity' => 12, 'reorder' => 4],
                    ['size' => 'L', 'color' => 'Vintage Wash Blue', 'sku' => 'PRD-M002-VBL-L', 'quantity' => 2, 'reorder' => 5], // low stock!
                    ['size' => 'XL', 'color' => 'Washed Black', 'sku' => 'PRD-M002-BLK-XL', 'quantity' => 10, 'reorder' => 3],
                ]
            ],
            [
                'product_code' => 'PRD-W-001',
                'product_name' => 'Floral Tiered Chiffon Maxi Dress',
                'category_id' => $catWomen->id,
                'brand_name' => 'Zara Couture',
                'supplier_id' => $sup3->id,
                'cost_price' => 900.00,
                'selling_price' => 2199.00,
                'discount_price' => 1899.00,
                'description' => 'Airy, whimsical floral print gown featuring feminine tiered ruffle skirt, smocked bodice, and adjustable shoulder straps.',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
                'season' => 'summer',
                'is_trending' => true,
                'is_featured' => true,
                'views_count' => 320,
                'variants' => [
                    ['size' => 'S', 'color' => 'Pastel Peach', 'sku' => 'PRD-W001-PCH-S', 'quantity' => 15, 'reorder' => 4],
                    ['size' => 'M', 'color' => 'Pastel Peach', 'sku' => 'PRD-W001-PCH-M', 'quantity' => 20, 'reorder' => 5],
                    ['size' => 'L', 'color' => 'Pastel Peach', 'sku' => 'PRD-W001-PCH-L', 'quantity' => 8, 'reorder' => 3],
                ]
            ],
            [
                'product_code' => 'PRD-W-002',
                'product_name' => 'High-Waist Ankle Length Stretch Denim',
                'category_id' => $catWomen->id,
                'brand_name' => 'H&M Studio',
                'supplier_id' => $sup2->id,
                'cost_price' => 800.00,
                'selling_price' => 1799.00,
                'discount_price' => 1499.00,
                'description' => 'Sculpting high-rise jeans crafted with 4-way stretch fabric for silhouette-enhancing fit and comfort.',
                'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=600&q=80',
                'season' => 'all_season',
                'is_trending' => false,
                'is_featured' => true,
                'views_count' => 95,
                'variants' => [
                    ['size' => 'S', 'color' => 'Charcoal Grey', 'sku' => 'PRD-W002-GRY-S', 'quantity' => 14, 'reorder' => 4],
                    ['size' => 'M', 'color' => 'Charcoal Grey', 'sku' => 'PRD-W002-GRY-M', 'quantity' => 16, 'reorder' => 5],
                    ['size' => 'L', 'color' => 'Indigo Blue', 'sku' => 'PRD-W002-IND-L', 'quantity' => 4, 'reorder' => 5], // low stock!
                ]
            ],
            [
                'product_code' => 'PRD-K-001',
                'product_name' => 'Kids Dinosaur Print Pure Cotton Tee',
                'category_id' => $catKids->id,
                'brand_name' => 'Little Tots',
                'supplier_id' => $sup1->id,
                'cost_price' => 250.00,
                'selling_price' => 599.00,
                'discount_price' => 449.00,
                'description' => 'Ultra-soft bio-washed combed cotton round-neck tee with vibrant glow-in-the-dark dinosaur graphic.',
                'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?auto=format&fit=crop&w=600&q=80',
                'season' => 'summer',
                'is_trending' => false,
                'is_featured' => true,
                'views_count' => 78,
                'variants' => [
                    ['size' => 'S', 'color' => 'Sunshine Yellow', 'sku' => 'PRD-K001-YEL-S', 'quantity' => 30, 'reorder' => 5],
                    ['size' => 'M', 'color' => 'Sunshine Yellow', 'sku' => 'PRD-K001-YEL-M', 'quantity' => 25, 'reorder' => 5],
                ]
            ],
            [
                'product_code' => 'PRD-A-001',
                'product_name' => 'Top-Grain Italian Leather Belt',
                'category_id' => $catAcc->id,
                'brand_name' => 'Tommy Hilfiger',
                'supplier_id' => $sup3->id,
                'cost_price' => 400.00,
                'selling_price' => 999.00,
                'discount_price' => 849.00,
                'description' => 'Handcrafted genuine top-grain cowhide leather belt with brushed gunmetal single-prong buckle.',
                'image' => 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?auto=format&fit=crop&w=600&q=80',
                'season' => 'all_season',
                'is_trending' => true,
                'is_featured' => true,
                'views_count' => 180,
                'variants' => [
                    ['size' => 'Free Size', 'color' => 'Coffee Brown', 'sku' => 'PRD-A001-BRN-FS', 'quantity' => 40, 'reorder' => 8],
                    ['size' => 'Free Size', 'color' => 'Matte Black', 'sku' => 'PRD-A001-BLK-FS', 'quantity' => 3, 'reorder' => 5], // low stock!
                ]
            ],
        ];

        $firstVariant = null;
        $secondVariant = null;

        foreach ($productsData as $p) {
            $variants = $p['variants'];
            unset($p['variants']);
            $product = Product::create($p);

            foreach ($variants as $v) {
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'sku' => $v['sku'],
                    'quantity' => $v['quantity'],
                    'reorder_level' => $v['reorder'],
                ]);

                if (!$firstVariant) $firstVariant = $variant;
                elseif (!$secondVariant) $secondVariant = $variant;

                // Log initial stock movement
                StockMovement::create([
                    'variant_id' => $variant->id,
                    'movement_type' => 'adjustment',
                    'reference_id' => null,
                    'quantity' => $v['quantity'],
                    'balance_after' => $v['quantity'],
                    'remarks' => 'Initial inventory opening balance',
                ]);
            }
        }

        // 6. Sample Purchases
        $purchase = Purchase::create([
            'purchase_no' => 'PUR-202610-001',
            'supplier_id' => $sup1->id,
            'purchase_date' => now()->subDays(10)->toDateString(),
            'total_amount' => 32500.00,
            'payment_status' => 'paid',
            'notes' => 'Bulk seasonal order for Men & Kids collection',
            'created_by' => $admin->id,
        ]);

        if ($firstVariant) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'variant_id' => $firstVariant->id,
                'quantity' => 50,
                'unit_cost' => 650.00,
                'subtotal' => 32500.00,
            ]);
        }

        // 7. Sample Sales (both POS and Online Storefront)
        $sale1 = Sale::create([
            'invoice_no' => 'INV-202610-001',
            'customer_id' => $c1->id,
            'user_id' => $customerUser->id,
            'sale_type' => 'online',
            'sale_date' => now()->subDays(2)->toDateString(),
            'total_amount' => 1499.00,
            'discount' => 300.00,
            'tax_amount' => 0.00,
            'final_amount' => 1199.00,
            'payment_method' => 'online',
            'payment_status' => 'paid',
            'order_status' => 'processing',
            'shipping_address' => 'Flat 402, Sunshine Apartments, Andheri West, Mumbai, MH',
            'notes' => 'Customer online order',
            'created_by' => null,
        ]);

        if ($firstVariant) {
            SaleItem::create([
                'sale_id' => $sale1->id,
                'variant_id' => $firstVariant->id,
                'quantity' => 1,
                'unit_price' => 1199.00,
                'subtotal' => 1199.00,
            ]);
            StockMovement::create([
                'variant_id' => $firstVariant->id,
                'movement_type' => 'sale',
                'reference_id' => $sale1->id,
                'quantity' => -1,
                'balance_after' => $firstVariant->quantity,
                'remarks' => 'Online customer order #' . $sale1->invoice_no,
            ]);
        }

        $sale2 = Sale::create([
            'invoice_no' => 'INV-202610-002',
            'customer_id' => $c2->id,
            'user_id' => null,
            'sale_type' => 'pos',
            'sale_date' => now()->toDateString(),
            'total_amount' => 2999.00,
            'discount' => 500.00,
            'tax_amount' => 0.00,
            'final_amount' => 2499.00,
            'payment_method' => 'upi',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'shipping_address' => 'Store POS counter',
            'notes' => 'Counter Walk-in POS Sale',
            'created_by' => $staff->id,
        ]);

        if ($secondVariant) {
            SaleItem::create([
                'sale_id' => $sale2->id,
                'variant_id' => $secondVariant->id,
                'quantity' => 1,
                'unit_price' => 2499.00,
                'subtotal' => 2499.00,
            ]);
            StockMovement::create([
                'variant_id' => $secondVariant->id,
                'movement_type' => 'sale',
                'reference_id' => $sale2->id,
                'quantity' => -1,
                'balance_after' => $secondVariant->quantity,
                'remarks' => 'Store POS sale #' . $sale2->invoice_no,
            ]);
        }
    }
}
