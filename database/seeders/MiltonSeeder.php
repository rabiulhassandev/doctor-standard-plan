<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Chamber;
use App\Models\Credential;
use App\Models\DoctorProfile;
use App\Models\HomeSlide;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MiltonSeeder extends Seeder
{
    private const string NAME = 'Dr. Istaque Ahmed Milton';

    private const string PORTRAIT = 'media/dr-milton.webp';

    private const string SLIDE = 'media/dr-milton-home-banner.webp';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function (): void {
            $profile = DoctorProfile::query()->find(1);
            if ($profile && $profile->text('name', 'en') !== self::NAME) {
                return;
            }

            $profile = DoctorProfile::query()->firstOrCreate(['id' => 1], [
                'name' => ['en' => self::NAME, 'bn' => 'ডা. ইশতিয়াক আহমেদ মিল্টন'],
                'designation' => [
                    'en' => 'Consultant and Coordinator, Pain Medicine, Square Hospitals Ltd.',
                    'bn' => 'কনসালট্যান্ট ও কো-অর্ডিনেটর, পেইন মেডিসিন, স্কয়ার হসপিটালস লিমিটেড',
                ],
                'specialty' => ['en' => 'Pain Medicine and Anesthesiology', 'bn' => 'ব্যথা চিকিৎসা ও অ্যানেস্থেসিওলজি'],
                'qualifications' => [
                    'en' => "MBBS, FCPS, DA, ESRA-EDPM\nEuropean Diploma in Pain Medicine (EDPM – ESRA)\nGlobal Pain Fellowship, Minnesota, USA\nDaradia Pain Fellowship, India",
                    'bn' => "এমবিবিএস, ডিএ, এফসিপিএস, এফআইপিএম\nইউরোপিয়ান ডিপ্লোমা ইন পেইন মেডিসিন (EDPM – ESRA)\nগ্লোবাল পেইন ফেলোশিপ, মিনেসোটা, যুক্তরাষ্ট্র\nদরদিয়া পেইন ফেলোশিপ, ভারত",
                ],
                'introduction' => [
                    'en' => 'Consultations for acute and chronic pain, with a focus on understanding the cause and improving day-to-day function.',
                    'bn' => 'তীব্র ও দীর্ঘমেয়াদি ব্যথার কারণ বুঝতে এবং দৈনন্দিন চলাফেরা ও কাজের সক্ষমতা উন্নত করতে পরামর্শ দেন।',
                ],
                'biography' => [
                    'en' => 'Dr. Milton practices pain medicine at Square Hospitals in Dhaka. He completed his MBBS at Community Based Medical College, Bangladesh, and holds an FCPS in Anesthesiology, a Diploma in Anesthesiology and the European Diploma in Pain Medicine. His training also includes interventional pain management.',
                    'bn' => 'ডা. মিল্টন ঢাকার স্কয়ার হসপিটালসে ব্যথা চিকিৎসায় কাজ করেন। তিনি কমিউনিটি বেজড মেডিকেল কলেজ, বাংলাদেশ থেকে এমবিবিএস সম্পন্ন করেন। তাঁর যোগ্যতার মধ্যে রয়েছে অ্যানেস্থেসিওলজিতে এফসিপিএস ও ডিপ্লোমা এবং ইউরোপিয়ান ডিপ্লোমা ইন পেইন মেডিসিন। তিনি ইন্টারভেনশনাল পেইন ম্যানেজমেন্টেও প্রশিক্ষণ নিয়েছেন।',
                ],
                'image_path' => self::PORTRAIT,
            ]);

            if ($profile->image_path === self::PORTRAIT) {
                $this->storeImage(self::PORTRAIT, 'dr-milton.webp');
            }

            $address = [
                'en' => '18/F, Bir Uttam Qazi Nuruzzaman Sarak, West Panthapath, Dhaka 1205',
                'bn' => '১৮/এফ, বীর উত্তম কাজী নুরুজ্জামান সড়ক, পশ্চিম পান্থপথ, ঢাকা ১২০৫',
            ];
            $phone = '10616';
            $map = 'https://www.google.com/maps/search/?api=1&query=Square+Hospitals+Ltd+West+Panthapath+Dhaka';
            $notice = [
                'en' => 'Please call the chamber to confirm your appointment and visiting hours before you travel.',
                'bn' => 'আসার আগে ফোন করে সিরিয়াল ও রোগী দেখার সময় নিশ্চিত করুন।',
            ];

            $settings = SiteSetting::query()->firstOrCreate(['id' => 1], [
                'site_name' => $profile->name,
                'tagline' => ['en' => 'Pain Medicine · Square Hospitals', 'bn' => 'পেইন মেডিসিন · স্কয়ার হসপিটালস'],
                'seo_title' => ['en' => 'Pain Medicine and Anesthesiology in Dhaka', 'bn' => 'ঢাকায় ব্যথা চিকিৎসা ও অ্যানেস্থেসিওলজি'],
                'seo_description' => $profile->introduction,
                'address' => $address,
                'phone' => $phone,
                'whatsapp' => '+8801970995150',
                'email' => 'dristaqueahmedmilton@gmail.com',
                'map_url' => $map,
                'facebook_url' => 'https://www.facebook.com/DrIstaqueAhmedMilton',
                'youtube_url' => 'https://www.youtube.com/@Dr.IstaqueAhmedMilton',
                'instagram_url' => 'https://www.instagram.com/dr.istaqueahmed/',
                'linkedin_url' => 'https://www.linkedin.com/in/dr-istaque-ahmed-milton/',
                'default_locale' => 'bn',
                'home_slider_managed' => true,
            ]);

            if ($settings->wasRecentlyCreated && ! HomeSlide::query()->exists()) {
                $this->storeImage(self::SLIDE, 'dr-milton-home-banner.webp');
                HomeSlide::query()->create([
                    'title' => 'Cardiac Centre',
                    'kind' => 'image',
                    'file_path' => self::SLIDE,
                    'alt_text' => ['en' => 'Cardiac Centre', 'bn' => 'কার্ডিয়াক সেন্টার'],
                    'sort_order' => 0,
                    'is_active' => true,
                ]);
            }

            $chamber = Chamber::query()->firstOrCreate(['slug' => 'square-hospitals-panthapath'], [
                'name' => ['en' => 'Panthapath chamber', 'bn' => 'পান্থপথ চেম্বার'],
                'hospital_name' => ['en' => 'Square Hospitals Ltd.', 'bn' => 'স্কয়ার হসপিটালস লিমিটেড'],
                'address' => $address,
                'notice' => $notice,
                'phone' => $phone,
                'serial_phone' => $phone,
                'map_url' => $map,
                'is_active' => true,
            ]);

            if ($chamber->wasRecentlyCreated) {
                foreach ([0, 2, 3, 6] as $weekday) {
                    $chamber->visitingWindows()->create([
                        'weekday' => $weekday,
                        'starts_at' => '17:00:00',
                        'ends_at' => '20:00:00',
                        'is_active' => true,
                    ]);
                }
            }

            Category::query()->firstOrCreate(['kind' => 'article', 'slug' => 'case-studies'], [
                'title' => ['en' => 'Case studies', 'bn' => 'কেস স্টাডি'],
                'is_active' => true,
            ]);

            $this->seedCredentials();
            $this->seedServices();
        });
    }

    private function storeImage(string $path, string $filename): void
    {
        $disk = Storage::disk('local');

        if ($disk->missing($path) && ! $disk->put($path, file_get_contents(__DIR__.'/'.$filename))) {
            throw new RuntimeException('Could not store Dr. Milton’s image.');
        }
    }

    private function seedCredentials(): void
    {
        $credentials = [
            [['en' => 'MBBS', 'bn' => 'এমবিবিএস'], ['en' => 'Community Based Medical College, Bangladesh', 'bn' => 'কমিউনিটি বেজড মেডিকেল কলেজ, বাংলাদেশ']],
            [['en' => 'FCPS in Anesthesiology', 'bn' => 'অ্যানেস্থেসিওলজিতে এফসিপিএস'], ['en' => 'Bangladesh College of Physicians and Surgeons', 'bn' => 'বাংলাদেশ কলেজ অব ফিজিশিয়ানস অ্যান্ড সার্জনস']],
            [['en' => 'Diploma in Anesthesiology (DA)', 'bn' => 'অ্যানেস্থেসিওলজিতে ডিপ্লোমা (ডিএ)'], null],
            [['en' => 'European Diploma in Pain Medicine (EDPM)', 'bn' => 'ইউরোপিয়ান ডিপ্লোমা ইন পেইন মেডিসিন (ইডিপিএম)'], ['en' => 'European Society of Regional Anaesthesia and Pain Therapy', 'bn' => 'ইউরোপিয়ান সোসাইটি অব রিজিওনাল অ্যানেস্থেসিয়া অ্যান্ড পেইন থেরাপি']],
        ];

        foreach ($credentials as $position => [$title, $institution]) {
            if (Credential::query()->where('title->en', $title['en'])->doesntExist()) {
                Credential::query()->create([
                    'kind' => 'qualification', 'title' => $title, 'institution' => $institution,
                    'sort_order' => $position, 'is_active' => true,
                ]);
            }
        }
    }

    private function seedServices(): void
    {
        $services = [
            ['back-neck-and-joint-pain', 'Back, neck and joint pain', 'পিঠ, ঘাড় ও জয়েন্টের ব্যথা', 'Assessment of persistent spine, shoulder, knee and other joint pain.', 'মেরুদণ্ড, কাঁধ, হাঁটু ও অন্যান্য জয়েন্টের দীর্ঘমেয়াদি ব্যথার মূল্যায়ন।'],
            ['headache-and-nerve-pain', 'Headache and nerve pain', 'মাথাব্যথা ও স্নায়ুর ব্যথা', 'Consultation for recurring headaches and nerve-related pain.', 'বারবার মাথাব্যথা ও স্নায়ুজনিত ব্যথার জন্য পরামর্শ।'],
            ['interventional-pain-care', 'Interventional pain care', 'ইন্টারভেনশনাল ব্যথা চিকিৎসা', 'Consultation about minimally invasive pain procedures when appropriate.', 'প্রয়োজন হলে স্বল্প আক্রমণাত্মক পদ্ধতিতে ব্যথা চিকিৎসার বিষয়ে পরামর্শ।'],
        ];

        foreach ($services as $position => [$slug, $englishTitle, $banglaTitle, $englishDescription, $banglaDescription]) {
            $service = Service::query()->firstOrCreate(['slug' => $slug], [
                'status' => 'published', 'sort_order' => $position, 'featured' => true,
            ]);

            foreach (['en' => [$englishTitle, $englishDescription], 'bn' => [$banglaTitle, $banglaDescription]] as $locale => [$title, $description]) {
                $service->translations()->firstOrCreate(['locale' => $locale], [
                    'title' => $title, 'description' => $description, 'status' => 'published',
                ]);
            }
        }
    }
}
