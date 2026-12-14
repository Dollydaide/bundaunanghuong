<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ExportStaticSite extends Command
{
    protected $signature = 'site:export {--domain= : Tên miền tùy chỉnh, ví dụ nanghuong.vn}';

    protected $description = 'Xuất website ra HTML tĩnh trong thư mục dist/';

    private const PAGES = [
        '/' => 'index.html',
        '/cau-chuyen' => 'cau-chuyen/index.html',
        '/thuc-don' => 'thuc-don/index.html',
        '/chi-nhanh' => 'chi-nhanh/index.html',
        '/lien-he' => 'lien-he/index.html',
    ];

    public function handle(): int
    {
        $dist = base_path('dist');
        File::deleteDirectory($dist);
        File::ensureDirectoryExists($dist);

        // Không cần database khi xuất web tĩnh (môi trường CI không có sẵn).
        config(['session.driver' => 'array', 'cache.default' => 'array']);

        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);

        foreach (self::PAGES as $uri => $file) {
            $response = $kernel->handle(Request::create('http://localhost'.$uri));
            if ($response->getStatusCode() !== 200) {
                $this->error("Lỗi {$response->getStatusCode()} tại {$uri}");

                return self::FAILURE;
            }
            // Đổi URL tuyệt đối thành đường dẫn gốc để chạy được ở mọi tên miền.
            // Thay 'http://localhost/' trước để đường dẫn trang chủ ('http://localhost') trở thành '/' thay vì chuỗi rỗng ''.
            $html = str_replace(['http://localhost/', 'http://localhost'], '/', $response->getContent());
            $path = $dist.'/'.$file;
            File::ensureDirectoryExists(dirname($path));
            File::put($path, $html);
            $this->info("Đã xuất {$uri}");
        }

        File::copyDirectory(public_path('css'), $dist.'/css');
        File::copyDirectory(public_path('js'), $dist.'/js');
        File::copyDirectory(public_path('images'), $dist.'/images');
        File::put($dist.'/.nojekyll', '');
        File::put($dist.'/404.html', File::get($dist.'/index.html'));

        if ($domain = $this->option('domain')) {
            File::put($dist.'/CNAME', $domain);
        }

        $this->info('Hoàn tất: '.$dist);

        return self::SUCCESS;
    }
}
