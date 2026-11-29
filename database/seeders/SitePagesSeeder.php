<?php

namespace Database\Seeders;

use App\Models\SitePage;
use Illuminate\Database\Seeder;

class SitePagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug'    => 'privacy-policy',
                'title'   => 'Privacy Policy',
                'content' => '<h4>Information We Collect</h4>
<p>We collect personal information you provide when creating an account or placing an order: name, email address, phone number, and purchase history.</p>
<h4>How We Use Your Information</h4>
<ul>
  <li>Processing and fulfilling orders</li>
  <li>Communicating about your orders via WhatsApp</li>
  <li>Improving our services</li>
  <li>Sending promotional updates (with your consent)</li>
</ul>
<h4>Information Sharing</h4>
<p>We do not sell or share your personal information with third parties except as necessary to process your orders (e.g. delivery partners).</p>
<h4>Contact Us</h4>
<p>For privacy concerns: <strong>(+237) 678 50 95 20</strong> or <strong>info@blesmart.com</strong></p>',
            ],
            [
                'slug'    => 'terms-conditions',
                'title'   => 'Terms & Conditions',
                'content' => '<h4>Ordering &amp; Payment</h4>
<p>Orders are confirmed via WhatsApp. We accept mobile money (MTN, Orange) and cash on delivery.</p>
<h4>Delivery</h4>
<p>Free delivery within Bafoussam. Out-of-town delivery costs are communicated before order confirmation.</p>
<h4>Returns &amp; Exchanges</h4>
<p>Items may be returned within 10 days in original condition. Contact us via WhatsApp to initiate a return.</p>
<h4>Governing Law</h4>
<p>These terms are governed by the laws of Cameroon.</p>',
            ],
            [
                'slug'    => 'about-us',
                'title'   => 'About Us',
                'content' => '<p>Welcome to <strong>Blesmart</strong>, your premier online shopping destination in Bafoussam, Cameroon. We are passionate about bringing quality products and exceptional service to our community.</p>
<h4>Our Mission</h4>
<p>To provide a seamless online shopping experience with quality products at competitive prices while supporting local businesses and communities.</p>
<h4>Our Vision</h4>
<p>To become the leading e-commerce platform in the West Region of Cameroon, known for reliability, customer satisfaction, and community development.</p>
<h4>Contact Information</h4>
<ul>
  <li><strong>Address:</strong> Bafoussam, West Region, Cameroon</li>
  <li><strong>Phone:</strong> (+237) 678 50 95 20 / 650 15 41 83 / 683 70 41 82</li>
  <li><strong>Email:</strong> info@blesmart.com</li>
  <li><strong>Hours:</strong> Monday–Saturday: 8:00 AM – 8:00 PM</li>
</ul>',
            ],
            [
                'slug'    => 'delivery-info',
                'title'   => 'Delivery Information',
                'content' => '<h4>Local Delivery (Bafoussam)</h4>
<p>Your order is eligible for <strong>FREE Delivery</strong> in Bafoussam and surrounding areas.</p>
<ul>
  <li>Free delivery for all orders</li>
  <li>Same-day delivery for orders placed before 2 PM</li>
  <li>Next-day delivery for orders placed after 2 PM</li>
  <li>Delivery hours: 9:00 AM – 7:00 PM</li>
</ul>
<h4>Out-of-Town Delivery</h4>
<p>For deliveries outside Bafoussam, we partner with reliable third-party courier services. Customer pays shipping fees based on the courier\'s rates. Delivery takes 2–5 business days and a tracking number is provided.</p>',
            ],
        ];

        foreach ($pages as $data) {
            SitePage::firstOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
