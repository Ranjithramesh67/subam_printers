<?php

namespace App\Support;

class Catalog
{
    public static function categories(): array
    {
        return [
            ['slug' => 'visiting-cards', 'name' => 'Visiting Card', 'shop' => 'Visiting Cards', 'image' => 'images/categories/visiting-card.jpg'],
            ['slug' => 'brochures', 'name' => 'Brochures', 'shop' => 'Brochures', 'image' => 'images/categories/brochures.jpg'],
            ['slug' => 'notices', 'name' => 'Notice', 'shop' => 'Notices', 'image' => 'images/categories/notice.jpg'],
            ['slug' => 'invitations', 'name' => 'Invitations', 'image' => 'images/categories/invitations.jpg'],
            ['slug' => 'packaging-boxes', 'name' => 'Packaging & Boxes', 'image' => 'images/categories/packaging.jpg'],
            ['slug' => 'stickers-labels', 'name' => 'Stickers & Labels', 'image' => 'images/categories/stickers.jpg'],
            ['slug' => 'calendars-diaries', 'name' => 'Calendars & Diaries', 'image' => 'images/categories/calendars.jpg'],
            ['slug' => 'posters', 'name' => 'Posters', 'image' => 'images/categories/posters.jpg'],
            ['slug' => 'dangler', 'name' => 'Dangler', 'image' => 'images/categories/dangler.jpg'],
            ['slug' => 'die-cut-invitation', 'name' => 'Die Cut Invitation', 'image' => 'images/categories/die-cut.jpg'],
            ['slug' => 'envelope', 'name' => 'Envelope', 'image' => 'images/categories/envelope.jpg'],
            ['slug' => 'book-works', 'name' => 'Book Works', 'image' => 'images/categories/book-works.jpg'],
        ];
    }

