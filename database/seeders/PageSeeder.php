<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'content' => '<h2>Welcome to AI ESPORTS MASTERCUP - Your Ultimate Esports Tournament Platform</h2>
                <p>At AI ESPORTS MASTERCUP, we are passionate about gaming and esports. Our mission is to provide the most comprehensive tournament management platform for gamers, teams, and organizers around the world.</p>
                
                <h3>Our Story</h3>
                <p>Founded in 2023 by a team of gaming enthusiasts and esports professionals, AI ESPORTS MASTERCUP was born out of the need for a better tournament management solution. We saw firsthand the challenges that tournament organizers face and decided to create a platform that would streamline the process and improve the experience for everyone involved.</p>
                
                <h3>Our Mission</h3>
                <p>We are dedicated to growing the esports ecosystem by providing accessible, reliable, and innovative tournament management tools. We believe that everyone should have the opportunity to compete, regardless of their experience level or location.</p>
                
                <h3>Our Team</h3>
                <p>Our diverse team brings together expertise from the gaming industry, technology, and business to create the best possible platform for our users. We are gamers too, and we use our own experience to guide our development decisions.</p>',
                'category' => 'main',
                'template' => 'default',
                'order' => 1,
                'parent_id' => null,
                'meta_title' => 'About Us - AI ESPORTS MASTERCUP Esports Tournament Platform',
                'meta_description' => 'Learn about AI ESPORTS MASTERCUP, the ultimate esports tournament platform for gamers, teams, and organizers. Discover our mission, story, and the team behind our innovative platform.',
                'meta_keywords' => 'esports, tournament platform, gaming, tournament management, online tournaments',
                'status' => 1,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>Privacy Policy</h2>
                <p>Last updated: January 1, 2024</p>
                
                <p>This Privacy Policy describes how AI ESPORTS MASTERCUP ("we," "us," or "our") collects, uses, and discloses your information when you use our platform.</p>
                
                <h3>Information We Collect</h3>
                <p>We collect information that you provide directly to us, such as when you create an account, participate in tournaments, or contact us for support. This may include your name, email address, username, password, and payment information.</p>
                
                <h3>How We Use Your Information</h3>
                <p>We use the information we collect to:</p>
                <ul>
                    <li>Provide, maintain, and improve our services</li>
                    <li>Process transactions and send related information</li>
                    <li>Send you technical notices, updates, security alerts, and support messages</li>
                    <li>Respond to your comments, questions, and customer service requests</li>
                    <li>Monitor and analyze trends, usage, and activities in connection with our services</li>
                </ul>
                
                <h3>Information Sharing</h3>
                <p>We may share your information with third-party vendors, service providers, and other partners who need access to such information to carry out work on our behalf.</p>',
                'category' => 'policy',
                'template' => 'default',
                'order' => 1,
                'parent_id' => null,
                'meta_title' => 'Privacy Policy - AI ESPORTS MASTERCUP',
                'meta_description' => 'Read our Privacy Policy to understand how AI ESPORTS MASTERCUP collects, uses, and protects your personal information when you use our esports tournament platform.',
                'meta_keywords' => 'privacy policy, data protection, user information, esports platform privacy',
                'status' => 1,
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'content' => '<h2>Terms and Conditions</h2>
                <p>Last updated: January 1, 2024</p>
                
                <h3>1. Acceptance of Terms</h3>
                <p>By accessing or using AI ESPORTS MASTERCUP, you agree to be bound by these Terms and Conditions. If you do not agree to all of these terms, you may not use our services.</p>
                
                <h3>2. Changes to Terms</h3>
                <p>We may revise these Terms at any time by updating this page. You are expected to check this page from time to time to take notice of any changes we made.</p>
                
                <h3>3. User Accounts</h3>
                <p>To use certain features of our platform, you may be required to create an account. You are responsible for maintaining the confidentiality of your account information and for all activities that occur under your account.</p>
                
                <h3>4. User Conduct</h3>
                <p>You agree not to:</p>
                <ul>
                    <li>Use our platform for any illegal purpose</li>
                    <li>Violate any regulations, rules, or laws</li>
                    <li>Infringe or violate the rights of others</li>
                    <li>Attempt to gain unauthorized access to any part of our platform</li>
                    <li>Interfere with the proper working of our platform</li>
                </ul>',
                'category' => 'policy',
                'template' => 'default',
                'order' => 2,
                'parent_id' => null,
                'meta_title' => 'Terms and Conditions - AI ESPORTS MASTERCUP',
                'meta_description' => 'Read the Terms and Conditions that govern your use of the AI ESPORTS MASTERCUP esports tournament platform. Understand your rights and responsibilities as a user.',
                'meta_keywords' => 'terms and conditions, user agreement, legal terms, platform rules',
                'status' => 1,
            ],
            [
                'title' => 'Data Deletion',
                'slug' => 'data-deletion',
                'content' => '<h2>Data Deletion Policy</h2>
                <p>Last updated: January 1, 2024</p>
                
                <h3>Your Rights to Data Deletion</h3>
                <p>At AI ESPORTS MASTERCUP, we respect your privacy and your rights to control your personal data. Under various privacy laws around the world, you have the right to request the deletion of your personal information from our systems.</p>
                
                <h3>How to Request Data Deletion</h3>
                <p>You can request the deletion of your data by:</p>
                <ol>
                    <li>Sending an email to vn@aiesportsmastercup.com with the subject "Data Deletion Request"</li>
                    <li>Submitting a request through our contact form with "Data Deletion" in the subject line</li>
                    <li>Accessing the "Delete My Account" option in your account settings</li>
                </ol>
                
                <h3>What Data Will Be Deleted</h3>
                <p>Upon receiving your request, we will delete all personal information associated with your account, including:</p>
                <ul>
                    <li>Profile information (name, email, phone number)</li>
                    <li>Tournament participation history</li>
                    <li>Payment information</li>
                    <li>Communication history</li>
                </ul>
                
                <h3>Data Retention for Legal Purposes</h3>
                <p>We may retain certain information for legal or regulatory purposes even after you request deletion. This information will be kept only as long as necessary to fulfill these requirements.</p>',
                'category' => 'policy',
                'template' => 'default',
                'order' => 3,
                'parent_id' => null,
                'meta_title' => 'Data Deletion Policy - AI ESPORTS MASTERCUP',
                'meta_description' => 'Learn about your data deletion rights on the AI ESPORTS MASTERCUP platform. Find out how to request deletion of your personal information and what data will be removed.',
                'meta_keywords' => 'data deletion, privacy rights, personal information removal, GDPR compliance',
                'status' => 1,
            ],
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'content' => '<h2>Frequently Asked Questions</h2>
                <p>Find answers to the most common questions about using AI ESPORTS MASTERCUP.</p>
                
                <h3>General Questions</h3>
                
                <h4>What is AI ESPORTS MASTERCUP?</h4>
                <p>AI ESPORTS MASTERCUP is an advanced esports tournament platform that enables gamers, teams, and organizations to create, manage, and participate in online gaming tournaments across multiple games and formats.</p>
                
                <h4>Is AI ESPORTS MASTERCUP free to use?</h4>
                <p>AI ESPORTS MASTERCUP offers both free and premium features. You can join and participate in many tournaments for free, while tournament organizers may choose to use our premium features for enhanced tournament management.</p>
                
                <h3>Tournament Participation</h3>
                
                <h4>How do I join a tournament?</h4>
                <p>To join a tournament, simply browse available tournaments on our platform, select one that interests you, and click the "Join Tournament" button. Follow the registration instructions provided by the tournament organizer.</p>
                
                <h4>What happens if I can\'t make it to my scheduled match?</h4>
                <p>If you cannot participate in a scheduled match, please contact the tournament organizer as soon as possible. Each tournament may have different rules regarding forfeits and rescheduling.</p>',
                'category' => 'help',
                'template' => 'sidebar',
                'order' => 1,
                'parent_id' => null,
                'meta_title' => 'Frequently Asked Questions - AI ESPORTS MASTERCUP',
                'meta_description' => 'Find answers to common questions about tournament participation, account management, and more on the AI ESPORTS MASTERCUP esports platform.',
                'meta_keywords' => 'FAQ, help, support, tournament questions, account help, esports FAQ',
                'status' => 1,
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'content' => '<h2>Get in Touch</h2>
                <p>We\'d love to hear from you! Whether you have a question about our platform, need technical support, or want to explore partnership opportunities, our team is here to help.</p>
                
                <h3>Contact Information</h3>
                <p><strong>Email:</strong> vn@aiesportsmastercup.com</p>
                <p><strong>Support Hours:</strong> Monday-Friday, 9 AM - 6 PM EST</p>
                
                <h3>Send Us a Message</h3>
                <p>Fill out the form below and we\'ll get back to you as soon as possible.</p>
                
                <form id="contact-form" class="mt-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>',
                'category' => 'main',
                'template' => 'full-width',
                'order' => 2,
                'parent_id' => null,
                'meta_title' => 'Contact Us - AI ESPORTS MASTERCUP',
                'meta_description' => 'Contact the AI ESPORTS MASTERCUP team for support, feedback, or partnership inquiries. We\'re here to help with all your esports tournament platform needs.',
                'meta_keywords' => 'contact, support, help, feedback, partnership, esports platform',
                'status' => 1,
            ],
        ];

        foreach ($pages as $page) {
            Page::create($page);
        }
    }
}
