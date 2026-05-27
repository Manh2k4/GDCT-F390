<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;

class MapController extends Controller
{
    private function getMaps()
    {
        return [
            'baotang-qs' => [
                'title' => 'Bảo tàng Lịch sử Quân sự Việt Nam',
                'url' => 'https://yoolife.vn/@YooLifeOfficial/post/1795275261644a97818cdb45dcca3a1d',
                'image' => 'https://xdcs.cdnchinhphu.vn/446259493575335936/2024/10/4/btlsqsvn1-1728040405546-17280404056611985378450.jpg',
                'desc' => 'Khám phá bảo tàng quân sự quy mô nhất Việt Nam với các khí tài lịch sử.'
            ],
            'dinh-doc-lap' => [
                'title' => 'Tham quan Dinh Độc Lập',
                'url' => 'https://yoolife.vn/@yoolifevr360lichsu/post/0b3e810b51a54248aaf7b33ca21808c2',
                'image' => 'https://ik.imagekit.io/tvlk/blog/2025/04/dinh-doc-lap.jpg?tr=q-70,c-at_max,w-1000,h-600',
                'desc' => 'Di tích quốc gia đặc biệt, nơi đánh dấu sự kết thúc chiến tranh Việt Nam.'
            ],
            'thanh-co' => [
                'title' => 'Thành cổ Quảng Trị',
                'url' => 'https://yoolife.vn/@YooLifeOfficial/post/75422140a0a04a7581af9d10eef052b4',
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/0/09/Th%C3%A0nh_c%E1%BB%95_Qu%E1%BA%A3ng_Tr%E1%BB%8B_4.jpg',
                'desc' => 'Vùng đất thép với cuộc chiến 81 ngày đêm khốc liệt năm 1972.'
            ],
            'hoa-lo' => [
                'title' => 'Nhà tù Hỏa Lò',
                'url' => 'https://yoolife.vn/@YooLifeOfficial/post/1a3e0f33acc844e383ef8eca2a50f18a',
                'image' => 'https://media-cdn-v2.laodong.vn/Storage/NewsPortal/2023/4/19/1182123/B39baaeb3aa5e5fbbcb4.jpg',
                'desc' => 'Di tích lịch sử minh chứng cho tinh thần bất khuất của các chiến sĩ.'
            ],
            'dien-bien-phu' => [
                'title' => 'Hầm chỉ huy Điện Biên Phủ',
                'url' => 'https://yoolife.vn/@YooLifeOfficial/post/4522bf0fb28744778ac221b19d156103',
                'image' => 'https://media.gody.vn//images/dien-bien/ham-chi-huy-tuong-do-cat/11-2016/20161114090542-ham-chi-huy-tuong-do-cat-gody(6).jpg',
                'desc' => 'Tham quan hầm De Castries và chiến trường Điện Biên Phủ lừng lẫy.'
            ],
            'cu-chi' => [
                'title' => 'Địa đạo Củ Chi',
                'url' => 'https://yoolife.vn/@yoolifevr360lichsu/post/766cfcd1d84147348ce3b7ce16a10237',
                'image' => 'https://sakos.vn/wp-content/uploads/2024/06/gt-1-2-2.jpg',
                'desc' => 'Kỳ quan nghệ thuật quân sự độc đáo trong lòng đất.'
            ],
            'ben-nha-rong' => [
                'title' => 'Bến Nhà Rồng',
                'url' => 'https://yoolife.vn/@yoolifevr360lichsu/post/b80f91f12a074ea49214f3fded13385e',
                'image' => 'https://cdn2.tuoitre.vn/thumb_w/1200/471584752817336320/2025/10/19/z7133141767810e0eb37aef2b49ac29cb79b4b2f4abcbf-1760866905456219396306-234-0-1574-2560-crop-17608686346202031835810.jpg',
                'desc' => 'Nơi Bác Hồ ra đi tìm đường cứu nước năm 1911.'
            ],
        ];
    }

    public function index()
    {
        $maps = $this->getMaps();
        return view('chiensi.map.index', compact('maps'));
    }

    public function show($id)
    {
        $maps = $this->getMaps();
        if (!isset($maps[$id])) abort(404);
        $mapData = $maps[$id];
        return view('chiensi.map.show', compact('mapData'));
    }
}