    public static function products(): array
    {
        $spec = [
            'type' => 'Visiting Cards',
            'size' => '92 × 52 mm',
            'paper' => 'Art Board, Art Paper, Synthetic',
            'gsm' => '300 GSM, 350 GSM',
            'printing' => 'Single Side / Double Side',
            'lamination' => 'Matte / Gloss / Velvet / 3D',
            'finishes' => 'Trip off UV, Gold Foil, Silver Foil, Copper Foil, Embossed UV',
            'design' => 'Upload Your Design / Print Customise',
            'formats' => 'PDF, AI, PNG, JPG',
            'spec_doc' => 'Downloadable PDF',
        ];

        $details = 'Make a lasting first impression with professionally printed visiting cards from Subam Printers. Designed for business professionals, entrepreneurs and organisations, our visiting cards help present your contact details and brand identity in a clear, professional way. Choose from available paper materials, GSM options, single-side or double-side printing, and finishing options to suit your requirements. You can upload your own artwork or use the available design customisation options to prepare your card for printing.';

        return [
            [
                'slug' => 'premium-visiting-card',
                'name' => 'Visiting Cards',
                'title' => 'Premium Visiting Card',
                'category' => 'visiting-cards',
                'category_label' => 'Business Card',
                'tag' => 'Business Printing',
                'options' => 'Size · GSM · Lamination',
                'price' => 2000,
                'piece' => 2,
                'image' => 'images/products/visiting-cards.jpg',
                'gallery' => [
                    'images/products/visiting-cards.jpg',
                    'images/products/visiting-cards-2.jpg',
                    'images/products/visiting-shop.jpg',
                ],
                'badge' => 'Bestseller',
                'is_new' => false,
                'excerpt' => 'Present your business with professionally printed visiting cards. Choose the available paper, size & finishing options to create cards that reflect your brand.',
                'details' => $details,
                'spec' => array_merge($spec, ['type' => 'Visiting Cards', 'size' => '92 × 52 mm']),
            ],
            [
                'slug' => 'foil-invitation-card',
                'name' => 'Foil Invitation Card',
                'title' => 'Foil Invitation Card',
                'category' => 'invitations',
                'category_label' => 'Invitations',
                'tag' => 'Invitations',
                'options' => 'Size · GSM · Foil option',
                'price' => 2000,
                'piece' => 8,
                'image' => 'images/products/foil-invitation.jpg',
                'gallery' => [
                    'images/products/foil-invitation.jpg',
                    'images/products/foil-invitation-2.jpg',
                    'images/products/invitation-shop.jpg',
                ],
                'badge' => 'New arrivals',
                'is_new' => true,
                'excerpt' => 'Premium foil invitation cards with elegant metallic finishes for weddings, events and celebrations.',
                'details' => 'Create a memorable first impression with foil invitation cards from Subam Printers. Choose paper, GSM, foil colour and finishing to match your event theme.',
                'spec' => array_merge($spec, ['type' => 'Invitation Cards', 'size' => '148 × 210 mm']),
            ],
            [
                'slug' => 'printed-packaging',
                'name' => 'Printed Packaging',
                'title' => 'Printed Packaging',
                'category' => 'packaging-boxes',
                'category_label' => 'Packaging',
                'tag' => 'Packaging',
                'options' => 'Size · GSM · Foil option',
                'price' => 2000,
                'piece' => 12,
                'image' => 'images/products/printed-packaging.jpg',
                'gallery' => [
                    'images/products/printed-packaging.jpg',
                    'images/categories/packaging.jpg',
                ],
                'badge' => 'Bestseller',
                'is_new' => false,
                'excerpt' => 'Custom printed boxes, sleeves and labels that present your brand with premium finishing.',
                'details' => 'From rigid boxes to product sleeves, Subam Printers produces packaging that protects the product and presents the brand. Configure size, board, print and finish online.',
                'spec' => array_merge($spec, ['type' => 'Packaging', 'size' => 'Custom']),
            ],
            [
                'slug' => 'corporate-brochures',
                'name' => 'Brochures',
                'title' => 'Corporate Brochures',
                'category' => 'brochures',
                'category_label' => 'Brochures',
                'tag' => 'Marketing',
                'options' => 'Size · GSM · Lamination',
                'price' => 2000,
                'piece' => 6,
                'image' => 'images/categories/brochures.jpg',
                'gallery' => ['images/categories/brochures.jpg'],
                'badge' => 'Bestseller',
                'is_new' => false,
                'excerpt' => 'Bi-fold and tri-fold brochures printed with sharp colour and premium paper.',
                'details' => 'Share your company story with professionally printed brochures. Choose fold type, paper and finishing for sales kits, events and leave-behinds.',
                'spec' => array_merge($spec, ['type' => 'Brochures', 'size' => 'A4 folded']),
            ],
            [
                'slug' => 'office-notices',
                'name' => 'Notices',
                'title' => 'Office Notices',
                'category' => 'notices',
                'category_label' => 'Notice',
                'tag' => 'Stationery',
                'options' => 'Size · GSM · Lamination',
                'price' => 1500,
                'piece' => 3,
                'image' => 'images/categories/notice.jpg',
                'gallery' => ['images/categories/notice.jpg'],
                'badge' => null,
                'is_new' => false,
                'excerpt' => 'Clear, professional notices and flyers for offices, campuses and events.',
                'details' => 'Print notices in the size and paper you need, with optional lamination for durability.',
                'spec' => array_merge($spec, ['type' => 'Notices', 'size' => 'A4 / A5']),
            ],
            [
                'slug' => 'product-danglers',
                'name' => 'Dangler',
                'title' => 'Product Danglers',
                'category' => 'dangler',
                'category_label' => 'Dangler',
                'tag' => 'Retail',
                'options' => 'Size · GSM · Die cut',
                'price' => 1800,
                'piece' => 4,
                'image' => 'images/categories/dangler.jpg',
                'gallery' => ['images/categories/dangler.jpg'],
                'badge' => 'New arrivals',
                'is_new' => true,
                'excerpt' => 'Shaped danglers for retail display with clean die-cut edges.',
                'details' => 'Hang your offer or brand in-store with custom danglers, die-cut to shape and finished for durability.',
                'spec' => array_merge($spec, ['type' => 'Dangler', 'size' => 'Custom die-cut']),
            ],
            [
                'slug' => 'stickers-labels',
                'name' => 'Stickers & Labels',
                'title' => 'Stickers & Labels',
                'category' => 'stickers-labels',
                'category_label' => 'Stickers',
                'tag' => 'Packaging',
                'options' => 'Size · Material · Finish',
                'price' => 1200,
                'piece' => 1,
                'image' => 'images/categories/stickers.jpg',
                'gallery' => ['images/categories/stickers.jpg'],
                'badge' => null,
                'is_new' => false,
                'excerpt' => 'Roll labels and sheet stickers for products, packaging and branding.',
                'details' => 'Choose vinyl, paper or transparent stock with matte, gloss or waterproof finishes.',
                'spec' => array_merge($spec, ['type' => 'Stickers & Labels', 'size' => 'Custom']),
            ],
            [
                'slug' => 'calendars-diaries',
                'name' => 'Calendars & Diaries',
                'title' => 'Calendars & Diaries',
                'category' => 'calendars-diaries',
                'category_label' => 'Calendars',
                'tag' => 'Corporate',
                'options' => 'Size · GSM · Binding',
                'price' => 2500,
                'piece' => 45,
                'image' => 'images/categories/calendars.jpg',
                'gallery' => ['images/categories/calendars.jpg'],
                'badge' => 'New arrivals',
                'is_new' => true,
                'excerpt' => 'Table calendars, wall calendars and branded diaries for the year ahead.',
                'details' => 'Plan corporate gifting with custom calendars and diaries, printed and bound in-house.',
                'spec' => array_merge($spec, ['type' => 'Calendars & Diaries', 'size' => 'A5 / A4']),
            ],
            [
                'slug' => 'posters',
                'name' => 'Posters',
                'title' => 'Posters',
                'category' => 'posters',
                'category_label' => 'Posters',
                'tag' => 'Marketing',
                'options' => 'Size · GSM · Lamination',
                'price' => 900,
                'piece' => 15,
                'image' => 'images/categories/posters.jpg',
                'gallery' => ['images/categories/posters.jpg'],
                'badge' => null,
                'is_new' => false,
                'excerpt' => 'Large format posters with vibrant colour for indoor and outdoor use.',
                'details' => 'From A3 campaigns to large display posters, printed with consistent colour and optional lamination.',
                'spec' => array_merge($spec, ['type' => 'Posters', 'size' => 'A3 / A2 / A1']),
            ],
            [
                'slug' => 'die-cut-invitation',
                'name' => 'Die Cut Invitation',
                'title' => 'Die Cut Invitation',
                'category' => 'die-cut-invitation',
                'category_label' => 'Invitations',
                'tag' => 'Invitations',
                'options' => 'Size · GSM · Die cut',
                'price' => 2800,
                'piece' => 18,
                'image' => 'images/categories/die-cut.jpg',
                'gallery' => ['images/categories/die-cut.jpg'],
                'badge' => 'Bestseller',
                'is_new' => false,
                'excerpt' => 'Shaped invitation cards with precise die-cutting and foil options.',
                'details' => 'Stand out with custom-shaped invitations, cut on our JWI die-cutting line and finished with foil or UV.',
                'spec' => array_merge($spec, ['type' => 'Die Cut Invitation', 'size' => 'Custom']),
            ],
            [
                'slug' => 'envelopes',
                'name' => 'Envelope',
                'title' => 'Printed Envelopes',
                'category' => 'envelope',
                'category_label' => 'Envelope',
                'tag' => 'Stationery',
                'options' => 'Size · GSM · Print',
                'price' => 1100,
                'piece' => 2,
                'image' => 'images/categories/envelope.jpg',
                'gallery' => ['images/categories/envelope.jpg'],
                'badge' => null,
                'is_new' => false,
                'excerpt' => 'Branded envelopes to complete your stationery set.',
                'details' => 'Match envelopes to visiting cards and letterheads with consistent colour and paper.',
                'spec' => array_merge($spec, ['type' => 'Envelope', 'size' => 'DL / A4']),
            ],
            [
                'slug' => 'book-works',
                'name' => 'Book Works',
                'title' => 'Book Works',
                'category' => 'book-works',
                'category_label' => 'Book Works',
                'tag' => 'Publishing',
                'options' => 'Size · GSM · Binding',
                'price' => 4500,
                'piece' => 85,
                'image' => 'images/categories/book-works.jpg',
                'gallery' => ['images/categories/book-works.jpg'],
                'badge' => 'New arrivals',
                'is_new' => true,
                'excerpt' => 'Perfect-bound books, catalogues and publications printed in-house.',
                'details' => 'From short-run catalogues to bound books, we handle print, lamination and perfect binding under one roof.',
                'spec' => array_merge($spec, ['type' => 'Book Works', 'size' => 'A5 / A4']),
            ],
        ];
    }

