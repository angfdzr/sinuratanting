<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Aside extends Component
{
    /**
     * Create a new component instance.
     */
    public $routes;
    public function __construct()
    {
        $this->routes = [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-laptop",
                "route_name" => "dashboard",
                "route_active" => "dashboard",
                "is_dropdown" => false
            ],
            [
                "label" => "Profil",
                "icon" => "fas fa-users",
                "route_active" => "profil.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Visi Misi",
                        "route_active" => "profil.visi-misi.*",
                        "route_name" => "profil.visi-misi.index"
                    ],
                    [
                        "label" => "Struktur",
                        "route_active" => "profil.struktur.*",
                        "route_name" => "profil.struktur.index"
                    ]
                ]
            ],
            [
                "label" => "Dasar Hukum",
                "icon" => "fas fa-gavel",
                "route_active" => "dasar-hukum.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Kategori",
                        "route_active" => "dasar-hukum.kategori.*",
                        "route_name" => "dasar-hukum.kategori.index"
                    ],
                    [
                        "label" => "Dokumen",
                        "route_active" => "dasar-hukum.dokumen.*",
                        "route_name" => "dasar-hukum.dokumen.index"
                    ]
                ]
            ],
            [
                "label" => "Publikasi",
                "icon" => "fas fa-newspaper",
                "route_active" => "publikasi.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Area Pelayanan",
                        "route_active" => "publikasi.arpels.*",
                        "route_name" => "publikasi.arpels.index"
                    ],
                    [
                        "label" => "Tata Cara",
                        "route_active" => "publikasi.tata-cara.*",
                        "route_name" => "publikasi.tata-cara.index"
                    ],
                    [
                        "label" => "Syarat Layanan",
                        "route_active" => "publikasi.syarat-layanan.*",
                        "route_name" => "publikasi.syarat-layanan.index"
                    ]
                ]
            ],
            [
                "label" => "Pelayanan",
                "icon" => "fas fa-clipboard-list",
                "route_active" => "pelayanan.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "PNBP",
                        "route_active" => "pelayanan.pnbp.*",
                        "route_name" => "pelayanan.pnbp.index"
                    ],
                    [
                        "label" => "SOP",
                        "route_active" => "pelayanan.sop.*",
                        "route_name" => "pelayanan.sop.index"
                    ]
                ]
            ],
            [
                "label" => "Kontak",
                "icon" => "fas fa-address-book",
                "route_name" => "contacts.index",
                "route_active" => "contacts.*",
                "is_dropdown" => false
            ],
            [
                "label" => "Sosial Media",
                "icon" => "fas fa-share-alt",
                "route_name" => "sosmeds.index",
                "route_active" => "sosmeds.*",
                "is_dropdown" => false
            ],
            [
                "label" => "Gambar",
                "icon" => "fas fa-image",
                "route_name" => "pictures.index",
                "route_active" => "pictures.*",
                "is_dropdown" => false
            ],
            [
                "label" => "Video",
                "icon" => "fas fa-video",
                "route_name" => "videos.index",
                "route_active" => "videos.*",
                "is_dropdown" => false
            ]
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.aside');
    }
}
