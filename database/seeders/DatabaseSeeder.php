<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Setting;
use App\Models\VehicleCategory;
use App\Models\Vehicle;
use App\Models\PopularRoute;
use App\Models\Tour;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\SpaService;
use App\Models\Gallery;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Admin User ──────────────────────────────────────────────────────
        Admin::create([
            'name'     => 'Administrator',
            'email'    => 'admin@huecartour.vn',
            'password' => Hash::make('admin123'),
            'is_super' => true,
        ]);

        // ── 2. Site Settings ───────────────────────────────────────────────────
        $settings = [
            ['key' => 'site_name',        'value' => 'HueCarTour',                                    'type' => 'text',  'group' => 'general', 'label' => 'Tên Website'],
            ['key' => 'site_tagline',     'value' => 'Dịch vụ xe du lịch Huế chuyên nghiệp 24/7',    'type' => 'text',  'group' => 'general', 'label' => 'Tagline'],
            ['key' => 'site_description', 'value' => 'HueCarTour cung cấp dịch vụ thuê xe du lịch VinFast VF5, Limo Green, Ford Transit cùng tài xế kinh nghiệm tại Huế, Đà Nẵng, Hội An, Quảng Trị 24/24.',
                                                                                                        'type' => 'text',  'group' => 'general', 'label' => 'Mô tả Website'],
            ['key' => 'phone',            'value' => '+84 364 483 597',                                'type' => 'text',  'group' => 'contact', 'label' => 'Số điện thoại 1'],
            ['key' => 'phone2',           'value' => '+84 566 075 075',                                'type' => 'text',  'group' => 'contact', 'label' => 'Số điện thoại 2'],
            ['key' => 'zalo',             'value' => '+84364483597',                                   'type' => 'text',  'group' => 'contact', 'label' => 'Zalo'],
            ['key' => 'email',            'value' => 'contact@huecartour.vn',                          'type' => 'text',  'group' => 'contact', 'label' => 'Email'],
            ['key' => 'address',          'value' => '147 Phùng Quán, phường Thanh Thủy, TP Huế',     'type' => 'text',  'group' => 'contact', 'label' => 'Địa chỉ'],
            ['key' => 'working_hours',    'value' => 'Phục vụ 24/24 – 7 ngày/tuần',                   'type' => 'text',  'group' => 'contact', 'label' => 'Giờ làm việc'],
            ['key' => 'facebook',         'value' => 'https://facebook.com/huecartour',                'type' => 'text',  'group' => 'social',  'label' => 'Facebook'],
            ['key' => 'maps_embed',       'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3826.4!2d107.5778!3d16.4594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2z147+Ph%C3%B9ng+Qu%C3%A1n!5e0!3m2!1svi!2svn!4v1700000000000!5m2!1svi!2svn',
                                                                                                        'type' => 'text',  'group' => 'contact', 'label' => 'Google Maps Embed'],
        ];
        foreach ($settings as $s) {
            Setting::create($s);
        }

        // ── 3. Vehicle Categories ──────────────────────────────────────────────
        $cat4 = VehicleCategory::create([
            'name' => 'Xe 4 Chỗ', 'name_en' => '4-Seater Electric Car',
            'name_ko' => '4인승 전기차', 'name_ja' => '4人乗り電気自動車',
            'name_zh_cn' => '4座电动车', 'name_zh_tw' => '4座電動車',
            'slug' => 'xe-4-cho', 'icon' => '🚗', 'seat_count' => 4, 'sort_order' => 1,
        ]);
        $cat7 = VehicleCategory::create([
            'name' => 'Xe 7 Chỗ Limousine', 'name_en' => '7-Seater Premium Electric MPV',
            'name_ko' => '7인승 전기 리무진', 'name_ja' => '7人乗り電動リムジン',
            'name_zh_cn' => '7座豪华电动MPV', 'name_zh_tw' => '7座豪華電動MPV',
            'slug' => 'xe-7-cho-limousine', 'icon' => '⭐', 'seat_count' => 7, 'sort_order' => 2,
        ]);
        $cat16 = VehicleCategory::create([
            'name' => 'Xe 16 Chỗ', 'name_en' => '16-Seater Tourist Van',
            'name_ko' => '16인승 관광 밴', 'name_ja' => '16人乗り観光バン',
            'name_zh_cn' => '16座旅游面包车', 'name_zh_tw' => '16座旅遊廂型車',
            'slug' => 'xe-16-cho', 'icon' => '🚐', 'seat_count' => 16, 'sort_order' => 3,
        ]);

        // ── 4. Vehicles (Real HueCarTour Fleet) ───────────────────────────────

        // VinFast Limo Green — FEATURED (7 chỗ, sort_order=1)
        Vehicle::create([
            'vehicle_category_id' => $cat7->id,
            'name'            => 'VinFast Limo Green',
            'name_en'         => 'VinFast Limo Green',
            'name_ko'         => '빈패스트 리모 그린',
            'name_ja'         => 'ビンファスト・リモ・グリーン',
            'name_zh_cn'      => '越飞驰 Limo Green',
            'name_zh_tw'      => '越飛馳 Limo Green',
            'slug'            => 'vinfast-limo-green-hue',
            'brand'           => 'VinFast',
            'model'           => 'Limo Green 2024',
            'seat_capacity'   => 7,
            'luggage_capacity'=> 3,
            'description'     => "VinFast Limo Green là xe điện 7 chỗ cao cấp – xe chủ lực của HueCarTour. Phù hợp cho hành trình Huế - Đà Nẵng, Huế - Hội An, đưa đón sân bay, gia đình và khách VIP.\n\nNội thất sang trọng, vận hành êm ru, không tiếng ồn động cơ, hoàn toàn thân thiện với môi trường.",
            'description_en'  => "VinFast Limo Green is HueCarTour's flagship 7-seat premium electric MPV. Perfect for Hue to Da Nang, Hue to Hoi An, airport VIP transfer, family travel, and business trips.",
            'features'        => ['Điều hòa', 'Wi-Fi', 'Sạc USB', 'Nước miễn phí', 'Xe điện 100%', 'Ghế da cao cấp', 'Tài xế chuyên nghiệp', 'Camera 360°'],
            'features_en'     => ['Air Conditioning', 'Wi-Fi', 'USB Charging', 'Free Water', '100% Electric', 'Premium Leather Seats', 'Professional Driver', '360° Camera'],
            'cover_image'     => 'assets/images/limo.png',
            'price_from'      => 1200000,
            'price_to'        => 2000000,
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 1,
        ]);

        // VinFast VF5 (4 chỗ, sort_order=2)
        Vehicle::create([
            'vehicle_category_id' => $cat4->id,
            'name'            => 'VinFast VF5',
            'name_en'         => 'VinFast VF5',
            'name_ko'         => '빈패스트 VF5',
            'name_ja'         => 'ビンファスト VF5',
            'name_zh_cn'      => '越飞驰 VF5',
            'name_zh_tw'      => '越飛馳 VF5',
            'slug'            => 'vinfast-vf5-hue',
            'brand'           => 'VinFast',
            'model'           => 'VF5 2024',
            'seat_capacity'   => 4,
            'luggage_capacity'=> 2,
            'description'     => "VinFast VF5 là xe điện 4 chỗ nhỏ gọn, hiện đại. Phù hợp đi phố, sân bay Phú Bài, công tác và gia đình nhỏ.\n\nXe sạch, thơm, điều hòa mát lạnh, tài xế thân thiện và đúng giờ.",
            'description_en'  => "VinFast VF5 is a modern 4-seat compact electric car — clean, quiet, and energy-efficient. Perfect for Hue city transfers, Phu Bai airport pickup, business travel, or small families.",
            'features'        => ['Điều hòa', 'Wi-Fi', 'Sạc USB', 'Nước miễn phí', 'Xe điện 100%', 'GPS định vị', 'Tài xế đúng giờ', 'Bảo hiểm đầy đủ'],
            'features_en'     => ['Air Conditioning', 'Wi-Fi', 'USB Charging', 'Free Water', '100% Electric', 'GPS Tracking', 'Punctual Driver', 'Full Insurance'],
            'cover_image'     => 'assets/images/vf5.jpg',
            'price_from'      => 800000,
            'price_to'        => 1200000,
            'is_featured'     => false,
            'is_active'       => true,
            'sort_order'      => 2,
        ]);

        // Ford Transit (16 chỗ, sort_order=3)
        Vehicle::create([
            'vehicle_category_id' => $cat16->id,
            'name'            => 'Ford Transit',
            'name_en'         => 'Ford Transit',
            'name_ko'         => '포드 트랜짓',
            'name_ja'         => 'フォード・トランジット',
            'name_zh_cn'      => '福特 Transit',
            'name_zh_tw'      => '福特 Transit',
            'slug'            => 'ford-transit-hue',
            'brand'           => 'Ford',
            'model'           => 'Transit 2024',
            'seat_capacity'   => 16,
            'luggage_capacity'=> 8,
            'description'     => "Ford Transit xe du lịch 16 chỗ đời mới. Phù hợp tour đoàn, cưới hỏi, công ty, đưa đón sân bay cho nhóm lớn.\n\nKhoang hành lý rộng, điều hòa làm lạnh nhanh, hệ thống âm thanh tốt. Tuyến Huế - Đà Nẵng - Hội An - Quảng Trị.",
            'description_en'  => "Ford Transit 16-seater modern van with a spacious cabin, reclining seats, and powerful AC. Ideal for group tours, company trips, wedding convoys, and long routes Hue – Da Nang – Hoi An – Quang Tri.",
            'features'        => ['Điều hòa', 'Wi-Fi', 'Sạc USB', 'Nước miễn phí', 'Cabin 16 chỗ rộng', 'Ghế ngả thoải mái', 'Tài xế kinh nghiệm', 'GPS định vị'],
            'features_en'     => ['Air Conditioning', 'Wi-Fi', 'USB Charging', 'Free Water', 'Spacious 16-Seat Cabin', 'Reclining Seats', 'Experienced Driver', 'GPS Tracking'],
            'cover_image'     => 'assets/images/ford.jpg',
            'price_from'      => 1500000,
            'price_to'        => 2500000,
            'is_featured'     => false,
            'is_active'       => true,
            'sort_order'      => 3,
        ]);

        // ── 5. Popular Routes ──────────────────────────────────────────────────
        PopularRoute::create([
            'name'          => 'Huế → Đà Nẵng',
            'name_en'       => 'Hue → Da Nang Transfer',
            'name_ko'       => '후에 → 다낭',
            'name_ja'       => 'フエ → ダナン',
            'name_zh_cn'    => '顺化 → 岘港',
            'name_zh_tw'    => '順化 → 峴港',
            'slug'          => 'hue-da-nang',
            'from_location' => 'Huế',
            'to_location'   => 'Đà Nẵng',
            'distance_km'   => 100,
            'duration_hours'=> 2.5,
            'description'   => "Tuyến xe Huế → Đà Nẵng là tuyến phổ biến nhất của HueCarTour. Hành trình đẹp qua Đầm Lập An, bãi biển Lăng Cô, đèo Hải Vân hùng vĩ hoặc hầm Hải Vân hiện đại.\n\nTài xế nhiệt tình, hỗ trợ dừng check-in miễn phí tại đèo Hải Vân. Giá trọn gói bao gồm phí cầu đường và nhiên liệu. Không phát sinh thêm bất kỳ chi phí nào.\n\nĐặt xe sớm để nhận ưu đãi tốt nhất cho hành trình của bạn.",
            'description_en'=> "The Hue to Da Nang route is HueCarTour's most popular transfer. Journey through Lap An Lagoon, Lang Co Beach, and the breathtaking Hai Van Pass or modern Hai Van Tunnel.\n\nFriendly driver with free photo stops at Hai Van Pass. All-inclusive pricing with toll fees included. No hidden charges.\n\nBook early for the best rates.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 1000000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 1400000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 1800000],
            ],
            'faqs'          => [
                ['question' => 'Có đi qua đèo Hải Vân không?',     'answer' => 'Có, tài xế sẽ đi đường đèo Hải Vân nếu thời tiết an toàn để quý khách ngắm cảnh và chụp hình. Hoặc đi hầm nếu muốn nhanh hơn.'],
                ['question' => 'Giá đã bao gồm phí cầu đường chưa?', 'answer' => 'Giá trọn gói đã bao gồm toàn bộ phí cầu đường, nhiên liệu và lương tài xế. Không phát sinh thêm bất kỳ chi phí nào.'],
                ['question' => 'Có thể dừng ăn tại Lăng Cô không?', 'answer' => 'Có thể, quý khách thoải mái yêu cầu tài xế dừng chân tại Lăng Cô ăn hải sản hoặc nghỉ ngơi theo nhu cầu.'],
            ],
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m28!1m12!1m3!1d478148.6!2d107.5!3d16.2!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m13!3e0!4m5!1s0x3141a13!2sHue!3m2!1d16.4637!2d107.5909!4m5!1s0x314219!2sDaNang!3m2!1d16.0544!2d108.2022!5e0!3m2!1svi!2svn!4v1700000000001',
            'is_active'     => true,
            'sort_order'    => 1,
        ]);

        PopularRoute::create([
            'name'          => 'Huế → Hội An',
            'name_en'       => 'Hue → Hoi An Transfer',
            'name_ko'       => '후에 → 호이안',
            'name_ja'       => 'フエ → ホイアン',
            'name_zh_cn'    => '顺化 → 会安',
            'name_zh_tw'    => '順化 → 會安',
            'slug'          => 'hue-hoi-an',
            'from_location' => 'Huế',
            'to_location'   => 'Hội An',
            'distance_km'   => 130,
            'duration_hours'=> 3.5,
            'description'   => "Xe riêng đưa đón thẳng từ khách sạn ở Huế đến phố cổ Hội An — Di sản văn hóa thế giới UNESCO. Hành trình thú vị, an toàn qua đèo Hải Vân, Đà Nẵng và Hội An.\n\nTài xế am hiểu đường, hỗ trợ điểm dừng tham quan linh hoạt theo yêu cầu.",
            'description_en'=> "Direct private car from Hue hotel to Hoi An Ancient Town — a UNESCO World Heritage site. Scenic journey over Hai Van Pass, through Da Nang, and into charming Hoi An.\n\nKnowledgeable driver with flexible sightseeing stops on request.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 1200000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 1600000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 2200000],
            ],
            'faqs'          => [
                ['question' => 'Thời gian di chuyển mất bao lâu?',     'answer' => 'Đi thẳng khoảng 3–3.5 tiếng tuỳ mật độ giao thông. Nếu dừng ngắm cảnh Hải Vân thêm 30–45 phút.'],
                ['question' => 'Có thể kết hợp tham quan Đà Nẵng không?', 'answer' => 'Hoàn toàn có thể. Quý khách có thể yêu cầu dừng thăm Cầu Vàng, Bán đảo Sơn Trà hoặc bãi biển Mỹ Khê trên đường.'],
            ],
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m28!1m12!1m3!1d245050.29!2d107.9!3d15.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m13!3e0!4m5!1s0x3141a13!2sHue!3m2!1d16.4637!2d107.5909!4m5!1s0x31420ddb!2sHoiAn!3m2!1d15.8801!2d108.3380!5e0!3m2!1svi!2svn!4v1700000000002',
            'is_active'     => true,
            'sort_order'    => 2,
        ]);

        PopularRoute::create([
            'name'          => 'Huế → Quảng Trị',
            'name_en'       => 'Hue → Quang Tri Transfer',
            'name_ko'       => '후에 → 꽝찌',
            'name_ja'       => 'フエ → クアンチ',
            'name_zh_cn'    => '顺化 → 广治',
            'name_zh_tw'    => '順化 → 廣治',
            'slug'          => 'hue-quang-tri',
            'from_location' => 'Huế',
            'to_location'   => 'Quảng Trị',
            'distance_km'   => 65,
            'duration_hours'=> 1.5,
            'description'   => "Tuyến xe Huế → Quảng Trị — Vùng đất lịch sử đầy ý nghĩa với Thành cổ Quảng Trị, Nghĩa trang Trường Sơn, Địa đạo Vịnh Mốc và nhiều di tích chiến tranh.\n\nXe nhanh, an toàn, tài xế am hiểu lịch sử địa phương.",
            'description_en'=> "Hue to Quang Tri — a historically significant destination featuring Quang Tri Citadel, Truong Son Cemetery, Vinh Moc Tunnels, and war memorials.\n\nFast, safe transfer with historically knowledgeable driver.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 700000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 900000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 1200000],
            ],
            'faqs'          => [
                ['question' => 'Có ghé Thành cổ Quảng Trị không?', 'answer' => 'Có thể ghé thăm Thành cổ, Nghĩa trang Trường Sơn hoặc Địa đạo Vịnh Mốc theo yêu cầu của đoàn.'],
            ],
            'map_embed_url' => null,
            'is_active'     => true,
            'sort_order'    => 3,
        ]);

        PopularRoute::create([
            'name'          => 'Đưa đón Sân bay Phú Bài',
            'name_en'       => 'Phu Bai Airport Transfer',
            'name_ko'       => '푸바이 공항 픽업',
            'name_ja'       => 'フーバイ空港送迎',
            'name_zh_cn'    => '富牌机场接送',
            'name_zh_tw'    => '富牌機場接送',
            'slug'          => 'san-bay-phu-bai',
            'from_location' => 'Sân bay Phú Bài',
            'to_location'   => 'TP. Huế',
            'distance_km'   => 15,
            'duration_hours'=> 0.5,
            'description'   => "Dịch vụ đưa đón sân bay Phú Bài – Huế chuyên nghiệp, đúng giờ, giá phải chăng. Tài xế theo dõi chuyến bay thực tế, chờ đợi không tính thêm phí nếu chuyến bay trễ.\n\nBảng tên đón khách tại cổng ra, hỗ trợ vác hành lý.",
            'description_en'=> "Professional, punctual, and affordable Phu Bai Airport – Hue city transfer. Driver monitors actual flight status and waits at no extra charge for delayed flights.\n\nName board pickup at arrivals gate, luggage assistance included.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 250000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 350000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 500000],
            ],
            'faqs'          => [
                ['question' => 'Chuyến bay trễ có tính thêm phí không?', 'answer' => 'Không. Tài xế theo dõi chuyến bay theo thời gian thực và chờ đợi miễn phí ngay cả khi chuyến bay bị trễ.'],
                ['question' => 'Có bảng tên đón khách không?',            'answer' => 'Có, tài xế sẽ đứng ở cổng Arrivals với bảng tên của quý khách để dễ nhận diện.'],
            ],
            'map_embed_url' => null,
            'is_active'     => true,
            'sort_order'    => 4,
        ]);

        PopularRoute::create([
            'name'          => 'Đưa đón Sân bay Đà Nẵng',
            'name_en'       => 'Da Nang Airport Transfer',
            'name_ko'       => '다낭 공항 픽업',
            'name_ja'       => 'ダナン空港送迎',
            'name_zh_cn'    => '岘港机场接送',
            'name_zh_tw'    => '峴港機場接送',
            'slug'          => 'san-bay-da-nang',
            'from_location' => 'Sân bay Đà Nẵng',
            'to_location'   => 'Huế',
            'distance_km'   => 100,
            'duration_hours'=> 2.5,
            'description'   => "Dịch vụ xe riêng từ sân bay Đà Nẵng về Huế — giải pháp tiện lợi nhất cho du khách quốc tế đến Huế qua cửa ngõ Đà Nẵng.\n\nTài xế có bảng tên đón tại sảnh Arrivals, hỗ trợ hành lý và có thể đi đường đèo Hải Vân theo yêu cầu.",
            'description_en'=> "Private car from Da Nang Airport to Hue — the most convenient option for international travelers arriving in Hue via Da Nang.\n\nDriver with name board at Arrivals hall, luggage assistance, optional scenic Hai Van Pass route.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 1000000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 1400000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 1800000],
            ],
            'faqs'          => [
                ['question' => 'Có thể chọn đi đường đèo Hải Vân không?', 'answer' => 'Có thể, quý khách có thể yêu cầu tài xế đi đường đèo Hải Vân để ngắm cảnh biển cực đẹp trên đường về Huế.'],
            ],
            'map_embed_url' => null,
            'is_active'     => true,
            'sort_order'    => 5,
        ]);

        PopularRoute::create([
            'name'          => 'Huế → Bà Nà Hills',
            'name_en'       => 'Hue → Ba Na Hills Tour Transfer',
            'name_ko'       => '후에 → 바나힐스',
            'name_ja'       => 'フエ → バーナーヒルズ',
            'name_zh_cn'    => '顺化 → 巴拿山',
            'name_zh_tw'    => '順化 → 巴拿山',
            'slug'          => 'hue-ba-na-hills',
            'from_location' => 'Huế',
            'to_location'   => 'Bà Nà Hills, Đà Nẵng',
            'distance_km'   => 110,
            'duration_hours'=> 3.0,
            'description'   => "Xe riêng đưa đoàn từ Huế đến Bà Nà Hills — Thiên đường nghỉ dưỡng trên mây tại Đà Nẵng. Lên cáp treo dài nhất Đông Nam Á, tham quan Cầu Vàng nổi tiếng toàn cầu.\n\nDịch vụ đón tại khách sạn Huế, đưa thẳng đến chân núi Bà Nà. Có thể kết hợp tham quan phố cổ Hội An hoặc các điểm du lịch Đà Nẵng.",
            'description_en'=> "Private car transfer from Hue to Ba Na Hills — Da Nang's mountain paradise resort. Ride the longest cable car in Southeast Asia and visit the world-famous Golden Bridge.\n\nHotel pickup in Hue, direct to Ba Na Hills cable car station. Can combine with Hoi An Ancient Town or Da Nang attractions.",
            'vehicle_prices'=> [
                ['vehicle_type' => 'VinFast VF5 (4 chỗ)',       'price' => 1100000],
                ['vehicle_type' => 'VinFast Limo Green (7 chỗ)', 'price' => 1500000],
                ['vehicle_type' => 'Ford Transit (16 chỗ)',      'price' => 2000000],
            ],
            'faqs'          => [
                ['question' => 'Giá vé cáp treo Bà Nà đã bao gồm chưa?', 'answer' => 'Giá trên chỉ là phí xe và tài xế. Vé cáp treo Bà Nà mua riêng tại cổng (khoảng 900.000đ/người lớn).'],
            ],
            'map_embed_url' => null,
            'is_active'     => true,
            'sort_order'    => 6,
        ]);

        // ── 6. Tours ───────────────────────────────────────────────────────────
        Tour::create([
            'name'            => 'Tour City Huế 1 Ngày',
            'name_en'         => 'Hue City Full Day Tour',
            'slug'            => 'tour-city-hue-1-ngay',
            'description'     => 'Hành trình trọn vẹn Di sản Cố đô Huế: Đại Nội Hoàng Cung, Chùa Thiên Mụ, Lăng Khải Định, Lăng Minh Mạng. Bao gồm nước uống đóng chai và xe đưa đón khách sạn.',
            'description_en'  => 'Complete Hue imperial heritage: Imperial Citadel, Thien Mu Pagoda, Khai Dinh Tomb, Minh Mang Tomb. Includes bottled water and hotel pickup.',
            'duration'        => '1 ngày (8 tiếng)',
            'departure_point' => 'Khách sạn tại Huế',
            'highlights'      => ['Đại Nội Hoàng Cung cổ kính', 'Chùa Thiên Mụ 400 năm tuổi', 'Lăng Khải Định kiến trúc độc đáo', 'Lăng Minh Mạng uy nghi', 'Làng hương Thủy Xuân'],
            'includes'        => ['Xe VinFast Limo Green đưa đón', 'Tài xế nhiệt tình am hiểu', 'Nước uống đóng chai miễn phí'],
            'price_from'      => 650000,
            'price_4_seats'   => 650000,
            'price_7_seats'   => 850000,
            'price_16_seats'  => 1200000,
            'cover_image'     => 'assets/images/tourhue.png',
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 1,
        ]);

        Tour::create([
            'name'            => 'Tour Huế – Đà Nẵng 1 Ngày',
            'name_en'         => 'Hue – Da Nang Full Day Tour',
            'slug'            => 'tour-hue-da-nang-1-ngay',
            'description'     => 'Khám phá hai thành phố di sản – Huế và Đà Nẵng trong một ngày. Đèo Hải Vân – Cầu Vàng – Núi Thần Tài – Bán đảo Sơn Trà.',
            'description_en'  => 'Discover two heritage cities in one day. Hai Van Pass – Golden Bridge – Da Nang Son Tra Peninsula. Private car, flexible schedule.',
            'duration'        => '1 ngày (10 tiếng)',
            'departure_point' => 'Huế',
            'highlights'      => ['Đèo Hải Vân hùng vĩ', 'Cầu Vàng Bà Nà Hills', 'Bán đảo Sơn Trà', 'Bãi biển Mỹ Khê Đà Nẵng'],
            'includes'        => ['Xe Ford Transit hoặc Limo Green', 'Tài xế kinh nghiệm', 'Nước uống miễn phí'],
            'price_from'      => 1200000,
            'price_4_seats'   => 1200000,
            'price_7_seats'   => 1500000,
            'price_16_seats'  => 2000000,
            'cover_image'     => 'assets/images/tour dana.png',
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 2,
        ]);

        Tour::create([
            'name'            => 'Tour Huế – Hội An 1 Ngày',
            'name_en'         => 'Hue – Hoi An Full Day Tour',
            'slug'            => 'tour-hue-hoi-an-1-ngay',
            'description'     => 'Hành trình từ Huế qua đèo Hải Vân đến phố cổ Hội An – Di sản văn hóa thế giới. Tản bộ phố đèn lồng, thưởng thức Cao Lầu và bánh Mì Phố Hội.',
            'description_en'  => 'Journey from Hue over Hai Van Pass to Hoi An Ancient Town – UNESCO World Heritage. Stroll the lantern streets, taste Cao Lau and Hoi An Banh Mi.',
            'duration'        => '1 ngày (10 tiếng)',
            'departure_point' => 'Huế',
            'highlights'      => ['Đèo Hải Vân check-in', 'Phố cổ Hội An đèn lồng', 'Chùa Cầu lịch sử', 'Ẩm thực Cao Lầu & Bánh Mì'],
            'includes'        => ['Xe VinFast Limo Green', 'Tài xế kinh nghiệm', 'Nước uống miễn phí'],
            'price_from'      => 1400000,
            'price_4_seats'   => 1400000,
            'price_7_seats'   => 1800000,
            'price_16_seats'  => 2400000,
            'cover_image'     => 'assets/images/tour hoian.png',
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 3,
        ]);

        Tour::create([
            'name'            => 'Tour Huế – Bà Nà Hills',
            'name_en'         => 'Hue – Ba Na Hills Tour',
            'slug'            => 'tour-hue-ba-na-hills',
            'description'     => 'Trải nghiệm thiên đường trên mây Bà Nà Hills – Cáp treo dài nhất Đông Nam Á – Cầu Vàng nổi tiếng thế giới. Khởi hành từ Huế, đón tận khách sạn.',
            'description_en'  => 'Experience the clouds at Ba Na Hills – Southeast Asia\'s longest cable car – world-famous Golden Bridge. Departs from Hue, hotel pickup included.',
            'duration'        => '1 ngày (12 tiếng)',
            'departure_point' => 'Huế',
            'highlights'      => ['Cáp treo Bà Nà dài nhất ĐNA', 'Cầu Vàng check-in nổi tiếng', 'Khu vui chơi Fantasy Park', 'Làng Pháp cổ trên mây'],
            'includes'        => ['Xe đưa đón Huế – Bà Nà Hills', 'Tài xế kinh nghiệm', 'Nước uống miễn phí'],
            'price_from'      => 1500000,
            'price_4_seats'   => 1500000,
            'price_7_seats'   => 1900000,
            'price_16_seats'  => 2600000,
            'cover_image'     => 'assets/images/tour bana.png',
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 4,
        ]);

        Tour::create([
            'name'            => 'Tour Huế – Quảng Trị Lịch Sử',
            'name_en'         => 'Hue – Quang Tri Historical Tour',
            'slug'            => 'tour-hue-quang-tri-lich-su',
            'description'     => 'Hành trình tri ân lịch sử: Thành Cổ Quảng Trị, Nghĩa trang Trường Sơn, Địa đạo Vịnh Mốc, Cầu Hiền Lương – Vĩ tuyến 17 chia cắt đất nước.',
            'description_en'  => 'Historical tribute journey: Quang Tri Citadel, Truong Son National Cemetery, Vinh Moc Tunnels, Hien Luong Bridge – the 17th Parallel.',
            'duration'        => '1 ngày (8 tiếng)',
            'departure_point' => 'Huế',
            'highlights'      => ['Thành Cổ Quảng Trị', 'Nghĩa trang Trường Sơn', 'Địa đạo Vịnh Mốc', 'Cầu Hiền Lương Vĩ Tuyến 17'],
            'includes'        => ['Xe Ford Transit hoặc VF5', 'Tài xế am hiểu lịch sử', 'Nước uống miễn phí'],
            'price_from'      => 900000,
            'price_4_seats'   => 900000,
            'price_7_seats'   => 1100000,
            'price_16_seats'  => 1600000,
            'cover_image'     => 'assets/images/tour quangtri.png',
            'is_featured'     => true,
            'is_active'       => true,
            'sort_order'      => 5,
        ]);

        Tour::create([
            'name'            => 'Tour Theo Yêu Cầu',
            'name_en'         => 'Custom Tour on Request',
            'slug'            => 'tour-theo-yeu-cau',
            'description'     => 'Thiết kế hành trình riêng theo sở thích của bạn. Chúng tôi hỗ trợ mọi tuyến đường, thời gian linh hoạt, dịch vụ 24/7. Liên hệ để nhận báo giá ngay.',
            'description_en'  => 'Design your own itinerary. We support any route, flexible schedule, 24/7 service. Contact us for an instant quote.',
            'duration'        => 'Linh hoạt theo yêu cầu',
            'departure_point' => 'Theo yêu cầu',
            'highlights'      => ['Hoàn toàn theo yêu cầu', 'Giờ xuất phát linh hoạt', 'Mọi điểm đến miền Trung', 'Giá cạnh tranh nhất'],
            'includes'        => ['Xe phù hợp theo nhóm', 'Tài xế nhiệt tình', 'Tư vấn miễn phí'],
            'price_from'      => 500000,
            'price_4_seats'   => 500000,
            'price_7_seats'   => 700000,
            'price_16_seats'  => 1000000,
            'cover_image'     => 'assets/images/tour_tudo.png',
            'is_featured'     => false,
            'is_active'       => true,
            'sort_order'      => 6,
        ]);

        // ── 7. Testimonials ────────────────────────────────────────────────────
        Testimonial::create([
            'customer_name'        => 'David Miller',
            'customer_nationality' => 'United States 🇺🇸',
            'content'              => 'We hired HueCarTour for a private transfer to Da Nang via the Hai Van Pass. The driver was super professional, drove very safely, and spoke decent English. We stopped for great photos at the pass. Highly recommended!',
            'content_en'           => 'We hired HueCarTour for a private transfer to Da Nang via the Hai Van Pass. The driver was super professional, drove very safely, and spoke decent English. We stopped for great photos at the pass. Highly recommended!',
            'rating'               => 5,
            'service_type'         => 'vehicle',
            'is_featured'          => true,
        ]);

        Testimonial::create([
            'customer_name'        => 'Min-jun Kim',
            'customer_nationality' => 'Korea 🇰🇷',
            'content'              => '기사님이 너무 친절하셨고 차량 내부에 와이파이와 생수도 준비되어 있어 좋았습니다. VinFast Limo Green 너무 쾌적하고 조용해서 좋았어요. 후에 시티투어 내내 가이드 역할도 잘 해주셨습니다!',
            'content_en'           => 'The driver was very friendly, and the Limo Green was equipped with clean water and felt super quiet. Great service throughout the Hue city tour. The driver even acted as a tour guide!',
            'rating'               => 5,
            'service_type'         => 'tour',
            'is_featured'          => true,
        ]);

        Testimonial::create([
            'customer_name'        => 'Yuki Tanaka',
            'customer_nationality' => 'Japan 🇯🇵',
            'content'              => 'フエから世界遺産のホイアンまでプライベートカーで移動しました。ドライバーさんはとても親切で、ハイヴァン峠での写真撮影も快く手伝ってくれました。VinFast Limo Greenは静かで快適でした。',
            'content_en'           => 'We took a private car from Hue to Hoi An World Heritage site. The driver was very kind and happily helped us take photos at Hai Van Pass. The Limo Green was quiet and very comfortable.',
            'rating'               => 5,
            'service_type'         => 'vehicle',
            'is_featured'          => true,
        ]);

        Testimonial::create([
            'customer_name'        => 'Wang Li',
            'customer_nationality' => 'China 🇨🇳',
            'content'              => '服务非常好！司机准时接机，车辆干净整洁。从顺化到岘港的行程非常顺畅，海云岭的风景美极了。强烈推荐HueCarTour！',
            'content_en'           => 'Excellent service! Driver was punctual for the airport pickup, vehicle was clean and tidy. The journey from Hue to Da Nang was smooth, and the Hai Van Pass scenery was breathtaking. Highly recommend HueCarTour!',
            'rating'               => 5,
            'service_type'         => 'vehicle',
            'is_featured'          => true,
        ]);

        Testimonial::create([
            'customer_name'        => 'Trần Văn Phúc',
            'customer_nationality' => 'Việt Nam 🇻🇳',
            'content'              => 'Thuê xe Ford Transit 16 chỗ cho đoàn công ty 12 người đi Quảng Trị. Xe sạch sẽ, tài xế nhiệt tình, đúng giờ. Giá hợp lý không bị chặt chém. Chắc chắn sẽ dùng lại lần sau!',
            'content_en'           => 'Rented the Ford Transit 16-seater for a company team of 12 going to Quang Tri. Clean car, enthusiastic driver, punctual. Reasonable price with no hidden fees. Will definitely use again!',
            'rating'               => 5,
            'service_type'         => 'vehicle',
            'is_featured'          => true,
        ]);

        // ── 8. FAQs ────────────────────────────────────────────────────────────
        $faqs = [
            ['question' => 'Làm sao để đặt xe với HueCarTour?', 'question_en' => 'How to book a car with HueCarTour?',
             'answer'   => 'Quý khách nhắn tin qua Zalo: 036 448 3597 hoặc gọi điện trực tiếp. Nhân viên sẽ báo giá và xác nhận trong 5 phút. Không cần đặt cọc trước.',
             'answer_en'=> 'Text us on Zalo: 036 448 3597 or call directly. Our team quotes and confirms within 5 minutes. No upfront deposit required.',
             'category' => 'general', 'sort_order' => 1],

            ['question' => 'Giá xe có bao gồm phí cầu đường không?', 'question_en' => 'Does the price include toll fees?',
             'answer'   => 'Có. Tất cả giá báo đã bao gồm: nhiên liệu, lương tài xế, phí cầu đường, phí cao tốc và phí sân bay (nếu có). Không phát sinh thêm bất kỳ khoản nào.',
             'answer_en'=> 'Yes. All quoted prices include: fuel, driver salary, highway toll fees, and airport fees (if applicable). No hidden charges whatsoever.',
             'category' => 'general', 'sort_order' => 2],

            ['question' => 'Có đón và trả tận nơi không?', 'question_en' => 'Do you offer door-to-door service?',
             'answer'   => 'Có, tài xế đón trực tiếp tại khách sạn, nhà riêng hoặc bất kỳ địa điểm nào quý khách yêu cầu. Trả tận điểm đến mà không tính phí thêm.',
             'answer_en'=> 'Yes. Driver picks up directly at your hotel, home, or any specified location, and drops off at your destination. No extra charge.',
             'category' => 'general', 'sort_order' => 3],

            ['question' => 'Có phục vụ ban đêm không?', 'question_en' => 'Do you operate at night?',
             'answer'   => 'Có, HueCarTour phục vụ 24/24 – 7 ngày/tuần. Không có phụ phí đêm cho hầu hết các tuyến đường.',
             'answer_en'=> 'Yes. HueCarTour operates 24/7. No night surcharge for most routes.',
             'category' => 'general', 'sort_order' => 4],

            ['question' => 'Có xe cưới hỏi không?', 'question_en' => 'Do you provide wedding car service?',
             'answer'   => 'Có, chúng tôi cung cấp dịch vụ xe cưới hỏi cho hai họ. Xe sạch đẹp, tài xế lịch sự, có thể trang trí theo yêu cầu. Liên hệ sớm để đặt lịch ngày đặc biệt.',
             'answer_en'=> 'Yes. We provide wedding car service for the wedding convoy. Clean vehicles, smart drivers, and decoration on request. Book early for your special day.',
             'category' => 'general', 'sort_order' => 5],

            ['question' => 'Có hỗ trợ khách nước ngoài không?', 'question_en' => 'Do you support foreign tourists?',
             'answer'   => 'Có, chúng tôi phục vụ khách quốc tế với nhiều ngôn ngữ hỗ trợ: Tiếng Anh, Hàn, Nhật, Trung. Tài xế thân thiện, am hiểu địa phương.',
             'answer_en'=> 'Yes. We serve international guests with multilingual support: English, Korean, Japanese, Chinese. Friendly, locally knowledgeable drivers.',
             'category' => 'general', 'sort_order' => 6],

            ['question' => 'Giá trên website có phải giá cuối cùng không?', 'question_en' => 'Are website prices final?',
             'answer'   => 'Giá trên website chỉ mang tính tham khảo. Giá chính thức sẽ được xác nhận qua Zalo hoặc điện thoại sau khi trao đổi cụ thể về tuyến đường và thời gian.',
             'answer_en'=> 'Website prices are reference only. Final confirmed pricing is provided via Zalo or phone after discussing the specific route and schedule.',
             'category' => 'general', 'sort_order' => 7],

            ['question' => 'Xe điện có bị hết pin giữa đường không?', 'question_en' => 'Can electric vehicles run out of charge on the way?',
             'answer'   => 'VinFast Limo Green và VF5 đều được sạc đầy 100% trước mỗi hành trình. Pin đủ cho tuyến Huế-Đà Nẵng-Hội An. Chúng tôi luôn chuẩn bị kỹ trước khi xuất phát.',
             'answer_en'=> 'VinFast Limo Green and VF5 are always charged to 100% before each trip. Battery is sufficient for Hue–Da Nang–Hoi An routes. We prepare carefully before every departure.',
             'category' => 'vehicle', 'sort_order' => 1],
        ];
        foreach ($faqs as $faq) {
            Faq::create(array_merge($faq, ['is_active' => true]));
        }

        // ── 9. Auto Spa Services ───────────────────────────────────────────────
        $spaServices = [
            // Rửa xe
            ['name' => 'Rửa xe chi tiết cơ bản',   'name_en' => 'Basic Detailing Wash',
             'slug' => 'rua-xe-chi-tiet-co-ban',    'category' => 'Rửa xe',
             'description' => 'Rửa vỏ xe 3 bước khử cát chống xước, làm sạch chi tiết khe kẽ bằng cọ mềm, dọn bụi nội thất và dưỡng lốp đen bóng.',
             'description_en' => '3-step scratch-free exterior wash, detail brush cleaning, interior vacuuming, premium tire dressing.',
             'price_from' => 150000, 'icon' => '🚿', 'is_featured' => true, 'sort_order' => 1],

            ['name' => 'Vệ sinh nội thất cơ bản',  'name_en' => 'Basic Interior Cleaning',
             'slug' => 've-sinh-noi-that-co-ban',   'category' => 'Rửa xe',
             'description' => 'Hút bụi ghế, thảm sàn và khoang xe. Lau sạch táp-lô, cửa và các bề mặt nội thất. Khử mùi cabin.',
             'description_en' => 'Vacuum seats, floor mats and trunk. Wipe dashboard, doors and interior surfaces. Cabin deodorization.',
             'price_from' => 200000, 'icon' => '✨', 'is_featured' => false, 'sort_order' => 2],

            ['name' => 'Vệ sinh khung gầm',         'name_en' => 'Underbody Cleaning',
             'slug' => 've-sinh-khung-gam',          'category' => 'Rửa xe',
             'description' => 'Tẩy sạch bùn đất, nhựa đường và rỉ sét bám dưới gầm xe bằng máy áp lực cao chuyên dụng.',
             'description_en' => 'High-pressure cleaning of mud, tar, and rust from the underbody using professional equipment.',
             'price_from' => 250000, 'icon' => '🔧', 'is_featured' => false, 'sort_order' => 3],

            // Dịch vụ chuyên sâu
            ['name' => 'Vệ sinh nội thất chuyên sâu', 'name_en' => 'Deep Interior Detailing',
             'slug' => 've-sinh-noi-that-chuyen-sau',  'category' => 'Dịch vụ chuyên sâu',
             'description' => 'Làm sạch sâu toàn bộ nội thất: ghế da, thảm sàn, trần xe, cửa xe. Loại bỏ nấm mốc, vết bẩn cứng đầu và mùi khó chịu.',
             'description_en' => 'Deep clean entire interior: leather seats, floor mats, headliner, door panels. Removes mold, stubborn stains and unpleasant odors.',
             'price_from' => 800000, 'icon' => '💎', 'is_featured' => true, 'sort_order' => 1],

            ['name' => 'Vệ sinh khoang máy chi tiết', 'name_en' => 'Engine Bay Detailing',
             'slug' => 've-sinh-khoang-may-chi-tiet',  'category' => 'Dịch vụ chuyên sâu',
             'description' => 'Làm sạch chi tiết khoang động cơ, dưỡng cao su và nhựa, loại bỏ dầu mỡ và bụi tích tụ.',
             'description_en' => 'Detailed engine bay cleaning, rubber and plastic conditioning, removal of oil, grease and accumulated dust.',
             'price_from' => 400000, 'icon' => '⚙️', 'is_featured' => false, 'sort_order' => 2],

            ['name' => 'Tẩy và vệ sinh gầm, hốc bánh', 'name_en' => 'Wheel Arch & Undercarriage Detailing',
             'slug' => 'tay-ve-sinh-gam-hoc-banh',     'category' => 'Dịch vụ chuyên sâu',
             'description' => 'Tẩy sạch bụi phanh, nhựa đường và hốc bánh. Dưỡng cao su lốp và dưỡng vành xe bóng đẹp.',
             'description_en' => 'Remove brake dust, tar from wheel arches and underbody. Tire rubber conditioning and wheel rim polishing.',
             'price_from' => 350000, 'icon' => '🔩', 'is_featured' => false, 'sort_order' => 3],

            // Bảo vệ xe
            ['name' => 'Dán phim cách nhiệt',   'name_en' => 'Window Tinting Film',
             'slug' => 'dan-phim-cach-nhiet',    'category' => 'Bảo vệ xe',
             'description' => 'Dán phim cách nhiệt cao cấp toàn xe. Giảm nhiệt độ cabin, bảo vệ nội thất và da người dùng khỏi tia UV.',
             'description_en' => 'Premium heat-rejection window tinting. Reduces cabin temperature, protects interior and passengers from UV rays.',
             'price_from' => 2500000, 'icon' => '🌟', 'is_featured' => true, 'sort_order' => 1],

            ['name' => 'Phủ bảo vệ gầm',        'name_en' => 'Underbody Protection Coating',
             'slug' => 'phu-bao-ve-gam',         'category' => 'Bảo vệ xe',
             'description' => 'Phủ lớp chống gỉ sét và bảo vệ gầm xe cao cấp. Giảm tiếng ồn và chấn động, bảo vệ khung xe dài lâu.',
             'description_en' => 'Premium anti-rust underbody protection coating. Reduces noise and vibration, protects chassis for the long term.',
             'price_from' => 1500000, 'icon' => '🛡️', 'is_featured' => false, 'sort_order' => 2],

            // Nâng cấp nội thất
            ['name' => 'Bọc da ghế cao cấp',    'name_en' => 'Premium Leather Seat Wrap',
             'slug' => 'boc-da-ghe-cao-cap',     'category' => 'Nâng cấp nội thất',
             'description' => 'Bọc da ghế xe cao cấp theo yêu cầu màu sắc. Nhiều loại da từ phổ thông đến da thật Italy cao cấp.',
             'description_en' => 'Premium leather seat upholstery per color request. Options from standard to genuine Italian leather.',
             'price_from' => 3500000, 'icon' => '🪑', 'is_featured' => true, 'sort_order' => 1],

            ['name' => 'Bọc da sàn 360°',       'name_en' => '360° Floor Leather Wrapping',
             'slug' => 'boc-da-san-360',         'category' => 'Nâng cấp nội thất',
             'description' => 'Bọc thảm da toàn bộ sàn xe 360 độ. Dễ vệ sinh, sang trọng và bảo vệ sàn xe hiệu quả.',
             'description_en' => 'Full 360° floor leather wrapping. Easy to clean, luxurious look, and effective floor protection.',
             'price_from' => 2000000, 'icon' => '🏠', 'is_featured' => false, 'sort_order' => 2],

            // Ánh sáng & Giải trí
            ['name' => 'Đèn LED nội thất',      'name_en' => 'Interior LED Lighting',
             'slug' => 'den-led-noi-that',       'category' => 'Ánh sáng & Giải trí',
             'description' => 'Lắp đặt hệ thống đèn LED ambient nội thất nhiều màu. Tạo không gian xe sang trọng và cá tính.',
             'description_en' => 'Install multicolor ambient LED interior lighting system. Creates luxurious and personalized cabin atmosphere.',
             'price_from' => 500000, 'icon' => '💡', 'is_featured' => false, 'sort_order' => 1],

            ['name' => 'Camera hành trình',     'name_en' => 'Dash Camera Installation',
             'slug' => 'camera-hanh-trinh',     'category' => 'Ánh sáng & Giải trí',
             'description' => 'Lắp camera hành trình Full HD trước, sau hoặc 4 góc. Ghi hình 24/24, wifi kết nối điện thoại.',
             'description_en' => 'Full HD dash cam installation front, rear or 4-way. 24/7 recording, Wi-Fi connection to smartphone.',
             'price_from' => 800000, 'icon' => '📹', 'is_featured' => false, 'sort_order' => 2],

            ['name' => 'Camera lùi & Camera 360°', 'name_en' => 'Reverse & 360° Camera',
             'slug' => 'camera-lui-360',           'category' => 'Ánh sáng & Giải trí',
             'description' => 'Lắp camera lùi hoặc hệ thống camera 360° toàn cảnh. An toàn khi lùi xe và đỗ xe chật hẹp.',
             'description_en' => 'Install reverse camera or full 360° surround-view camera system. Safe backing and parking in tight spaces.',
             'price_from' => 1200000, 'icon' => '🎥', 'is_featured' => true, 'sort_order' => 3],

            // Cứu hộ
            ['name' => 'Cứu hộ lốp xe 24/24',  'name_en' => '24/7 Tyre Rescue',
             'slug' => 'cuu-ho-lop-24',         'category' => 'Cứu hộ 24/24',
             'description' => 'Vá lốp, thay lốp dự phòng tại chỗ. Phục vụ toàn tuyến trong TP Huế và vùng lân cận 24/24.',
             'description_en' => 'On-site tyre puncture repair and spare tyre replacement. Serves all of Hue city and surroundings 24/7.',
             'price_from' => 150000, 'icon' => '🔧', 'is_featured' => false, 'sort_order' => 1],

            ['name' => 'Cứu hộ ắc quy 24/24',  'name_en' => '24/7 Battery Rescue',
             'slug' => 'cuu-ho-ac-quy-24',      'category' => 'Cứu hộ 24/24',
             'description' => 'Kích bình, thay ắc quy tận nơi. Phục vụ toàn tuyến trong TP Huế 24 giờ/7 ngày.',
             'description_en' => 'Jump start or battery replacement on location. Serves all of Hue city 24 hours, 7 days a week.',
             'price_from' => 200000, 'icon' => '⚡', 'is_featured' => false, 'sort_order' => 2],

            ['name' => 'Giao nhận xe tận nhà',  'name_en' => 'Home Pickup & Delivery Service',
             'slug' => 'giao-nhan-xe-tan-nha',  'category' => 'Cứu hộ 24/24',
             'description' => 'Nhận xe tại nhà, thực hiện dịch vụ tại Tiến Quốc Auto Spa và trả xe tận nhà. Tiết kiệm thời gian quý báu của quý khách.',
             'description_en' => 'Pick up from home, service at Tien Quoc Auto Spa, and deliver back to home. Saves your valuable time.',
             'price_from' => 100000, 'icon' => '🏠', 'is_featured' => false, 'sort_order' => 3],
        ];
        foreach ($spaServices as $s) {
            SpaService::create(array_merge($s, ['is_active' => true]));
        }

        // ── 10. Gallery Photos ─────────────────────────────────────────────────
        $galleryItems = [
            ['title' => 'VinFast Limo Green - Xe điện 7 chỗ cao cấp',    'category' => 'Đội xe',
             'image_path' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 1],
            ['title' => 'Đón khách tại Sân bay Phú Bài',                  'category' => 'Sân bay',
             'image_path' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 2],
            ['title' => 'Nội thất VinFast Limo Green sang trọng',         'category' => 'Nội thất',
             'image_path' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 3],
            ['title' => 'Đèo Hải Vân - Điểm check-in tuyệt đẹp',        'category' => 'Tours',
             'image_path' => 'https://images.unsplash.com/photo-1542362567-b07eac79094d?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 4],
            ['title' => 'Phố cổ Hội An buổi tối',                        'category' => 'Tours',
             'image_path' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 5],
            ['title' => 'Vệ sinh nội thất chuyên sâu tại Tiến Quốc Auto Spa', 'category' => 'Auto Spa',
             'image_path' => 'https://images.unsplash.com/photo-1607860108855-64acf2078ed9?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 6],
            ['title' => 'Hoàng cung Đại Nội Huế',                        'category' => 'Tours',
             'image_path' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 7],
            ['title' => 'Xe cưới hỏi trang trí đẹp',                     'category' => 'Cưới hỏi',
             'image_path' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 8],
            ['title' => 'Phủ ceramic bóng gương cho xe hơi',             'category' => 'Auto Spa',
             'image_path' => 'https://images.unsplash.com/photo-1600705722908-bfd4e3b5d7a3?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 9],
            ['title' => 'Ford Transit 16 chỗ phục vụ đoàn tour',         'category' => 'Đội xe',
             'image_path' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 10],
            ['title' => 'Khách hàng tại Cầu Vàng Bà Nà Hills',           'category' => 'Tours',
             'image_path' => 'https://images.unsplash.com/photo-1562832135-14a35d25edef?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 11],
            ['title' => 'Bọc da ghế cao cấp tại Tiến Quốc',             'category' => 'Auto Spa',
             'image_path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=1200&auto=format&fit=crop', 'sort_order' => 12],
        ];
        foreach ($galleryItems as $item) {
            Gallery::create(array_merge($item, ['is_active' => true]));
        }

        // ── 11. Blog Posts ─────────────────────────────────────────────────────
        BlogPost::create([
            'title'        => 'Cẩm Nang Kinh Nghiệm Thuê Xe Du Lịch Huế 2026',
            'title_en'     => 'Hue Private Car Hire Guide 2026',
            'slug'         => 'kinh-nghiem-thue-xe-hue-2026',
            'slug_en'      => 'hue-private-car-hire-guide-2026',
            'excerpt'      => 'Tổng hợp kinh nghiệm thuê xe du lịch tại Huế: các hãng uy tín, giá tham khảo, mẹo đặt xe tiết kiệm và những điều cần biết trước khi đặt xe.',
            'excerpt_en'   => 'Complete guide to hiring a private car in Hue: trusted services, reference prices, money-saving tips and what to know before booking.',
            'content'      => '<h2>1. Tại sao nên thuê xe riêng tại Huế?</h2><p>Huế có nhiều điểm tham quan trải dài, việc di chuyển bằng xe thuê riêng mang lại sự thoải mái và linh hoạt tuyệt vời. Bạn hoàn toàn tự quyết định lịch trình, điểm dừng và thời gian.</p><h2>2. Các loại xe phổ biến tại HueCarTour</h2><p>HueCarTour cung cấp 3 dòng xe chính: VinFast VF5 (4 chỗ) - tiết kiệm cho cặp đôi và gia đình nhỏ; VinFast Limo Green (7 chỗ) - sang trọng cho nhóm lớn; Ford Transit (16 chỗ) - lý tưởng cho đoàn.</p><h2>3. Giá tham khảo</h2><p>Huế - Đà Nẵng: từ 1.000.000đ. Huế - Hội An: từ 1.200.000đ. Sân bay Phú Bài: từ 250.000đ. Tất cả đã bao gồm phí cầu đường.</p>',
            'content_en'   => '<h2>1. Why hire a private car in Hue?</h2><p>Hue has many attractions spread across the city. Private car hire offers unmatched comfort and flexibility — you control the itinerary, stops and timing.</p><h2>2. Popular vehicles at HueCarTour</h2><p>HueCarTour offers 3 main vehicles: VinFast VF5 (4-seat) for couples and small families; VinFast Limo Green (7-seat) premium for larger groups; Ford Transit (16-seat) for tour groups.</p>',
            'cover_image'  => null,
            'author'       => 'HueCarTour',
            'category'     => 'Kinh nghiệm thuê xe',
            'is_published' => true,
            'published_at' => now()->subDays(5),
            'view_count'   => 287,
        ]);

        BlogPost::create([
            'title'        => 'Khám Phá Đèo Hải Vân – Con Đèo Đẹp Nhất Việt Nam',
            'title_en'     => 'Discover Hai Van Pass – Vietnam\'s Most Beautiful Mountain Road',
            'slug'         => 'deo-hai-van-con-deo-dep-nhat-viet-nam',
            'slug_en'      => 'hai-van-pass-vietnam-most-beautiful-mountain-road',
            'excerpt'      => 'Hải Vân Quan – ranh giới thiên nhiên kỳ vĩ giữa Huế và Đà Nẵng. Khám phá lịch sử, phong cảnh và kinh nghiệm vượt đèo cùng HueCarTour.',
            'excerpt_en'   => 'Hai Van Pass – the majestic natural boundary between Hue and Da Nang. Discover history, scenery, and tips for crossing with HueCarTour.',
            'content'      => '<h2>Hải Vân – Thiên hạ đệ nhất hùng quan</h2><p>Đèo Hải Vân là ranh giới tự nhiên giữa tỉnh Thừa Thiên Huế và thành phố Đà Nẵng, nằm ở độ cao 496m so với mực nước biển. Con đèo dài 21km với những khúc cua tay áo ngoạn mục.</p><h2>Kinh nghiệm vượt đèo</h2><p>Thời điểm đẹp nhất là buổi sáng từ 7-9h khi sương mù tan và ánh nắng chiếu sáng rực rỡ. Tài xế HueCarTour sẽ dừng cho quý khách chụp hình tại Hải Vân Quan trên đỉnh đèo.</p>',
            'content_en'   => '<h2>Hai Van – Vietnam\'s First Great Pass</h2><p>Hai Van Pass is the natural border between Thua Thien Hue province and Da Nang city, at an altitude of 496m above sea level. The 21km pass has spectacular hairpin bends.</p>',
            'cover_image'  => null,
            'author'       => 'HueCarTour',
            'category'     => 'Du lịch Huế',
            'is_published' => true,
            'published_at' => now()->subDays(10),
            'view_count'   => 543,
        ]);

        BlogPost::create([
            'title'        => 'Tiến Quốc Auto Spa – Trung Tâm Chăm Sóc Xe Uy Tín Tại Huế',
            'title_en'     => 'Tien Quoc Auto Spa – Trusted Car Care Center in Hue',
            'slug'         => 'tien-quoc-auto-spa-trung-tam-cham-soc-xe-hue',
            'slug_en'      => 'tien-quoc-auto-spa-trusted-car-care-hue',
            'excerpt'      => 'Giới thiệu Tiến Quốc Auto Spa – trung tâm chăm sóc xe toàn diện tại 147 Phùng Quán, Huế. Dịch vụ từ rửa xe đến bọc da, phủ phim, camera và cứu hộ 24/24.',
            'excerpt_en'   => 'Introducing Tien Quoc Auto Spa – a comprehensive car care center at 147 Phung Quan, Hue. Services from detailing to leather wrapping, window tinting, cameras, and 24/7 rescue.',
            'content'      => '<h2>Tiến Quốc Auto Spa là gì?</h2><p>Tiến Quốc Auto Spa là trung tâm chăm sóc xe hơi chuyên nghiệp tọa lạc tại 147 Phùng Quán, phường Thanh Thủy, TP Huế. Cung cấp đầy đủ dịch vụ từ rửa xe chi tiết, vệ sinh nội thất chuyên sâu đến dán phim, bọc da, lắp camera và cứu hộ 24/24.</p>',
            'content_en'   => '<h2>What is Tien Quoc Auto Spa?</h2><p>Tien Quoc Auto Spa is a professional car care center located at 147 Phung Quan, Thanh Thuy Ward, Hue City. Full range of services from detailed car washing, deep interior cleaning to window tinting, leather wrapping, camera installation, and 24/7 rescue.</p>',
            'cover_image'  => null,
            'author'       => 'Tiến Quốc Auto Spa',
            'category'     => 'Auto Spa',
            'is_published' => true,
            'published_at' => now()->subDays(15),
            'view_count'   => 189,
        ]);
    }
}
