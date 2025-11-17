<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Main;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\About;
use App\Models\Team;
use App\Models\Contact;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main portfolio information
        Main::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Welcome to My Creative Portfolio',
                'sub_title' => 'I am a Full-Stack Web Developer & UI/UX Designer',
                'bc_img' => 'assets/img/hero-bg.jpg',
                'resume' => 'pdf/resume.pdf'
            ]
        );

        // Create services
        $services = [
            [
                'icon' => 'fas fa-code',
                'title' => 'Web Development',
                'description' => 'Creating responsive, modern websites using the latest technologies including Laravel, React, Vue.js, and Node.js. I build scalable applications that perform beautifully across all devices.'
            ],
            [
                'icon' => 'fas fa-mobile-alt',
                'title' => 'Mobile Apps',
                'description' => 'Developing cross-platform mobile applications using React Native and Flutter. From concept to deployment, I create engaging mobile experiences that users love.'
            ],
            [
                'icon' => 'fas fa-palette',
                'title' => 'UI/UX Design',
                'description' => 'Designing intuitive and beautiful user interfaces that provide exceptional user experiences. I focus on user-centered design principles and modern design trends.'
            ],
            [
                'icon' => 'fas fa-shopping-cart',
                'title' => 'E-Commerce',
                'description' => 'Building robust e-commerce solutions with secure payment processing, inventory management, and customer relationship management systems.'
            ],
            [
                'icon' => 'fas fa-search',
                'title' => 'SEO Optimization',
                'description' => 'Optimizing websites for search engines to improve visibility and rankings. I implement technical SEO, content optimization, and performance enhancements.'
            ],
            [
                'icon' => 'fas fa-cloud',
                'title' => 'Cloud Solutions',
                'description' => 'Deploying and managing applications on cloud platforms like AWS, Google Cloud, and Azure. I ensure scalability, security, and optimal performance.'
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create portfolio projects
        $portfolios = [
            [
                'title' => 'E-Commerce Platform',
                'sub_title' => 'Full-Stack Web Application',
                'description' => 'A comprehensive e-commerce platform built with Laravel and Vue.js. Features include user authentication, product management, shopping cart, payment processing, and admin dashboard. The platform handles thousands of products and supports multiple payment gateways.',
                'client' => 'TechStart Inc.',
                'category' => 'Web Development',
                'big_image' => 'assets/img/portfolio/1.jpg',
                'small_image' => 'assets/img/portfolio/1.jpg'
            ],
            [
                'title' => 'Mobile Banking App',
                'sub_title' => 'React Native Application',
                'description' => 'A secure mobile banking application built with React Native. Features include account management, fund transfers, bill payments, transaction history, and biometric authentication. The app follows strict security protocols and banking regulations.',
                'client' => 'FinanceCorp',
                'category' => 'Mobile Development',
                'big_image' => 'assets/img/portfolio/2.jpg',
                'small_image' => 'assets/img/portfolio/2.jpg'
            ],
            [
                'title' => 'Restaurant Management System',
                'sub_title' => 'Laravel Web Application',
                'description' => 'A complete restaurant management system with table reservations, menu management, order tracking, inventory control, and staff management. The system includes a customer-facing website and an admin panel for restaurant operations.',
                'client' => 'Gourmet Bistro',
                'category' => 'Web Development',
                'big_image' => 'assets/img/portfolio/3.jpg',
                'small_image' => 'assets/img/portfolio/3.jpg'
            ],
            [
                'title' => 'Learning Management System',
                'sub_title' => 'Educational Platform',
                'description' => 'An online learning platform built with Laravel and Vue.js. Features include course creation, video streaming, quizzes, assignments, progress tracking, and certificate generation. The platform supports thousands of students and instructors.',
                'client' => 'EduTech Solutions',
                'category' => 'Web Development',
                'big_image' => 'assets/img/portfolio/4.jpg',
                'small_image' => 'assets/img/portfolio/4.jpg'
            ],
            [
                'title' => 'Healthcare Management System',
                'sub_title' => 'Medical Records Platform',
                'description' => 'A comprehensive healthcare management system for hospitals and clinics. Features include patient records, appointment scheduling, medical history, prescription management, and reporting. The system is HIPAA compliant and secure.',
                'client' => 'MediCare Hospital',
                'category' => 'Web Development',
                'big_image' => 'assets/img/portfolio/5.jpg',
                'small_image' => 'assets/img/portfolio/5.jpg'
            ],
            [
                'title' => 'Real Estate Portal',
                'sub_title' => 'Property Management Platform',
                'description' => 'A modern real estate portal with property listings, advanced search filters, virtual tours, mortgage calculators, and agent management. The platform includes a mobile app for property agents and buyers.',
                'client' => 'PropertyMax Realty',
                'category' => 'Web Development',
                'big_image' => 'assets/img/portfolio/6.jpg',
                'small_image' => 'assets/img/portfolio/6.jpg'
            ]
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }

        // Create about sections
        $abouts = [
            [
                'title' => 'About My Journey',
                'sub_title' => 'Passionate Developer & Designer',
                'description' => 'I am a passionate full-stack developer with over 5 years of experience in creating digital solutions that make a difference. My journey began with a curiosity about how websites work, and it has evolved into a career dedicated to building innovative applications that solve real-world problems. I specialize in modern web technologies and have a keen eye for design, ensuring that every project I work on is both functional and beautiful.',
                'image' => 'assets/img/about/1.jpg'
            ],
            [
                'title' => 'My Skills & Expertise',
                'sub_title' => 'Technical Proficiency',
                'description' => 'I have extensive experience with a wide range of technologies including PHP (Laravel), JavaScript (React, Vue.js, Node.js), Python (Django, Flask), and mobile development with React Native and Flutter. I am also proficient in database design, API development, cloud deployment, and DevOps practices. My design skills include UI/UX design, graphic design, and user research.',
                'image' => 'assets/img/about/2.jpg'
            ],
            [
                'title' => 'My Approach',
                'sub_title' => 'Client-Focused Development',
                'description' => 'I believe in understanding the client\'s vision and translating it into a digital reality. My approach is collaborative, transparent, and results-driven. I focus on creating scalable, maintainable, and user-friendly applications that exceed expectations. Every project is an opportunity to learn and grow, and I bring that enthusiasm to every client engagement.',
                'image' => 'assets/img/about/3.jpg'
            ]
        ];

        foreach ($abouts as $about) {
            About::create($about);
        }

        // Create team members
        $teams = [
            [
                'title' => 'John Smith',
                'sub_title' => 'Lead Developer',
                'image' => 'assets/img/team/1.jpg',
                'twitter' => 'https://twitter.com/johnsmith',
                'facebook' => 'https://facebook.com/johnsmith',
                'linkedin' => 'https://linkedin.com/in/johnsmith'
            ],
            [
                'title' => 'Sarah Johnson',
                'sub_title' => 'UI/UX Designer',
                'image' => 'assets/img/team/2.jpg',
                'twitter' => 'https://twitter.com/sarahjohnson',
                'facebook' => 'https://facebook.com/sarahjohnson',
                'linkedin' => 'https://linkedin.com/in/sarahjohnson'
            ],
            [
                'title' => 'Mike Chen',
                'sub_title' => 'Backend Developer',
                'image' => 'assets/img/team/3.jpg',
                'twitter' => 'https://twitter.com/mikechen',
                'facebook' => 'https://facebook.com/mikechen',
                'linkedin' => 'https://linkedin.com/in/mikechen'
            ],
            [
                'title' => 'Emily Davis',
                'sub_title' => 'Frontend Developer',
                'image' => 'assets/img/team/4.jpg',
                'twitter' => 'https://twitter.com/emilydavis',
                'facebook' => 'https://facebook.com/emilydavis',
                'linkedin' => 'https://linkedin.com/in/emilydavis'
            ]
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }

        // Create sample contact messages
        $contacts = [
            [
                'name' => 'Alice Brown',
                'email' => 'alice.brown@email.com',
                'phone' => '+1 (555) 123-4567',
                'message' => 'I am interested in developing a custom e-commerce platform for my business. Could we schedule a consultation to discuss the requirements and timeline?'
            ],
            [
                'name' => 'Robert Wilson',
                'email' => 'robert.wilson@company.com',
                'phone' => '+1 (555) 987-6543',
                'message' => 'We need a mobile application for our restaurant chain. The app should include online ordering, table reservations, and loyalty program features.'
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@startup.io',
                'phone' => '+1 (555) 456-7890',
                'message' => 'I am looking for a developer to help with our startup\'s web application. We need someone with experience in Laravel and Vue.js.'
            ],
            [
                'name' => 'David Miller',
                'email' => 'david.miller@techcorp.com',
                'phone' => '+1 (555) 321-0987',
                'message' => 'We need a complete redesign of our company website. The new site should be modern, responsive, and optimized for SEO.'
            ],
            [
                'name' => 'Jennifer Taylor',
                'email' => 'jennifer.taylor@agency.com',
                'phone' => '+1 (555) 654-3210',
                'message' => 'Our agency is looking for a freelance developer to work on various client projects. Are you available for contract work?'
            ]
        ];

        foreach ($contacts as $contact) {
            Contact::firstOrCreate(
                ['email' => $contact['email']],
                $contact
            );
        }

        $this->command->info('Portfolio data seeded successfully!');
        $this->command->info('Created: 1 main record, 6 services, 6 portfolios, 3 about sections, 4 team members, 5 contact messages');
    }
}
