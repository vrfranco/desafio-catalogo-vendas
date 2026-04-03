<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    private function img(string $id): string
    {
        return "https://images.unsplash.com/photo-{$id}?w=600&h=400&fit=crop&auto=format";
    }

    private array $catalog = [
        'Notebooks' => [
            [
                'name'        => 'Dell Inspiron 15 3000',
                'description' => 'Notebook Dell Inspiron 15 com processador Intel Core i5-1235U, 8GB RAM DDR4, SSD 256GB, tela 15.6" Full HD e Windows 11 Home. Ideal para trabalho e estudos do dia a dia.',
                'price'       => 2999.00,
                'image'       => '1517694712202-14dd9538aa97',
            ],
            [
                'name'        => 'Lenovo IdeaPad 3i',
                'description' => 'Notebook Lenovo IdeaPad 3i com Intel Core i7-1255U, 16GB RAM, SSD 512GB NVMe, tela 15.6" IPS Full HD. Design slim e bateria de longa duração.',
                'price'       => 3799.00,
                'image'       => '1525547719571-a2d4ac8945e2',
            ],
            [
                'name'        => 'Apple MacBook Air M2',
                'description' => 'MacBook Air com chip M2 da Apple, 8GB de memória unificada, SSD de 256GB, tela Liquid Retina 13.6" e até 18 horas de bateria. Desempenho silencioso e potente.',
                'price'       => 9299.00,
                'image'       => '1496181133206-80ce9b88a853',
            ],
            [
                'name'        => 'Asus VivoBook 15',
                'description' => 'Notebook Asus VivoBook 15 com AMD Ryzen 5 5500U, 8GB RAM, SSD 512GB, tela 15.6" Full HD com NanoEdge. Leve, fino e com ótimo custo-benefício.',
                'price'       => 2799.00,
                'image'       => '1593642632559-0c6d3fc62b89',
            ],
            [
                'name'        => 'HP Pavilion 14',
                'description' => 'Notebook HP Pavilion 14 com Intel Core i5-1235U, 16GB RAM, SSD 512GB, tela 14" Full HD IPS antirreflexo. Compacto e poderoso para produtividade.',
                'price'       => 3499.00,
                'image'       => '1484788984921-03950022c9ef',
            ],
            [
                'name'        => 'Samsung Galaxy Book4 Pro',
                'description' => 'Notebook Samsung Galaxy Book4 Pro com Intel Core Ultra 7, 16GB LPDDR5, SSD 512GB, tela AMOLED 14" 2880x1800. Ultra fino com apenas 1.23 kg.',
                'price'       => 6999.00,
                'image'       => '1587202372775-e229f172b9d7',
            ],
        ],

        'Processadores' => [
            [
                'name'        => 'Intel Core i9-14900K',
                'description' => 'Processador Intel Core i9-14900K de 14ª geração, 24 núcleos (8P+16E), até 6.0 GHz com Intel Thermal Velocity Boost, 36MB L3 cache. Ideal para gaming extremo e criação de conteúdo.',
                'price'       => 2799.00,
                'image'       => '1518770660439-4636190af475',
            ],
            [
                'name'        => 'AMD Ryzen 9 7950X',
                'description' => 'Processador AMD Ryzen 9 7950X com arquitetura Zen 4, 16 núcleos, 32 threads, clock até 5.7 GHz, TDP 170W. O mais poderoso da linha consumer da AMD para workstations.',
                'price'       => 3199.00,
                'image'       => '1591489378430-ef2f4c626b35',
            ],
            [
                'name'        => 'Intel Core i7-14700K',
                'description' => 'Processador Intel Core i7-14700K, 20 núcleos (8P+12E), até 5.6 GHz, 33MB L3 cache, sem cooler incluso. Excelente equilíbrio entre desempenho e custo para gaming e multitarefas.',
                'price'       => 1999.00,
                'image'       => '1610465299996-30f240ac2b1c',
            ],
            [
                'name'        => 'AMD Ryzen 5 7600X',
                'description' => 'Processador AMD Ryzen 5 7600X, 6 núcleos, 12 threads, até 5.3 GHz, arquitetura Zen 4, suporte a DDR5 e PCIe 5.0. Melhor custo-benefício para gaming 1080p e 1440p.',
                'price'       => 979.00,
                'image'       => '1542393545-10f5cde2c810',
            ],
            [
                'name'        => 'Intel Core i5-14600K',
                'description' => 'Processador Intel Core i5-14600K, 14 núcleos (6P+8E), até 5.3 GHz, 24MB L3 cache. Opção premium para gamers que buscam alto desempenho sem gastar muito.',
                'price'       => 1399.00,
                'image'       => '1601524909162-ae8725290836',
            ],
        ],

        'Placas de Vídeo' => [
            [
                'name'        => 'NVIDIA GeForce RTX 4090',
                'description' => 'Placa de vídeo NVIDIA GeForce RTX 4090 com 24GB GDDR6X, 16384 CUDA Cores, barramento 384-bit. O ápice do desempenho para gaming 4K, ray tracing e criação de conteúdo profissional.',
                'price'       => 13999.00,
                'image'       => '1591488320449-011701bb6704',
            ],
            [
                'name'        => 'AMD Radeon RX 7900 XTX',
                'description' => 'Placa de vídeo AMD Radeon RX 7900 XTX com 24GB GDDR6, arquitetura RDNA 3, 96MB Infinity Cache. Poderosa para gaming 4K com excelente relação desempenho por watt.',
                'price'       => 6999.00,
                'image'       => '1547394765-185e1e68f34e',
            ],
            [
                'name'        => 'NVIDIA GeForce RTX 4070 Ti Super',
                'description' => 'Placa de vídeo NVIDIA GeForce RTX 4070 Ti Super com 16GB GDDR6X, DLSS 3.5, Frame Generation e Ray Reconstruction. Perfeita para gaming 1440p e 4K a altas taxas de quadros.',
                'price'       => 5499.00,
                'image'       => '1622979135225-d2ba269cf1ac',
            ],
            [
                'name'        => 'AMD Radeon RX 7800 XT',
                'description' => 'Placa de vídeo AMD Radeon RX 7800 XT com 16GB GDDR6, arquitetura RDNA 3, 32MB Infinity Cache. Excelente opção para gaming 1440p com ótimo custo-benefício.',
                'price'       => 3299.00,
                'image'       => '1538481199705-c710c4e965fc',
            ],
            [
                'name'        => 'NVIDIA GeForce RTX 4060',
                'description' => 'Placa de vídeo NVIDIA GeForce RTX 4060 com 8GB GDDR6, DLSS 3, Ada Lovelace architecture. Ideal para gaming 1080p com alto desempenho e eficiência energética.',
                'price'       => 2299.00,
                'image'       => '1586210579191-33b45e38fa2c',
            ],
        ],

        'Memória RAM' => [
            [
                'name'        => 'Kingston Fury Beast 32GB DDR5',
                'description' => 'Kit de memória Kingston Fury Beast DDR5 32GB (2x16GB), 5200MHz CL40, XMP 3.0. Alta performance para plataformas Intel e AMD de nova geração com dissipador de calor otimizado.',
                'price'       => 849.00,
                'image'       => '1562976540-1502c2145186',
            ],
            [
                'name'        => 'Corsair Vengeance 16GB DDR5',
                'description' => 'Kit de memória Corsair Vengeance DDR5 16GB (2x8GB), 4800MHz CL40. Compatível com Intel Core 12ª e 13ª geração e AMD Ryzen 7000 series com dissipador de alumínio anodizado.',
                'price'       => 449.00,
                'image'       => '1585771724684-38269d6639fd',
            ],
            [
                'name'        => 'G.Skill Trident Z5 64GB DDR5',
                'description' => 'Kit de memória G.Skill Trident Z5 RGB DDR5 64GB (2x32GB), 6000MHz CL30. Máxima capacidade e velocidade para workstations, estações criativas e streaming profissional.',
                'price'       => 1699.00,
                'image'       => '1548032885-b5e38734688a',
            ],
            [
                'name'        => 'Crucial 32GB DDR4',
                'description' => 'Memória Crucial 32GB DDR4 3200MHz, compatível com a maioria das plataformas Intel e AMD. Confiável e de alta capacidade para multitarefas pesadas e virtualização.',
                'price'       => 399.00,
                'image'       => '1612287230202-1ff1d85d1bdf',
            ],
            [
                'name'        => 'Kingston HyperX Fury 16GB DDR4',
                'description' => 'Kit Kingston HyperX Fury 16GB (2x8GB) DDR4 3200MHz, CL16, com dissipador de baixo perfil. Plug & Play sem necessidade de configuração manual de XMP.',
                'price'       => 299.00,
                'image'       => '1640955014216-75201056c829',
            ],
        ],

        'Armazenamento' => [
            [
                'name'        => 'Samsung 990 Pro 2TB NVMe',
                'description' => 'SSD Samsung 990 Pro 2TB M.2 NVMe PCIe 4.0, leitura sequencial até 7.450 MB/s, gravação até 6.900 MB/s. O SSD mais rápido da Samsung para gaming e criação de conteúdo.',
                'price'       => 1099.00,
                'image'       => '1597872200969-2b65d56bd16b',
            ],
            [
                'name'        => 'WD Black SN850X 1TB',
                'description' => 'SSD WD Black SN850X 1TB M.2 NVMe PCIe 4.0, leitura até 7.300 MB/s, gravação até 6.300 MB/s. Otimizado para gaming com Game Mode 2.0 e compatível com PS5.',
                'price'       => 699.00,
                'image'       => '1561154464-82e9adf32764',
            ],
            [
                'name'        => 'Seagate Barracuda 4TB HDD',
                'description' => 'HD Seagate Barracuda 4TB 3.5" SATA 6Gb/s, 5400 RPM, cache 256MB. Excelente opção de armazenamento de alta capacidade para backup e arquivos pesados a custo acessível.',
                'price'       => 549.00,
                'image'       => '1593640495253-23196b27a87f',
            ],
            [
                'name'        => 'Kingston NV2 1TB NVMe',
                'description' => 'SSD Kingston NV2 1TB M.2 NVMe PCIe 4.0, leitura até 3.500 MB/s, gravação até 2.100 MB/s. Solução acessível para upgrade de armazenamento com bom desempenho cotidiano.',
                'price'       => 399.00,
                'image'       => '1568849676085-51415703900f',
            ],
            [
                'name'        => 'Samsung 870 EVO 1TB SATA',
                'description' => 'SSD Samsung 870 EVO 1TB 2.5" SATA, leitura até 560 MB/s, gravação até 530 MB/s. Ideal para upgrade de notebooks e desktops com interface SATA, com garantia de 5 anos.',
                'price'       => 579.00,
                'image'       => '1625842268584-8f3296236761',
            ],
        ],

        'Monitores' => [
            [
                'name'        => 'LG UltraGear 27" 144Hz QHD',
                'description' => 'Monitor LG UltraGear 27GP850-B, 27", QHD 2560x1440, IPS, 144Hz, 1ms GTG, HDR400, NVIDIA G-SYNC Compatible e AMD FreeSync Premium. Perfeito para gaming competitivo com alta qualidade de imagem.',
                'price'       => 1899.00,
                'image'       => '1616763355548-1b606f439f86',
            ],
            [
                'name'        => 'Samsung Odyssey G7 32" 240Hz',
                'description' => 'Monitor Samsung Odyssey G7 32" VA curvo 1000R, QHD 2560x1440, 240Hz, 1ms, HDR600, G-Sync Compatible. Imersão máxima para gaming com cores vibrantes e contraste profundo.',
                'price'       => 2799.00,
                'image'       => '1547082299-de196ea013d6',
            ],
            [
                'name'        => 'Dell S2722DGM 27" 165Hz',
                'description' => 'Monitor Dell S2722DGM 27" VA curvo, QHD 2560x1440, 165Hz, 1ms MPRT, AMD FreeSync Premium, HDR. Ótima escolha para gaming e trabalho com boa representação de cores.',
                'price'       => 1599.00,
                'image'       => '1524578271613-d550eacf6090',
            ],
            [
                'name'        => 'ASUS ROG Swift 24" 360Hz',
                'description' => 'Monitor ASUS ROG Swift PG248QP 24" IPS, Full HD 1920x1080, 360Hz, 0.5ms GTG, G-SYNC, ELMB Sync. O monitor mais rápido para e-sports e jogos competitivos de alta intensidade.',
                'price'       => 3699.00,
                'image'       => '1493711662062-fa541adb3fc8',
            ],
            [
                'name'        => 'LG 32" 4K UHD IPS',
                'description' => 'Monitor LG 32UN880-B 32" IPS, 4K UHD 3840x2160, USB-C 96W, Ergo Stand com braço articulado. Ideal para profissionais criativos com cores precisas e alta resolução.',
                'price'       => 2499.00,
                'image'       => '1461749280684-dccba630e2f6',
            ],
        ],

        'Periféricos' => [
            [
                'name'        => 'Teclado Keychron K8 Pro',
                'description' => 'Teclado mecânico Keychron K8 Pro TKL, switches Gateron G Pro Red, hot-swap, RGB per-key, conexão USB-C e Bluetooth 5.1. Compatível com Mac e Windows com teclas intercambiáveis.',
                'price'       => 649.00,
                'image'       => '1587829741301-dc798b83add3',
            ],
            [
                'name'        => 'Mouse Logitech G Pro X Superlight 2',
                'description' => 'Mouse gamer Logitech G Pro X Superlight 2, sensor HERO 2 25K, apenas 60g, até 300 IPS, 32.000 DPI, LIGHTSPEED wireless. O mouse mais leve e preciso para e-sports profissional.',
                'price'       => 849.00,
                'image'       => '1527814050087-3793815479db',
            ],
            [
                'name'        => 'Headset HyperX Cloud II',
                'description' => 'Headset HyperX Cloud II com drivers de 53mm, som surround virtual 7.1, microfone destacável com cancelamento de ruído, compatível com PC, PS4, Xbox e Switch.',
                'price'       => 499.00,
                'image'       => '1505740420928-5e560c06d30e',
            ],
            [
                'name'        => 'Webcam Logitech C920 HD Pro',
                'description' => 'Webcam Logitech C920 HD Pro 1080p/30fps ou 720p/60fps, autofoco Full HD, campo de visão 78°, microfones estéreo integrados. Ideal para videoconferências e streaming.',
                'price'       => 469.00,
                'image'       => '1623126908029-58cb08a2b272',
            ],
            [
                'name'        => 'Mousepad SteelSeries QcK XXL',
                'description' => 'Mousepad SteelSeries QcK XXL 900x400x4mm, superfície de pano otimizada para todos os tipos de sensor, base antiderrapante de borracha grossa. Cobre todo o espaço da mesa.',
                'price'       => 259.00,
                'image'       => '1555680202-c86f0e12f086',
            ],
            [
                'name'        => 'Gabinete NZXT H510 Flow',
                'description' => 'Gabinete NZXT H510 Flow Mid-Tower ATX, painel frontal perfurado para máximo fluxo de ar, vidro temperado lateral, 2 fans inclusos, suporte a placas de vídeo de até 381mm.',
                'price'       => 799.00,
                'image'       => '1617788138017-80ad40651399',
            ],
        ],

        'Redes' => [
            [
                'name'        => 'Roteador TP-Link Archer AX73',
                'description' => 'Roteador Wi-Fi 6 TP-Link Archer AX73, AX5400 dual band, 4 antenas de alto ganho, MU-MIMO 4x4, OFDMA, 1 porta WAN Gigabit + 4 LAN Gigabit. Ideal para casas com muitos dispositivos.',
                'price'       => 849.00,
                'image'       => '1544197150-b99a580bb7a8',
            ],
            [
                'name'        => 'Switch Gigabit TP-Link 8 Portas',
                'description' => 'Switch não gerenciável TP-Link TL-SG108 8 portas Gigabit 10/100/1000 Mbps, plug-and-play, tecnologia de economia de energia automática. Compacto e silencioso para escritório.',
                'price'       => 279.00,
                'image'       => '1558618666-fcd25c85cd64',
            ],
            [
                'name'        => 'Adaptador USB Wi-Fi ASUS USB-AX56',
                'description' => 'Adaptador USB Wi-Fi 6 ASUS USB-AX56, AX1800 dual band, antena externa dobrável, MU-MIMO, compatível com Windows 10/11. Adicione Wi-Fi 6 em qualquer computador via USB 3.0.',
                'price'       => 369.00,
                'image'       => '1511385348-a52b4a160dc2',
            ],
            [
                'name'        => 'Cabo de Rede Cat6 50m',
                'description' => 'Cabo de rede Ethernet Cat6 50 metros, 23AWG, blindagem UTP, velocidade até 10 Gbps / 250 MHz, conectores RJ-45 moldados. Ideal para instalações fixas em escritórios e residências.',
                'price'       => 199.00,
                'image'       => '1569770218135-bea267ed7e84',
            ],
            [
                'name'        => 'Powerline TP-Link AV2000',
                'description' => 'Kit Powerline TP-Link TL-PA9020P KIT AV2000, 2 adaptadores com tomada passante, Gigabit Ethernet, velocidade até 2000 Mbps. Leva internet cabeada a qualquer tomada da casa.',
                'price'       => 599.00,
                'image'       => '1527334919515-b8dee906a34b',
            ],
        ],
    ];

    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        foreach ($this->catalog as $categoryName => $items) {
            $category = $categories->get($categoryName);

            foreach ($items as $item) {
                Product::create([
                    'name'        => $item['name'],
                    'description' => $item['description'],
                    'price'       => $item['price'],
                    'image_url'   => $this->img($item['image']),
                    'category_id' => $category?->id,
                ]);
            }
        }
    }
}
