<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'categories' => Catalog::categories(),
            'products' => Catalog::products(),
            'machines' => Catalog::machines(),
            'finishes' => Catalog::finishes(),
            'faqs' => Catalog::faqs(),
            'testimonials' => Catalog::testimonials(),
            'reasons' => Catalog::reasons(),
        ]);
    }

    public function shop(Request $request)
    {
        $category = $request->query('category');
        $sort = $request->query('sort', 'popular');
        $items = Catalog::productsByCategory($category);

        if ($sort === 'price') {
            usort($items, fn ($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'new') {
            usort($items, fn ($a, $b) => ($b['is_new'] <=> $a['is_new']));
        }

        return view('pages.shop', [
            'categories' => Catalog::categories(),
            'products' => $items,
            'active' => $category,
            'sort' => $sort,
            'total' => count(Catalog::products()),
        ]);
    }

    public function product(string $slug)
    {
        $product = Catalog::product($slug);
        abort_unless($product, 404);

        return view('pages.product', [
            'product' => $product,
            'related' => array_values(array_filter(Catalog::products(), fn ($p) => $p['slug'] !== $slug)),
        ]);
    }

    public function cart()
    {
        return view('pages.cart', ['items' => $this->demoCart()]);
    }

    public function checkout()
    {
        return view('pages.checkout', [
            'items' => $this->demoCart(),
            'addresses' => $this->demoAddresses(),
        ]);
    }

    public function success()
    {
        return view('pages.success');
    }

    public function login()
    {
        return view('pages.auth-login');
    }

    public function register()
    {
        return view('pages.auth-register');
    }

    public function otp()
    {
        return view('pages.auth-otp');
    }

    public function welcomeProfile()
    {
        return view('pages.auth-welcome');
    }

    public function account()
    {
        return view('pages.account', [
            'tab' => 'profile',
            'addresses' => $this->demoAddresses(),
        ]);
    }

    public function orders()
    {
        return view('pages.orders', [
            'tab' => 'orders',
            'orders' => $this->demoOrders(),
        ]);
    }

    public function wishlist()
    {
        return view('pages.wishlist', [
            'tab' => 'wishlist',
            'items' => array_slice(Catalog::products(), 0, 4),
        ]);
    }

    public function password()
    {
        return view('pages.password', ['tab' => 'password']);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function privacy()
    {
        return view('pages.policy', [
            'crumb' => 'Privacy Policy',
            'title' => 'Privacy Policy',
            'updated' => 'October 2026',
            'body' => $this->privacyBody(),
        ]);
    }

    public function terms()
    {
        return view('pages.policy', [
            'crumb' => 'Terms & Conditions',
            'title' => 'Terms & Conditions',
            'updated' => 'October 2026',
            'body' => $this->termsBody(),
        ]);
    }

    public function refund()
    {
        return view('pages.policy', [
            'crumb' => 'Refund Policy',
            'title' => 'Refund Policy',
            'updated' => 'October 2026',
            'body' => $this->refundBody(),
        ]);
    }

    public function shipping()
    {
        return view('pages.policy', [
            'crumb' => 'Shipping & Delivery Policy',
            'title' => 'Shipping & Delivery Policy',
            'updated' => 'October 2026',
            'body' => $this->shippingBody(),
        ]);
    }

    public function returns()
    {
        return view('pages.policy', [
            'crumb' => 'Return Policy',
            'title' => 'Our Return Policy',
            'updated' => 'October 2026',
            'body' => $this->returnBody(),
        ]);
    }

    public function faq()
    {
        return view('pages.faq', ['faqs' => Catalog::faqs()]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function quote()
    {
        return view('pages.quote');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $products = Catalog::products();

        if ($q !== '') {
            $products = array_values(array_filter($products, function ($p) use ($q) {
                return str_contains(strtolower($p['name'].' '.$p['title'].' '.$p['category_label']), strtolower($q));
            }));
        }

        return view('pages.shop', [
            'categories' => Catalog::categories(),
            'products' => $products,
            'active' => null,
            'sort' => 'popular',
            'total' => count($products),
            'query' => $q,
        ]);
    }

    public function addToCart(Request $request, string $slug)
    {
        $product = Catalog::product($slug);
        abort_unless($product, 404);

        $cart = session('cart', $this->demoCart());
        $cart[] = [
            'slug' => $product['slug'],
            'name' => $product['name'],
            'image' => $product['image'],
            'meta' => '90 × 54 mm · 300 GSM · Glossy',
            'price' => $product['price'],
            'qty' => (int) $request->input('qty', 100),
            'count' => 1,
        ];
        session(['cart' => $cart]);

        return redirect()->route('cart');
    }

    public function placeOrder()
    {
        return redirect()->route('success');
    }

    public function subscribe(Request $request)
    {
        return back()->with('subscribed', true);
    }

    public function contactSend(Request $request)
    {
        return back()->with('sent', true);
    }

    private function demoCart(): array
    {
        $product = Catalog::product('premium-visiting-card');

        return [
            [
                'slug' => $product['slug'],
                'name' => 'Visiting Cards',
                'image' => $product['image'],
                'meta' => '90 × 54 mm · 300 GSM · Glossy',
                'price' => 2000,
                'qty' => 100,
                'count' => 1,
            ],
            [
                'slug' => $product['slug'],
                'name' => 'Visiting Cards',
                'image' => $product['image'],
                'meta' => '90 × 54 mm · 300 GSM · Glossy',
                'price' => 2000,
                'qty' => 100,
                'count' => 1,
            ],
            [
                'slug' => $product['slug'],
                'name' => 'Visiting Cards',
                'image' => $product['image'],
                'meta' => '90 × 54 mm · 300 GSM · Glossy',
                'price' => 2000,
                'qty' => 100,
                'count' => 1,
            ],
        ];
    }

    private function demoAddresses(): array
    {
        return [
            [
                'name' => 'Arun Kumar',
                'mobile' => '+91 9876543210',
                'address' => 'No. 14, 2nd Cross Street, T. Nagar, Chennai - 600017',
                'selected' => true,
            ],
            [
                'name' => 'Aishwarya Arun',
                'mobile' => '+91 9876543210',
                'address' => 'No. 14, 2nd Cross Street, T. Nagar, Chennai - 600017',
                'selected' => false,
            ],
        ];
    }

    private function demoOrders(): array
    {
        $base = [
            'id' => '987654',
            'name' => 'Visiting Cards',
            'meta' => '90 × 54 mm · 300 GSM · Glossy',
            'price' => 2000,
            'qty' => 500,
            'image' => 'images/products/visiting-cards.jpg',
        ];

        return [
            array_merge($base, ['status' => 'In Progress']),
            array_merge($base, ['status' => 'In Progress']),
            array_merge($base, ['status' => 'Completed']),
            array_merge($base, ['status' => 'Completed']),
            array_merge($base, ['status' => 'Completed']),
        ];
    }

    private function privacyBody(): array
    {
        return [
            ['h' => '1. Introduction', 'p' => 'Subam Printers & Subam Digital Press respects your privacy and is committed to handling your personal information responsibly when you use our website and printing services.'],
            ['h' => '2. Information We Collect', 'p' => 'We may collect name, email address and phone number; billing, shipping and GST details where applicable; account information, saved addresses and wishlist items; order history, uploaded artwork and product configuration; and technical data such as browser type and pages visited.'],
            ['h' => '3. How We Use Information', 'p' => 'Information is used to process orders, proofs and deliveries; issue invoices; provide account, wishlist and order-tracking features; respond to quotes and support requests; and improve the website experience.'],
            ['h' => '4. Sharing of Information', 'p' => 'We do not sell personal information. We may share data with payment gateways, logistics partners and service providers only as needed to fulfil an order, or when required by law.'],
            ['h' => '5. Artwork Files', 'p' => 'Uploaded artwork is used solely to produce your order. Files are retained as needed for reprints and quality checks, then handled according to our storage practices.'],
            ['h' => '6. Data Security', 'p' => 'We use reasonable technical and organisational measures to protect personal information. No method of transmission is completely secure, and you should keep account credentials confidential.'],
            ['h' => '7. Your Choices', 'p' => 'You may update profile details, saved addresses and password from your account. You may also contact us to request correction or deletion of personal data, subject to legal and order-record requirements.'],
            ['h' => '8. Contact', 'p' => 'For privacy questions, contact Subam Printers, Tiruvannamalai, Tamil Nadu, or email subamprinters@gmail.com.'],
        ];
    }

    private function termsBody(): array
    {
        return [
            ['h' => '1. Introduction', 'p' => 'These Terms & Conditions govern your use of the Subam Printers & Subam Digital Press website and its printing services. By accessing the website or placing an order, you agree to the applicable terms.'],
            ['h' => '2. Products & Customisation', 'p' => 'Products may offer different sizes, paper types, GSM options, printing methods and finishing choices. Available options depend on the selected product. Product images are provided for reference. Minor variations in colour, material appearance and finishing may occur due to print processes and paper stock.'],
            ['h' => '3. Artwork & Proofs', 'p' => 'You are responsible for the content and quality of uploaded artwork. We may provide a proof before printing. Production begins after approval or as otherwise agreed.'],
            ['h' => '4. Pricing & Payment', 'p' => 'Prices update based on configuration. Taxes, shipping and finishing may apply at checkout. Orders are confirmed after successful payment or approved quote.'],
            ['h' => '5. Production Times', 'p' => 'Lead times depend on product type, quantity and special finishes. Estimated dates are indicative and may change during peak periods.'],
            ['h' => '6. Intellectual Property', 'p' => 'You confirm you have rights to the artwork you upload. Subam Printers branding, site content and templates remain our property.'],
            ['h' => '7. Limitation of Liability', 'p' => 'Liability is limited to the value of the affected order, except where the law does not allow such limitation.'],
            ['h' => '8. Contact', 'p' => 'Questions about these terms can be sent to subamprinters@gmail.com.'],
        ];
    }

    private function refundBody(): array
    {
        return [
            ['h' => '1. Introduction', 'p' => 'Subam Printers & Subam Digital Press reviews refund requests based on the order status, payment status, product condition and reason for the request. Customised printing orders may have different refund eligibility from standard products.'],
            ['h' => '2. When a Refund May Be Considered', 'p' => 'A refund may be considered when an eligible order is cancelled before production begins; a payment is successfully collected but the order cannot be fulfilled; or the delivered product differs significantly from the approved specifications.'],
            ['h' => '3. When a Refund May Not Apply', 'p' => 'Refunds are generally not available once custom printing has started, if artwork was approved by the customer, or for change-of-mind after production.'],
            ['h' => '4. How to Request', 'p' => 'Contact us with your order number, reason and supporting photos where relevant. We will review and respond with the outcome.'],
            ['h' => '5. Processing', 'p' => 'Approved refunds are returned to the original payment method where possible. Timelines depend on the payment provider.'],
        ];
    }

    private function shippingBody(): array
    {
        return [
            ['h' => '1. Overview', 'p' => 'Subam Printers & Subam Digital Press aims to deliver completed printing orders to the shipping address provided by the customer. Delivery availability, charges and estimated timelines depend on the order and destination.'],
            ['h' => '2. Order Processing', 'p' => 'Processing time varies depending on product type and quantity, paper and material selection, and special finishing requirements.'],
            ['h' => '3. Dispatch', 'p' => 'Once production is complete, orders are packed and handed to the courier. Tracking details are shared in your account where available.'],
            ['h' => '4. Delivery', 'p' => 'Please ensure the delivery address and mobile number are correct. Additional attempts or address changes may affect charges and timelines.'],
            ['h' => '5. Inspection', 'p' => 'Please inspect the parcel on arrival and contact us promptly if the package is damaged.'],
        ];
    }

    private function returnBody(): array
    {
        return [
            ['h' => '1. Eligible Return Requests', 'p' => 'At Subam Printers & Subam Digital Press, we aim to deliver printed products that meet your approved specifications. Since printing products are often customised, returns are subject to the product condition and the reason for the return. You may contact us if the delivered product is damaged or differs significantly from the approved specifications.'],
            ['h' => '2. Non-returnable Items', 'p' => 'Custom-printed jobs produced to an approved proof are generally not returnable for change of mind, spelling in customer artwork, or colour variation within normal print tolerance.'],
            ['h' => '3. How to Raise a Request', 'p' => 'Share your order number, photos of the product and packaging, and a short description of the issue. Our team will advise on reprint, replacement or other resolution.'],
            ['h' => '4. Condition', 'p' => 'Returned goods, where accepted, should be unused and in original packing unless the issue is a print or damage defect.'],
        ];
    }
}
