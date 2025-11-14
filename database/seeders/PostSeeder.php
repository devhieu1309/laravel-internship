<?php

namespace Database\Seeders;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Hướng dẫn lập trình Laravel cho người mới bắt đầu',
                'content' => 'Laravel là một framework PHP mạnh mẽ và phổ biến. Trong bài viết này, chúng ta sẽ tìm hiểu cách cài đặt Laravel, cấu trúc thư mục, và các khái niệm cơ bản như routes, controllers, và views. Laravel cung cấp nhiều tính năng tuyệt vời như Eloquent ORM, Blade templating, và Artisan CLI.',
                'author' => 'Nguyễn Văn A',
            ],
            [
                'title' => '10 mẹo tối ưu hiệu suất website với PHP',
                'content' => 'Tối ưu hiệu suất là yếu tố quan trọng trong phát triển web. Bài viết này sẽ chia sẻ 10 mẹo hữu ích để cải thiện tốc độ website PHP của bạn, bao gồm sử dụng cache, tối ưu database queries, minify CSS/JS, và sử dụng CDN. Áp dụng những mẹo này sẽ giúp website của bạn load nhanh hơn và trải nghiệm người dùng tốt hơn.',
                'author' => 'Trần Thị B',
            ],
            [
                'title' => 'Tìm hiểu về RESTful API trong Laravel',
                'content' => 'RESTful API là một kiến trúc phổ biến để xây dựng web services. Trong Laravel, bạn có thể dễ dàng tạo API endpoints sử dụng API resources, controllers, và middleware. Bài viết này sẽ hướng dẫn bạn cách tạo một RESTful API hoàn chỉnh với các phương thức GET, POST, PUT, DELETE và cách xử lý authentication.',
                'author' => 'Lê Văn C',
            ],
            [
                'title' => 'Bảo mật website: Những điều cần biết',
                'content' => 'Bảo mật là vấn đề cực kỳ quan trọng trong phát triển web. Bài viết này sẽ đề cập đến các lỗ hổng bảo mật phổ biến như SQL Injection, XSS, CSRF, và cách phòng chống. Chúng ta cũng sẽ tìm hiểu về authentication, authorization, và best practices để bảo vệ dữ liệu người dùng.',
                'author' => 'Phạm Thị D',
            ],
            [
                'title' => 'Làm chủ Git và GitHub trong phát triển phần mềm',
                'content' => 'Git là công cụ quản lý phiên bản không thể thiếu trong phát triển phần mềm. Bài viết này sẽ hướng dẫn bạn các lệnh Git cơ bản như commit, push, pull, branch, merge, và cách sử dụng GitHub để cộng tác với team. Nắm vững Git sẽ giúp bạn làm việc hiệu quả hơn và tránh mất code.',
                'author' => 'Hoàng Văn E',
            ],
            [
                'title' => 'JavaScript ES6+: Những tính năng mới bạn nên biết',
                'content' => 'ES6 đã mang lại nhiều tính năng mới cho JavaScript như arrow functions, destructuring, template literals, promises, và async/await. Bài viết này sẽ giải thích chi tiết từng tính năng với ví dụ cụ thể. Nắm vững ES6+ sẽ giúp bạn viết code JavaScript hiện đại và dễ đọc hơn.',
                'author' => 'Vũ Thị F',
            ],
            [
                'title' => 'Xây dựng ứng dụng React từ con số không',
                'content' => 'React là một thư viện JavaScript mạnh mẽ để xây dựng giao diện người dùng. Bài viết này sẽ hướng dẫn bạn cách tạo một ứng dụng React đơn giản, tìm hiểu về components, props, state, hooks, và lifecycle methods. Chúng ta cũng sẽ học cách tích hợp React với backend API.',
                'author' => 'Đặng Văn G',
            ],
            [
                'title' => 'Database Design: Nguyên tắc và best practices',
                'content' => 'Thiết kế database tốt là nền tảng cho một ứng dụng thành công. Bài viết này sẽ đề cập đến các nguyên tắc normalization, indexing, relationships, và cách tối ưu queries. Chúng ta cũng sẽ tìm hiểu về database migrations, seeders, và cách quản lý schema changes trong Laravel.',
                'author' => 'Bùi Thị H',
            ],
            [
                'title' => 'Docker cho người mới: Container hóa ứng dụng',
                'content' => 'Docker giúp đóng gói ứng dụng và dependencies vào containers, giúp deployment dễ dàng và nhất quán. Bài viết này sẽ hướng dẫn bạn cách cài đặt Docker, tạo Dockerfile, sử dụng Docker Compose, và deploy ứng dụng Laravel với Docker. Container hóa sẽ giúp môi trường development và production giống nhau.',
                'author' => 'Ngô Văn I',
            ],
            [
                'title' => 'Testing trong Laravel: Unit test và Feature test',
                'content' => 'Testing là phần quan trọng trong phát triển phần mềm chất lượng. Laravel cung cấp PHPUnit và nhiều testing tools mạnh mẽ. Bài viết này sẽ hướng dẫn bạn cách viết unit tests, feature tests, testing database, và mocking. Viết tests tốt sẽ giúp bạn tự tin hơn khi refactor code.',
                'author' => 'Đỗ Thị K',
            ],
            [
                'title' => 'Vue.js vs React: So sánh và lựa chọn framework phù hợp',
                'content' => 'Vue.js và React đều là những framework JavaScript phổ biến. Bài viết này sẽ so sánh chi tiết về syntax, performance, ecosystem, learning curve, và use cases của từng framework. Chúng ta cũng sẽ thảo luận về khi nào nên dùng Vue.js và khi nào nên dùng React dựa trên yêu cầu dự án.',
                'author' => 'Lý Văn L',
            ],
            [
                'title' => 'Microservices Architecture: Kiến trúc hiện đại',
                'content' => 'Microservices là một kiến trúc phần mềm chia ứng dụng thành các services nhỏ, độc lập. Bài viết này sẽ giải thích về microservices, so sánh với monolithic architecture, và các patterns như API Gateway, Service Discovery. Chúng ta cũng sẽ tìm hiểu về challenges và best practices khi áp dụng microservices.',
                'author' => 'Phan Thị M',
            ],
            [
                'title' => 'CI/CD Pipeline: Tự động hóa deployment',
                'content' => 'CI/CD giúp tự động hóa quá trình build, test, và deploy ứng dụng. Bài viết này sẽ hướng dẫn bạn cách thiết lập CI/CD pipeline với GitHub Actions, GitLab CI, hoặc Jenkins. Chúng ta sẽ tìm hiểu về các stages như build, test, deploy, và cách xử lý errors trong pipeline.',
                'author' => 'Võ Văn N',
            ],
            [
                'title' => 'GraphQL: Tương lai của API design',
                'content' => 'GraphQL là một query language và runtime cho APIs, cho phép clients request chính xác dữ liệu cần thiết. Bài viết này sẽ so sánh GraphQL với REST API, hướng dẫn cách implement GraphQL trong Laravel với Lighthouse, và các best practices. GraphQL giúp giảm over-fetching và under-fetching data.',
                'author' => 'Trương Thị O',
            ],
            [
                'title' => 'Redis: Caching và Session Management',
                'content' => 'Redis là một in-memory data store mạnh mẽ, thường được dùng cho caching và session management. Bài viết này sẽ hướng dẫn bạn cách cài đặt Redis, sử dụng trong Laravel, implement caching strategies, và quản lý sessions. Redis giúp cải thiện đáng kể performance của ứng dụng.',
                'author' => 'Lưu Văn P',
            ],
            [
                'title' => 'WebSocket: Real-time communication trong web',
                'content' => 'WebSocket cho phép giao tiếp hai chiều real-time giữa client và server. Bài viết này sẽ hướng dẫn bạn cách implement WebSocket với Laravel Echo và Pusher, tạo real-time notifications, chat applications, và live updates. WebSocket là công nghệ cần thiết cho các ứng dụng real-time.',
                'author' => 'Hồ Thị Q',
            ],
            [
                'title' => 'Serverless Architecture với AWS Lambda',
                'content' => 'Serverless cho phép chạy code mà không cần quản lý servers. Bài viết này sẽ giới thiệu về serverless architecture, AWS Lambda, cách deploy Laravel functions, và so sánh với traditional hosting. Serverless giúp giảm chi phí và tự động scale theo nhu cầu.',
                'author' => 'Đinh Văn R',
            ],
            [
                'title' => 'Mobile App Development với React Native',
                'content' => 'React Native cho phép xây dựng mobile apps cho cả iOS và Android bằng JavaScript. Bài viết này sẽ hướng dẫn bạn cách setup React Native, tạo components, navigation, state management, và tích hợp với backend API. Một codebase có thể chạy trên cả hai platform.',
                'author' => 'Mai Thị S',
            ],
            [
                'title' => 'Blockchain và Smart Contracts: Công nghệ tương lai',
                'content' => 'Blockchain là công nghệ đang phát triển mạnh mẽ với nhiều ứng dụng thực tế. Bài viết này sẽ giải thích về blockchain, smart contracts, cách hoạt động của Ethereum, và các use cases. Chúng ta cũng sẽ tìm hiểu về Web3 và cách tích hợp blockchain vào web applications.',
                'author' => 'Lâm Văn T',
            ],
            [
                'title' => 'Machine Learning cơ bản cho developers',
                'content' => 'Machine Learning đang thay đổi cách chúng ta xây dựng ứng dụng. Bài viết này sẽ giới thiệu về ML concepts, các thuật toán cơ bản, cách sử dụng TensorFlow và PyTorch, và cách tích hợp ML models vào web applications. ML mở ra nhiều khả năng mới cho developers.',
                'author' => 'Cao Thị U',
            ],
        ];

        $now = Carbon::now();
        $records = [];

        // Đảm bảo 12 tháng gần nhất đều có dữ liệu
        $monthOffsets = range(0, 11);
        $postIndex = 0;

        foreach ($monthOffsets as $offset) {
            if ($postIndex >= count($posts)) {
                break;
            }

            $records[] = $this->makePostRecord($posts[$postIndex++], $now->copy()->subMonths($offset));
        }

        while ($postIndex < count($posts)) {
            $offset = $monthOffsets[array_rand($monthOffsets)];
            $records[] = $this->makePostRecord($posts[$postIndex++], $now->copy()->subMonths($offset));
        }

        Post::insert($records);
    }

    private function makePostRecord(array $post, Carbon $monthDate): array
    {
        $createdAt = (clone $monthDate)
            ->startOfMonth()
            ->addDays(rand(0, $monthDate->daysInMonth - 1))
            ->addHours(rand(0, 23))
            ->addMinutes(rand(0, 59));

        return array_merge($post, [
            'created_at' => $createdAt,
            'updated_at' => (clone $createdAt)->addDays(rand(0, 3)),
        ]);
    }
}