    public static function product(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function productsByCategory(?string $slug): array
    {
        if (! $slug) {
            return self::products();
        }

        return array_values(array_filter(self::products(), fn ($p) => $p['category'] === $slug));
    }

    public static function machines(): array
    {
        return [
            ['tag' => 'Printing Machinery', 'name' => 'KOMORI Printing Press', 'text' => 'Advanced printing technology for vibrant colours and sharp details.', 'image' => 'images/machines/komori.jpg'],
            ['tag' => 'Printing Machinery', 'name' => 'HEIDELBERG Speedmaster', 'text' => 'Precision offset printing for premium quality and consistent results.', 'image' => 'images/machines/heidelberg.jpg'],
            ['tag' => 'Digital Printing', 'name' => 'Konica Minolta 12000', 'text' => 'Digital printing solutions for exceptional quality & colour accuracy.', 'image' => 'images/machines/konica.jpg'],
            ['tag' => 'Foil & UV Finishing', 'name' => 'Drip off UV Machine', 'text' => 'Premium UV finishing for enhanced appearance and durability.', 'image' => 'images/machines/uv.jpg'],
            ['tag' => 'Die Cutting', 'name' => 'JWI Die Cutting', 'text' => 'Precise die-cutting solutions for clean edges and professional finishing.', 'image' => 'images/machines/diecut.jpg'],
            ['tag' => 'Binding & Finishing', 'name' => 'Perfect Binding Machine', 'text' => 'Professional binding for durable books and elegant printed publications.', 'image' => 'images/machines/binding.jpg'],
            ['tag' => 'Plate Making', 'name' => 'CTP Machine', 'text' => 'Direct plate-making technology for accurate and consistent printing.', 'image' => 'images/machines/ctp.jpg'],
            ['tag' => 'Foil Finishing', 'name' => 'Gold Foil Thermal Lamination', 'text' => 'Premium metallic foil effects for elegant and attractive printed materials.', 'image' => 'images/machines/foil.jpg'],
            ['tag' => 'Die Punching', 'name' => 'Auto Die Punch', 'text' => 'Accurate punching for professional product finishing.', 'image' => 'images/machines/punch.jpg'],
            ['tag' => 'Thermal Finishing', 'name' => 'Thermal Lamination Machine', 'text' => 'Smooth lamination for enhanced print protection.', 'image' => 'images/machines/laminator.jpg'],
            ['tag' => 'Digital Embellishing', 'name' => 'MGI AccurioShine 3600', 'text' => 'Premium digital effects for attractive print enhancement.', 'image' => 'images/machines/mgi.jpg'],
            ['tag' => 'Die-Cutting', 'name' => 'Die Punch', 'text' => 'Accurate punching for professional product finishing.', 'image' => 'images/machines/die-punch.jpg'],
        ];
    }

    public static function finishes(): array
    {
        return [
            ['name' => 'Matte lamination', 'image' => 'images/finishes/matte.jpg'],
            ['name' => 'Gloss lamination', 'image' => 'images/finishes/gloss.jpg'],
            ['name' => 'Spot UV', 'image' => 'images/finishes/spot-uv.jpg'],
            ['name' => 'Gold foiling', 'image' => 'images/finishes/gold-foil.jpg'],
            ['name' => '3D Finishing', 'image' => 'images/finishes/emboss.jpg'],
            ['name' => 'Embossed UV', 'image' => 'images/finishes/emboss-uv.jpg'],
            ['name' => 'Glitter lamination', 'image' => 'images/finishes/glitter.jpg'],
        ];
    }

    public static function faqs(): array
    {
        return [
            'General Questions' => [
                ['q' => 'What printing services do you offer?', 'a' => 'We offer visiting cards, invitations, brochures, packaging, stickers, calendars, posters, danglers, envelopes, book works and custom print jobs with in-house finishing.'],
                ['q' => 'Do you accept custom printing orders?', 'a' => 'Yes. You can customise available products based on your preferred size, paper, GSM, quantity and finishing options.'],
                ['q' => 'How can I contact Subam Printers?', 'a' => 'Call or WhatsApp +91 98765 43210, email subamprinters@gmail.com, or use the contact form. We are based in Tiruvannamalai, Tamil Nadu.'],
            ],
            'Products & Customization' => [
                ['q' => 'What product categories are available?', 'a' => 'Visiting cards, brochures, notices, invitations, packaging & boxes, stickers & labels, calendars & diaries, posters, danglers, die-cut invitations, envelopes and book works.'],
                ['q' => 'Can I choose the paper type and GSM?', 'a' => 'Yes. Each product lists available paper, GSM, print sides and finishing. The price updates as you configure the job.'],
            ],
            'Design & File Upload' => [
                ['q' => 'Can I upload my own design?', 'a' => 'Yes. Upload PDF, AI, PNG or JPG artwork on the product page. We proof the file before printing begins.'],
                ['q' => 'Do you provide design assistance?', 'a' => 'You can download our templates, design with AI, or use Canva, ChatGPT or Gemini and upload the working file.'],
            ],
        ];
    }

    public static function testimonials(): array
    {
        $quote = 'Finding the right printing options for our requirements is easier when product specifications and finishing choices are clearly presented.';

        return [
            ['name' => 'Vijay Kumar', 'city' => 'Chennai', 'quote' => $quote],
            ['name' => 'Monish Kumar', 'city' => 'Chennai', 'quote' => $quote],
            ['name' => 'Akshay Kumar', 'city' => 'Chennai', 'quote' => $quote],
        ];
    }

    public static function reasons(): array
    {
        return [
            ['title' => 'Configure exactly what you need', 'text' => 'Every option is selectable online, with the price updating as you choose.', 'icon' => 'images/features/configure.png'],
            ['title' => 'Proof before print', 'text' => 'Approve your design, ask for corrections and re-upload before printing begins.', 'icon' => 'images/features/proof.png'],
            ['title' => 'GST invoices', 'text' => 'Download your invoice from your account for every order.', 'icon' => 'images/features/gst.png'],
            ['title' => 'Track every stage', 'text' => 'See production, dispatch and delivery status in one place.', 'icon' => 'images/features/track.png'],
            ['title' => 'Built for business orders', 'text' => 'Request bulk quotes and repeat earlier orders in a few clicks.', 'icon' => 'images/features/business.png'],
            ['title' => 'Secure online payment', 'text' => 'Pay through trusted payment gateways at checkout.', 'icon' => 'images/features/secure.png'],
        ];
    }

    public static function formatInr(int|float $amount): string
    {
        return '₹ '.number_format($amount);
    }
}
