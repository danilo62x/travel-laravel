<?php

namespace App\Support;

/**
 * Canonical mock data for the Travel agency template — mirrors travel/react
 * src/data/{mock,query,types}.ts + lib/format.ts.
 *
 * Raw values (destination/package names, prices, photos, itineraries) live
 * here; human labels render via the JS i18n bundle (booking type/status,
 * includes, amenities, itinerary tags). The resolved arrays are serialized
 * into the page (window.TV) so the Alpine stores read the same source:
 *   tv-travel  -> destinations / packages / flights / hotels / bookings / clients + filters
 *   tv-search  -> public search params (built client-side)
 *   tv-booking -> booking draft (built client-side)
 * Search/booking/metrics logic lives in JS (window.tvHelpers), ported from
 * query.ts + format.ts.
 */
class TvData
{
    /** Mock "today" anchor so the dataset stays meaningful regardless of clock. */
    public const TODAY = '2026-05-31';

    /** Offset the TODAY anchor by N days, returning a yyyy-mm-dd string. */
    private static function iso(int $offsetDays): string
    {
        $d = new \DateTime(self::TODAY.'T00:00:00');
        $d->modify(($offsetDays >= 0 ? '+' : '').$offsetDays.' days');

        return $d->format('Y-m-d');
    }

    /** Curated Unsplash sets por tema (IDs verificados): destinos/praias/pontos turísticos -> travel, avatares -> people. */
    private const IMG = [
        'travel' => ['1507525428034-b723cf961d3e', '1519046904884-53103b34b206', '1469854523086-cc02fe5d8800', '1501854140801-50d01698950b', '1530789253388-582c481c54b0', '1552733407-5d5c46c3bb3b', '1414235077428-338989a2e8c0', '1528360983277-13d401cdc186', '1460317442991-0ec209397118', '1537996194471-e657df975ab4', '1506197603052-3cc9c3a201bd', '1467269204594-9661b134dd2b'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/client|user|person|team|member|author|testi|review|avatar|profile|staff/', $s)) return 'people';
        return 'travel';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Photo URL for a gallery image (deterministic via seed + index). */
    public static function photoUrl(string $seed, int $i, int $w = 800, int $h = 600): string
    {
        $ids = self::IMG[self::imgCategory($seed)] ?? self::IMG['travel'];
        return self::unsplash($ids[self::imgHash("{$seed}-{$i}") % count($ids)], $w, $h);
    }

    // ── Destinations (10) ──────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function destinations(): array
    {
        return [
            ['id' => 1, 'slug' => 'rio-de-janeiro', 'city' => 'Rio de Janeiro', 'country' => 'Brasil', 'region' => 'nacional', 'description' => 'Praias icônicas, o Cristo Redentor e a vida vibrante da Cidade Maravilhosa entre o mar e a montanha.', 'fromPrice' => 890, 'photos' => 5, 'featured' => true],
            ['id' => 2, 'slug' => 'fernando-de-noronha', 'city' => 'Fernando de Noronha', 'country' => 'Brasil', 'region' => 'nacional', 'description' => 'Paraíso ecológico com águas cristalinas, mergulho com golfinhos e praias entre as mais belas do mundo.', 'fromPrice' => 2480, 'photos' => 5, 'featured' => true],
            ['id' => 3, 'slug' => 'paris', 'city' => 'Paris', 'country' => 'França', 'region' => 'europa', 'description' => 'A cidade-luz com a Torre Eiffel, o Louvre, cafés históricos e a melhor gastronomia da Europa.', 'fromPrice' => 4990, 'photos' => 6, 'featured' => true],
            ['id' => 4, 'slug' => 'lisboa', 'city' => 'Lisboa', 'country' => 'Portugal', 'region' => 'europa', 'description' => 'Bairros de azulejos, bondinhos amarelos, fado e mirantes com vista para o Tejo.', 'fromPrice' => 3890, 'photos' => 5, 'featured' => true],
            ['id' => 5, 'slug' => 'cancun', 'city' => 'Cancún', 'country' => 'México', 'region' => 'americas', 'description' => 'Resorts all-inclusive, o azul-turquesa do Caribe e as ruínas maias a poucos quilômetros.', 'fromPrice' => 3290, 'photos' => 5, 'featured' => true],
            ['id' => 6, 'slug' => 'nova-york', 'city' => 'Nova York', 'country' => 'Estados Unidos', 'region' => 'americas', 'description' => 'A cidade que nunca dorme: Times Square, Central Park, museus e compras na Quinta Avenida.', 'fromPrice' => 4290, 'photos' => 6, 'featured' => false],
            ['id' => 7, 'slug' => 'toquio', 'city' => 'Tóquio', 'country' => 'Japão', 'region' => 'asia', 'description' => 'O encontro entre tradição e futuro: templos milenares, tecnologia e a culinária mais premiada do mundo.', 'fromPrice' => 6890, 'photos' => 5, 'featured' => true],
            ['id' => 8, 'slug' => 'roma', 'city' => 'Roma', 'country' => 'Itália', 'region' => 'europa', 'description' => 'Coliseu, Vaticano, fontes barrocas e a dolce vita em cada esquina da Cidade Eterna.', 'fromPrice' => 4490, 'photos' => 5, 'featured' => false],
            ['id' => 9, 'slug' => 'buenos-aires', 'city' => 'Buenos Aires', 'country' => 'Argentina', 'region' => 'americas', 'description' => 'Tango, parrillas, cafés portenhos e a arquitetura elegante da Paris da América do Sul.', 'fromPrice' => 1690, 'photos' => 5, 'featured' => false],
            ['id' => 10, 'slug' => 'maldivas', 'city' => 'Maldivas', 'country' => 'Maldivas', 'region' => 'asia', 'description' => 'Bangalôs sobre a água, recifes de coral e o mais puro descanso em meio ao Oceano Índico.', 'fromPrice' => 8990, 'photos' => 6, 'featured' => true],
        ];
    }

    /**
     * Build a day-by-day itinerary array.
     *
     * @param  list<array{0:string,1:string,2:list<string>}>  $entries
     * @return list<array<string,mixed>>
     */
    private static function days(array $entries): array
    {
        $out = [];
        foreach ($entries as $i => [$title, $description, $tags]) {
            $out[] = ['day' => $i + 1, 'title' => $title, 'description' => $description, 'tags' => $tags];
        }

        return $out;
    }

    // ── Packages (12) ──────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function packages(): array
    {
        return [
            [
                'id' => 1, 'slug' => 'rio-completo-5-dias', 'title' => 'Rio de Janeiro Completo', 'destinationSlug' => 'rio-de-janeiro',
                'durationDays' => 5, 'durationNights' => 4, 'price' => 2390, 'oldPrice' => 2890, 'rating' => 4.7, 'reviews' => 312, 'photos' => 5, 'featured' => true,
                'includes' => ['flight', 'hotel', 'breakfast', 'transfer', 'tours'],
                'itinerary' => self::days([
                    ['Chegada e Copacabana', 'Transfer do aeroporto, check-in no hotel à beira-mar e tarde livre na praia de Copacabana.', ['transfer', 'leisure']],
                    ['Cristo Redentor e Santa Teresa', 'Subida ao Corcovado pelo trem e passeio pelo charmoso bairro de Santa Teresa.', ['tour', 'sightseeing']],
                    ['Pão de Açúcar e Urca', 'Bondinho do Pão de Açúcar ao pôr do sol e jantar tradicional na Urca.', ['tour', 'food']],
                    ['Praias e centro histórico', 'Manhã de praia em Ipanema e tarde no centro histórico com o Theatro Municipal.', ['leisure', 'sightseeing']],
                    ['Retorno', 'Café da manhã, manhã livre para compras e transfer de volta ao aeroporto.', ['leisure', 'transfer']],
                ]),
            ],
            [
                'id' => 2, 'slug' => 'noronha-mergulho-6-dias', 'title' => 'Noronha — Mergulho & Natureza', 'destinationSlug' => 'fernando-de-noronha',
                'durationDays' => 6, 'durationNights' => 5, 'price' => 5890, 'oldPrice' => 0, 'rating' => 4.9, 'reviews' => 188, 'photos' => 5, 'featured' => true,
                'includes' => ['flight', 'hotel', 'breakfast', 'tours', 'insurance'],
                'itinerary' => self::days([
                    ['Chegada à ilha', 'Recepção, taxa de preservação ambiental e tarde na Praia do Cachorro.', ['transfer', 'leisure']],
                    ['Ilha-tour', 'Passeio guiado pelos principais mirantes e a icônica Baía do Sancho.', ['tour', 'sightseeing']],
                    ['Mergulho com cilindro', 'Batismo de mergulho nos recifes com instrutor credenciado.', ['activity', 'sea']],
                    ['Passeio de barco', 'Navegação pela costa com banho na Baía dos Golfinhos.', ['activity', 'sea']],
                    ['Trilha e pôr do sol', 'Trilha do Atalaia e pôr do sol no Forte dos Remédios.', ['activity', 'sightseeing']],
                    ['Retorno', 'Manhã livre e voo de regresso ao continente.', ['leisure', 'transfer']],
                ]),
            ],
            [
                'id' => 3, 'slug' => 'paris-romantica-7-dias', 'title' => 'Paris Romântica', 'destinationSlug' => 'paris',
                'durationDays' => 7, 'durationNights' => 6, 'price' => 8990, 'oldPrice' => 9990, 'rating' => 4.8, 'reviews' => 421, 'photos' => 6, 'featured' => true,
                'includes' => ['flight', 'hotel', 'breakfast', 'transfer', 'tours', 'insurance'],
                'itinerary' => self::days([
                    ['Bonjour Paris', 'Transfer privativo e jantar de boas-vindas em bistrô parisiense.', ['transfer', 'food']],
                    ['Torre Eiffel e Sena', 'Visita à Torre Eiffel e cruzeiro romântico pelo rio Sena.', ['tour', 'sightseeing']],
                    ['Louvre e Tuileries', 'Manhã no Museu do Louvre e tarde nos jardins de Tuileries.', ['tour', 'culture']],
                    ['Montmartre', 'Sacré-Cœur, ateliês de arte e cafés boêmios de Montmartre.', ['tour', 'culture']],
                    ['Versalhes', 'Excursão de dia inteiro ao Palácio de Versalhes.', ['tour', 'sightseeing']],
                    ['Dia livre', 'Compras nos Champs-Élysées e tempo livre para a cidade.', ['leisure']],
                    ['Au revoir', 'Café da manhã e transfer ao aeroporto.', ['leisure', 'transfer']],
                ]),
            ],
            [
                'id' => 4, 'slug' => 'lisboa-porto-8-dias', 'title' => 'Lisboa & Porto', 'destinationSlug' => 'lisboa',
                'durationDays' => 8, 'durationNights' => 7, 'price' => 7490, 'oldPrice' => 0, 'rating' => 4.6, 'reviews' => 254, 'photos' => 5, 'featured' => false,
                'includes' => ['flight', 'hotel', 'breakfast', 'tours'],
                'itinerary' => self::days([
                    ['Chegada a Lisboa', 'Check-in e passeio noturno pelo bairro de Alfama com fado.', ['transfer', 'culture']],
                    ['Lisboa histórica', 'Torre de Belém, Mosteiro dos Jerónimos e pastéis de Belém.', ['tour', 'sightseeing']],
                    ['Sintra', 'Excursão ao Palácio da Pena e centro histórico de Sintra.', ['tour', 'sightseeing']],
                    ['Rumo ao Porto', 'Viagem de trem e tarde na Ribeira do Porto.', ['transfer', 'leisure']],
                    ['Vinhos do Douro', 'Degustação em cave de vinho do Porto e cruzeiro no Douro.', ['tour', 'food']],
                    ['Porto a pé', 'Livraria Lello, Torre dos Clérigos e ruas históricas.', ['tour', 'culture']],
                    ['Dia livre', 'Tempo livre para explorar a cidade.', ['leisure']],
                    ['Retorno', 'Transfer ao aeroporto do Porto.', ['transfer']],
                ]),
            ],
            [
                'id' => 5, 'slug' => 'cancun-all-inclusive-6-dias', 'title' => 'Cancún All-Inclusive', 'destinationSlug' => 'cancun',
                'durationDays' => 6, 'durationNights' => 5, 'price' => 5290, 'oldPrice' => 5990, 'rating' => 4.5, 'reviews' => 502, 'photos' => 5, 'featured' => true,
                'includes' => ['flight', 'hotel', 'allInclusive', 'transfer', 'insurance'],
                'itinerary' => self::days([
                    ['Bienvenido a Cancún', 'Transfer ao resort all-inclusive e tarde na praia.', ['transfer', 'leisure']],
                    ['Chichén Itzá', 'Excursão à pirâmide maia, patrimônio da humanidade.', ['tour', 'sightseeing']],
                    ['Isla Mujeres', 'Passeio de catamarã com snorkel em recifes.', ['activity', 'sea']],
                    ['Xcaret', 'Dia no parque ecológico Xcaret com show noturno.', ['activity', 'leisure']],
                    ['Dia de resort', 'Dia livre de praia e gastronomia no resort.', ['leisure']],
                    ['Retorno', 'Transfer ao aeroporto.', ['transfer']],
                ]),
            ],
            [
                'id' => 6, 'slug' => 'nova-york-essencial-6-dias', 'title' => 'Nova York Essencial', 'destinationSlug' => 'nova-york',
                'durationDays' => 6, 'durationNights' => 5, 'price' => 7890, 'oldPrice' => 0, 'rating' => 4.7, 'reviews' => 389, 'photos' => 6, 'featured' => false,
                'includes' => ['flight', 'hotel', 'transfer', 'tours'],
                'itinerary' => self::days([
                    ['Welcome to NYC', 'Transfer a Manhattan e caminhada por Times Square iluminada.', ['transfer', 'sightseeing']],
                    ['Downtown', 'Estátua da Liberdade, Wall Street e memorial do 11 de setembro.', ['tour', 'sightseeing']],
                    ['Museus e Central Park', 'MET, Central Park e arredores do Upper East Side.', ['tour', 'culture']],
                    ['Compras e Broadway', 'Quinta Avenida de dia e espetáculo na Broadway à noite.', ['leisure', 'culture']],
                    ['Brooklyn', 'Ponte do Brooklyn, DUMBO e vista do skyline.', ['tour', 'sightseeing']],
                    ['Retorno', 'Manhã livre e transfer ao aeroporto.', ['leisure', 'transfer']],
                ]),
            ],
            [
                'id' => 7, 'slug' => 'toquio-cultura-9-dias', 'title' => 'Tóquio & Kyoto', 'destinationSlug' => 'toquio',
                'durationDays' => 9, 'durationNights' => 8, 'price' => 12490, 'oldPrice' => 13990, 'rating' => 4.9, 'reviews' => 211, 'photos' => 5, 'featured' => true,
                'includes' => ['flight', 'hotel', 'breakfast', 'transfer', 'tours', 'insurance'],
                'itinerary' => self::days([
                    ['Chegada a Tóquio', 'Transfer e primeiro contato com Shinjuku à noite.', ['transfer', 'sightseeing']],
                    ['Tóquio tradicional', 'Templo Senso-ji, Asakusa e cruzeiro pelo rio Sumida.', ['tour', 'culture']],
                    ['Tóquio moderna', 'Shibuya, Harajuku e o observatório de Roppongi.', ['tour', 'sightseeing']],
                    ['Monte Fuji', 'Excursão ao Monte Fuji e lago Kawaguchi.', ['tour', 'sightseeing']],
                    ['Trem-bala a Kyoto', 'Viagem de shinkansen e tarde em Gion.', ['transfer', 'culture']],
                    ['Kyoto dos templos', 'Fushimi Inari, Kinkaku-ji e floresta de bambu de Arashiyama.', ['tour', 'culture']],
                    ['Nara', 'Excursão a Nara com o parque dos cervos e o grande Buda.', ['tour', 'sightseeing']],
                    ['Dia livre', 'Tempo livre em Kyoto para compras e gastronomia.', ['leisure', 'food']],
                    ['Retorno', 'Transfer ao aeroporto de Osaka.', ['transfer']],
                ]),
            ],
            [
                'id' => 8, 'slug' => 'roma-classica-6-dias', 'title' => 'Roma Clássica', 'destinationSlug' => 'roma',
                'durationDays' => 6, 'durationNights' => 5, 'price' => 6990, 'oldPrice' => 0, 'rating' => 4.6, 'reviews' => 277, 'photos' => 5, 'featured' => false,
                'includes' => ['flight', 'hotel', 'breakfast', 'tours'],
                'itinerary' => self::days([
                    ['Chegada a Roma', 'Check-in e passeio noturno pela Fontana di Trevi.', ['transfer', 'sightseeing']],
                    ['Roma antiga', 'Coliseu, Fórum Romano e Monte Palatino com guia.', ['tour', 'culture']],
                    ['Vaticano', 'Museus do Vaticano, Capela Sistina e Basílica de São Pedro.', ['tour', 'culture']],
                    ['Roma barroca', 'Piazza Navona, Pantheon e Praça de Espanha.', ['tour', 'sightseeing']],
                    ['Dia livre', 'Tempo livre ou opcional a Florença.', ['leisure']],
                    ['Retorno', 'Transfer ao aeroporto de Fiumicino.', ['transfer']],
                ]),
            ],
            [
                'id' => 9, 'slug' => 'buenos-aires-tango-4-dias', 'title' => 'Buenos Aires Express', 'destinationSlug' => 'buenos-aires',
                'durationDays' => 4, 'durationNights' => 3, 'price' => 1990, 'oldPrice' => 2390, 'rating' => 4.4, 'reviews' => 433, 'photos' => 5, 'featured' => false,
                'includes' => ['flight', 'hotel', 'breakfast', 'tours'],
                'itinerary' => self::days([
                    ['Chegada portenha', 'Transfer e jantar com show de tango em San Telmo.', ['transfer', 'culture']],
                    ['City tour', 'Casa Rosada, La Boca, Recoleta e Puerto Madero.', ['tour', 'sightseeing']],
                    ['Compras e cafés', 'Tarde livre na Avenida Florida e cafés portenhos.', ['leisure', 'food']],
                    ['Retorno', 'Transfer ao aeroporto.', ['transfer']],
                ]),
            ],
            [
                'id' => 10, 'slug' => 'maldivas-luxo-7-dias', 'title' => 'Maldivas — Bangalô sobre o Mar', 'destinationSlug' => 'maldivas',
                'durationDays' => 7, 'durationNights' => 6, 'price' => 18990, 'oldPrice' => 21990, 'rating' => 5.0, 'reviews' => 96, 'photos' => 6, 'featured' => true,
                'includes' => ['flight', 'hotel', 'allInclusive', 'transfer', 'insurance', 'tours'],
                'itinerary' => self::days([
                    ['Chegada ao atol', 'Transfer de hidroavião ao resort e check-in no bangalô sobre a água.', ['transfer', 'leisure']],
                    ['Snorkel na casa', 'Mergulho de snorkel no recife particular do bangalô.', ['activity', 'sea']],
                    ['Spa e descanso', 'Dia de spa e relaxamento à beira-mar.', ['leisure']],
                    ['Mergulho guiado', 'Excursão de mergulho com instrutor a recifes vizinhos.', ['activity', 'sea']],
                    ['Pôr do sol', 'Cruzeiro ao pôr do sol com avistamento de golfinhos.', ['activity', 'sea']],
                    ['Dia livre', 'Dia livre de praia, paddle e gastronomia.', ['leisure', 'food']],
                    ['Retorno', 'Hidroavião ao aeroporto de Malé.', ['transfer']],
                ]),
            ],
            [
                'id' => 11, 'slug' => 'rio-carnaval-4-dias', 'title' => 'Rio — Carnaval', 'destinationSlug' => 'rio-de-janeiro',
                'durationDays' => 4, 'durationNights' => 3, 'price' => 3490, 'oldPrice' => 3990, 'rating' => 4.5, 'reviews' => 167, 'photos' => 5, 'featured' => false,
                'includes' => ['flight', 'hotel', 'breakfast', 'tours'],
                'itinerary' => self::days([
                    ['Chegada', 'Check-in e primeira noite de blocos de rua.', ['transfer', 'leisure']],
                    ['Sambódromo', 'Desfile das escolas de samba no Sambódromo (setor reservado).', ['activity', 'culture']],
                    ['Praia e blocos', 'Dia de praia e tarde de blocos pela cidade.', ['leisure']],
                    ['Retorno', 'Transfer ao aeroporto.', ['transfer']],
                ]),
            ],
            [
                'id' => 12, 'slug' => 'cancun-familia-7-dias', 'title' => 'Cancún em Família', 'destinationSlug' => 'cancun',
                'durationDays' => 7, 'durationNights' => 6, 'price' => 6790, 'oldPrice' => 0, 'rating' => 4.6, 'reviews' => 320, 'photos' => 5, 'featured' => false,
                'includes' => ['flight', 'hotel', 'allInclusive', 'transfer', 'insurance', 'tours'],
                'itinerary' => self::days([
                    ['Chegada', 'Transfer ao resort com clube infantil.', ['transfer', 'leisure']],
                    ['Parque aquático', 'Dia no parque Xel-Há com a família.', ['activity', 'leisure']],
                    ['Cenotes', 'Passeio aos cenotes e nado em águas subterrâneas.', ['activity', 'sea']],
                    ['Tulum', 'Visita às ruínas maias de Tulum à beira-mar.', ['tour', 'sightseeing']],
                    ['Dia de resort', 'Dia livre de praia e atividades no resort.', ['leisure']],
                    ['Aventura', 'Tirolesa e veículos anfíbios na selva maia.', ['activity', 'leisure']],
                    ['Retorno', 'Transfer ao aeroporto.', ['transfer']],
                ]),
            ],
        ];
    }

    // ── Flights (16) ───────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function flights(): array
    {
        return [
            ['id' => 1, 'airline' => 'LATAM', 'airlineCode' => 'LA', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Rio de Janeiro', 'destinationCode' => 'GIG', 'departTime' => '07:10', 'arriveTime' => '08:15', 'durationMin' => 65, 'stops' => 0, 'cabin' => 'economica', 'price' => 420, 'baggage' => 'carryOn'],
            ['id' => 2, 'airline' => 'GOL', 'airlineCode' => 'G3', 'origin' => 'São Paulo', 'originCode' => 'CGH', 'destination' => 'Rio de Janeiro', 'destinationCode' => 'SDU', 'departTime' => '09:40', 'arriveTime' => '10:45', 'durationMin' => 65, 'stops' => 0, 'cabin' => 'economica', 'price' => 380, 'baggage' => 'none'],
            ['id' => 3, 'airline' => 'Azul', 'airlineCode' => 'AD', 'origin' => 'Campinas', 'originCode' => 'VCP', 'destination' => 'Recife', 'destinationCode' => 'REC', 'departTime' => '06:00', 'arriveTime' => '09:20', 'durationMin' => 200, 'stops' => 0, 'cabin' => 'economica', 'price' => 690, 'baggage' => 'checked'],
            ['id' => 4, 'airline' => 'LATAM', 'airlineCode' => 'LA', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Paris', 'destinationCode' => 'CDG', 'departTime' => '18:30', 'arriveTime' => '11:40', 'durationMin' => 700, 'stops' => 0, 'cabin' => 'economica', 'price' => 4180, 'baggage' => 'checked'],
            ['id' => 5, 'airline' => 'Air France', 'airlineCode' => 'AF', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Paris', 'destinationCode' => 'CDG', 'departTime' => '21:15', 'arriveTime' => '14:05', 'durationMin' => 710, 'stops' => 0, 'cabin' => 'executiva', 'price' => 12980, 'baggage' => 'checked'],
            ['id' => 6, 'airline' => 'TAP', 'airlineCode' => 'TP', 'origin' => 'Rio de Janeiro', 'originCode' => 'GIG', 'destination' => 'Lisboa', 'destinationCode' => 'LIS', 'departTime' => '22:00', 'arriveTime' => '11:30', 'durationMin' => 630, 'stops' => 0, 'cabin' => 'economica', 'price' => 3490, 'baggage' => 'checked'],
            ['id' => 7, 'airline' => 'TAP', 'airlineCode' => 'TP', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Lisboa', 'destinationCode' => 'LIS', 'departTime' => '23:45', 'arriveTime' => '13:20', 'durationMin' => 650, 'stops' => 1, 'cabin' => 'economica', 'price' => 2990, 'baggage' => 'carryOn'],
            ['id' => 8, 'airline' => 'Aeroméxico', 'airlineCode' => 'AM', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Cancún', 'destinationCode' => 'CUN', 'departTime' => '08:20', 'arriveTime' => '16:50', 'durationMin' => 690, 'stops' => 1, 'cabin' => 'economica', 'price' => 3120, 'baggage' => 'checked'],
            ['id' => 9, 'airline' => 'American', 'airlineCode' => 'AA', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Nova York', 'destinationCode' => 'JFK', 'departTime' => '22:30', 'arriveTime' => '06:40', 'durationMin' => 590, 'stops' => 0, 'cabin' => 'economica', 'price' => 3980, 'baggage' => 'checked'],
            ['id' => 10, 'airline' => 'United', 'airlineCode' => 'UA', 'origin' => 'Rio de Janeiro', 'originCode' => 'GIG', 'destination' => 'Nova York', 'destinationCode' => 'EWR', 'departTime' => '21:50', 'arriveTime' => '06:10', 'durationMin' => 600, 'stops' => 0, 'cabin' => 'executiva', 'price' => 11200, 'baggage' => 'checked'],
            ['id' => 11, 'airline' => 'ANA', 'airlineCode' => 'NH', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Tóquio', 'destinationCode' => 'HND', 'departTime' => '14:10', 'arriveTime' => '20:30', 'durationMin' => 1490, 'stops' => 1, 'cabin' => 'economica', 'price' => 6480, 'baggage' => 'checked'],
            ['id' => 12, 'airline' => 'Emirates', 'airlineCode' => 'EK', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Tóquio', 'destinationCode' => 'NRT', 'departTime' => '01:35', 'arriveTime' => '23:55', 'durationMin' => 1620, 'stops' => 1, 'cabin' => 'primeira', 'price' => 28900, 'baggage' => 'checked'],
            ['id' => 13, 'airline' => 'Alitalia', 'airlineCode' => 'AZ', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Roma', 'destinationCode' => 'FCO', 'departTime' => '19:00', 'arriveTime' => '12:10', 'durationMin' => 730, 'stops' => 0, 'cabin' => 'economica', 'price' => 4290, 'baggage' => 'checked'],
            ['id' => 14, 'airline' => 'Aerolíneas', 'airlineCode' => 'AR', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Buenos Aires', 'destinationCode' => 'EZE', 'departTime' => '11:20', 'arriveTime' => '14:05', 'durationMin' => 165, 'stops' => 0, 'cabin' => 'economica', 'price' => 1190, 'baggage' => 'carryOn'],
            ['id' => 15, 'airline' => 'GOL', 'airlineCode' => 'G3', 'origin' => 'Rio de Janeiro', 'originCode' => 'GIG', 'destination' => 'Buenos Aires', 'destinationCode' => 'AEP', 'departTime' => '15:40', 'arriveTime' => '18:50', 'durationMin' => 190, 'stops' => 0, 'cabin' => 'economica', 'price' => 1390, 'baggage' => 'none'],
            ['id' => 16, 'airline' => 'Qatar', 'airlineCode' => 'QR', 'origin' => 'São Paulo', 'originCode' => 'GRU', 'destination' => 'Maldivas', 'destinationCode' => 'MLE', 'departTime' => '02:10', 'arriveTime' => '05:30', 'durationMin' => 1780, 'stops' => 1, 'cabin' => 'executiva', 'price' => 19800, 'baggage' => 'checked'],
        ];
    }

    // ── Hotels (12) ────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function hotels(): array
    {
        return [
            ['id' => 1, 'slug' => 'copacabana-palace', 'name' => 'Copacabana Palace', 'destinationSlug' => 'rio-de-janeiro', 'stars' => 5, 'nightly' => 1290, 'rating' => 4.8, 'reviews' => 1820, 'amenities' => ['wifi', 'breakfast', 'pool', 'spa', 'gym', 'restaurant', 'bar', 'seaView']],
            ['id' => 2, 'slug' => 'arpoador-inn', 'name' => 'Arpoador Inn', 'destinationSlug' => 'rio-de-janeiro', 'stars' => 3, 'nightly' => 420, 'rating' => 4.3, 'reviews' => 640, 'amenities' => ['wifi', 'breakfast', 'ac', 'seaView']],
            ['id' => 3, 'slug' => 'pousada-maravilha', 'name' => 'Pousada Maravilha', 'destinationSlug' => 'fernando-de-noronha', 'stars' => 5, 'nightly' => 2980, 'rating' => 4.9, 'reviews' => 210, 'amenities' => ['wifi', 'breakfast', 'pool', 'spa', 'restaurant', 'seaView']],
            ['id' => 4, 'slug' => 'le-grand-paris', 'name' => 'Le Grand Paris', 'destinationSlug' => 'paris', 'stars' => 5, 'nightly' => 1680, 'rating' => 4.7, 'reviews' => 940, 'amenities' => ['wifi', 'breakfast', 'spa', 'gym', 'restaurant', 'bar']],
            ['id' => 5, 'slug' => 'hotel-marais', 'name' => 'Hôtel Marais', 'destinationSlug' => 'paris', 'stars' => 4, 'nightly' => 890, 'rating' => 4.5, 'reviews' => 1120, 'amenities' => ['wifi', 'breakfast', 'ac', 'bar']],
            ['id' => 6, 'slug' => 'tejo-boutique', 'name' => 'Tejo Boutique', 'destinationSlug' => 'lisboa', 'stars' => 4, 'nightly' => 720, 'rating' => 4.6, 'reviews' => 880, 'amenities' => ['wifi', 'breakfast', 'restaurant', 'bar', 'ac']],
            ['id' => 7, 'slug' => 'riviera-cancun', 'name' => 'Riviera Cancún Resort', 'destinationSlug' => 'cancun', 'stars' => 5, 'nightly' => 1480, 'rating' => 4.6, 'reviews' => 2310, 'amenities' => ['wifi', 'allInclusive', 'pool', 'spa', 'gym', 'beach', 'kidsClub', 'bar']],
            ['id' => 8, 'slug' => 'maya-beach', 'name' => 'Maya Beach Hotel', 'destinationSlug' => 'cancun', 'stars' => 4, 'nightly' => 980, 'rating' => 4.4, 'reviews' => 1430, 'amenities' => ['wifi', 'breakfast', 'pool', 'beach', 'bar']],
            ['id' => 9, 'slug' => 'manhattan-central', 'name' => 'Manhattan Central', 'destinationSlug' => 'nova-york', 'stars' => 4, 'nightly' => 1340, 'rating' => 4.3, 'reviews' => 1760, 'amenities' => ['wifi', 'gym', 'restaurant', 'bar', 'ac']],
            ['id' => 10, 'slug' => 'shinjuku-tower', 'name' => 'Shinjuku Tower Hotel', 'destinationSlug' => 'toquio', 'stars' => 5, 'nightly' => 1190, 'rating' => 4.7, 'reviews' => 980, 'amenities' => ['wifi', 'breakfast', 'spa', 'gym', 'restaurant', 'bar']],
            ['id' => 11, 'slug' => 'roma-antica', 'name' => 'Roma Antica Suites', 'destinationSlug' => 'roma', 'stars' => 4, 'nightly' => 860, 'rating' => 4.5, 'reviews' => 760, 'amenities' => ['wifi', 'breakfast', 'ac', 'bar', 'restaurant']],
            ['id' => 12, 'slug' => 'overwater-maldives', 'name' => 'Overwater Maldives', 'destinationSlug' => 'maldivas', 'stars' => 5, 'nightly' => 4200, 'rating' => 5.0, 'reviews' => 320, 'amenities' => ['wifi', 'allInclusive', 'pool', 'spa', 'beach', 'restaurant', 'bar', 'seaView']],
        ];
    }

    // ── Clients (18) ───────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function clients(): array
    {
        return [
            ['id' => 1, 'name' => 'Marina Alves', 'email' => 'marina.alves@email.com', 'phone' => '+55 11 98123-4001', 'document' => '123.456.789-01', 'country' => 'Brasil', 'tier' => 'ouro', 'trips' => 12, 'notes' => 'Cliente fidelidade. Prefere voos diretos e assento na janela.'],
            ['id' => 2, 'name' => 'Carlos Pereira', 'email' => 'carlos.pereira@email.com', 'phone' => '+55 21 99876-4002', 'document' => '234.567.890-12', 'country' => 'Brasil', 'tier' => 'prata', 'trips' => 6, 'notes' => 'Viaja sempre em família, 4 pessoas.'],
            ['id' => 3, 'name' => 'Sofía Hernández', 'email' => 'sofia.h@email.com', 'phone' => '+52 55 1234-4003', 'document' => 'G12345678', 'country' => 'México', 'tier' => 'ouro', 'trips' => 9, 'notes' => ''],
            ['id' => 4, 'name' => 'James Carter', 'email' => 'james.carter@email.com', 'phone' => '+1 212 555-4004', 'document' => 'P88231144', 'country' => 'Estados Unidos', 'tier' => 'bronze', 'trips' => 2, 'notes' => ''],
            ['id' => 5, 'name' => 'Ana Beatriz Souza', 'email' => 'ana.souza@email.com', 'phone' => '+55 31 98765-4005', 'document' => '345.678.901-23', 'country' => 'Brasil', 'tier' => 'prata', 'trips' => 5, 'notes' => 'Lua de mel reservada para Maldivas.'],
            ['id' => 6, 'name' => 'Luca Romano', 'email' => 'luca.romano@email.com', 'phone' => '+39 06 5555-4006', 'document' => 'YA1234567', 'country' => 'Itália', 'tier' => 'bronze', 'trips' => 1, 'notes' => ''],
            ['id' => 7, 'name' => 'Camila Ribeiro', 'email' => 'camila.r@email.com', 'phone' => '+55 41 99123-4007', 'document' => '456.789.012-34', 'country' => 'Brasil', 'tier' => 'ouro', 'trips' => 14, 'notes' => 'Cliente corporativa. Faturamento mensal.'],
            ['id' => 8, 'name' => 'Pedro Gonçalves', 'email' => 'pedro.g@email.com', 'phone' => '+351 21 555-4008', 'document' => 'PT9988776', 'country' => 'Portugal', 'tier' => 'prata', 'trips' => 7, 'notes' => ''],
            ['id' => 9, 'name' => 'Yuki Tanaka', 'email' => 'yuki.tanaka@email.com', 'phone' => '+81 3 5555-4009', 'document' => 'TK4455667', 'country' => 'Japão', 'tier' => 'bronze', 'trips' => 3, 'notes' => ''],
            ['id' => 10, 'name' => 'Fernanda Lima', 'email' => 'fernanda.lima@email.com', 'phone' => '+55 11 98000-4010', 'document' => '567.890.123-45', 'country' => 'Brasil', 'tier' => 'prata', 'trips' => 4, 'notes' => ''],
            ['id' => 11, 'name' => 'Diego Martínez', 'email' => 'diego.m@email.com', 'phone' => '+54 11 5555-4011', 'document' => 'AR3344556', 'country' => 'Argentina', 'tier' => 'bronze', 'trips' => 2, 'notes' => ''],
            ['id' => 12, 'name' => 'Helena Castro', 'email' => 'helena.castro@email.com', 'phone' => '+55 51 99888-4012', 'document' => '678.901.234-56', 'country' => 'Brasil', 'tier' => 'ouro', 'trips' => 11, 'notes' => 'Sempre viaja em classe executiva.'],
            ['id' => 13, 'name' => 'Tiago Fernandes', 'email' => 'tiago.f@email.com', 'phone' => '+351 22 555-4013', 'document' => 'PT1122334', 'country' => 'Portugal', 'tier' => 'bronze', 'trips' => 1, 'notes' => ''],
            ['id' => 14, 'name' => 'Beatriz Nunes', 'email' => 'beatriz.nunes@email.com', 'phone' => '+55 85 99777-4014', 'document' => '789.012.345-67', 'country' => 'Brasil', 'tier' => 'prata', 'trips' => 6, 'notes' => ''],
            ['id' => 15, 'name' => 'Robert Smith', 'email' => 'robert.smith@email.com', 'phone' => '+44 20 5555-4015', 'document' => 'UK5566778', 'country' => 'Reino Unido', 'tier' => 'bronze', 'trips' => 2, 'notes' => ''],
            ['id' => 16, 'name' => 'Larissa Mendes', 'email' => 'larissa.m@email.com', 'phone' => '+55 71 98666-4016', 'document' => '890.123.456-78', 'country' => 'Brasil', 'tier' => 'prata', 'trips' => 5, 'notes' => ''],
            ['id' => 17, 'name' => 'Mateo García', 'email' => 'mateo.garcia@email.com', 'phone' => '+34 91 555-4017', 'document' => 'ES7788990', 'country' => 'Espanha', 'tier' => 'bronze', 'trips' => 1, 'notes' => ''],
            ['id' => 18, 'name' => 'Juliana Costa', 'email' => 'juliana.costa@email.com', 'phone' => '+55 11 98555-4018', 'document' => '901.234.567-89', 'country' => 'Brasil', 'tier' => 'ouro', 'trips' => 10, 'notes' => 'Cliente preferencial. Aniversário em julho.'],
        ];
    }

    // ── Bookings (30 around TODAY) ─────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function bookings(): array
    {
        // [type, clientId, ref, title, dest, start, span, travelers, status, total, paidPct]
        $seeds = [
            ['pacote', 1, 'paris-romantica-7-dias', 'Paris Romântica', 'paris', 14, 7, 2, 'confirmada', 17980, 1],
            ['pacote', 5, 'maldivas-luxo-7-dias', 'Maldivas — Bangalô sobre o Mar', 'maldivas', 40, 7, 2, 'confirmada', 37980, 0.5],
            ['voo', 4, 'GRU-JFK', 'GRU → JFK (American)', 'nova-york', 6, 0, 1, 'confirmada', 3980, 1],
            ['hotel', 2, 'riviera-cancun', 'Riviera Cancún Resort', 'cancun', 20, 5, 4, 'pendente', 7400, 0],
            ['pacote', 7, 'toquio-cultura-9-dias', 'Tóquio & Kyoto', 'toquio', 60, 9, 1, 'confirmada', 12490, 1],
            ['pacote', 3, 'cancun-all-inclusive-6-dias', 'Cancún All-Inclusive', 'cancun', -10, 6, 2, 'concluida', 10580, 1],
            ['voo', 11, 'GRU-EZE', 'GRU → EZE (Aerolíneas)', 'buenos-aires', 3, 0, 2, 'confirmada', 2380, 1],
            ['hotel', 12, 'copacabana-palace', 'Copacabana Palace', 'rio-de-janeiro', 9, 3, 2, 'confirmada', 3870, 0.5],
            ['pacote', 8, 'lisboa-porto-8-dias', 'Lisboa & Porto', 'lisboa', 30, 8, 2, 'pendente', 14980, 0],
            ['pacote', 1, 'rio-completo-5-dias', 'Rio de Janeiro Completo', 'rio-de-janeiro', -45, 5, 2, 'concluida', 4780, 1],
            ['pacote', 6, 'roma-classica-6-dias', 'Roma Clássica', 'roma', 22, 6, 2, 'confirmada', 13980, 0.5],
            ['voo', 9, 'GRU-HND', 'GRU → HND (ANA)', 'toquio', 50, 0, 1, 'pendente', 6480, 0],
            ['hotel', 10, 'hotel-marais', 'Hôtel Marais', 'paris', 18, 4, 2, 'confirmada', 3560, 1],
            ['pacote', 14, 'noronha-mergulho-6-dias', 'Noronha — Mergulho & Natureza', 'fernando-de-noronha', 35, 6, 2, 'confirmada', 11780, 0.5],
            ['pacote', 2, 'cancun-familia-7-dias', 'Cancún em Família', 'cancun', 70, 7, 4, 'pendente', 27160, 0],
            ['voo', 15, 'GRU-CDG', 'GRU → CDG (LATAM)', 'paris', 12, 0, 2, 'confirmada', 8360, 1],
            ['hotel', 16, 'maya-beach', 'Maya Beach Hotel', 'cancun', -20, 5, 2, 'concluida', 4900, 1],
            ['pacote', 18, 'buenos-aires-tango-4-dias', 'Buenos Aires Express', 'buenos-aires', 5, 4, 2, 'confirmada', 3980, 1],
            ['pacote', 12, 'paris-romantica-7-dias', 'Paris Romântica', 'paris', -60, 7, 2, 'concluida', 17980, 1],
            ['voo', 17, 'GRU-FCO', 'GRU → FCO (Alitalia)', 'roma', 28, 0, 1, 'pendente', 4290, 0],
            ['hotel', 7, 'shinjuku-tower', 'Shinjuku Tower Hotel', 'toquio', 62, 8, 1, 'confirmada', 9520, 0.5],
            ['pacote', 13, 'rio-carnaval-4-dias', 'Rio — Carnaval', 'rio-de-janeiro', 250, 4, 2, 'confirmada', 6980, 0.5],
            ['voo', 5, 'GRU-MLE', 'GRU → MLE (Qatar)', 'maldivas', 40, 0, 2, 'confirmada', 39600, 1],
            ['hotel', 3, 'roma-antica', 'Roma Antica Suites', 'roma', -5, 5, 2, 'concluida', 4300, 1],
            ['pacote', 4, 'nova-york-essencial-6-dias', 'Nova York Essencial', 'nova-york', 16, 6, 1, 'cancelada', 7890, 0],
            ['pacote', 10, 'rio-completo-5-dias', 'Rio de Janeiro Completo', 'rio-de-janeiro', 8, 5, 3, 'confirmada', 7170, 0.5],
            ['hotel', 11, 'arpoador-inn', 'Arpoador Inn', 'rio-de-janeiro', 4, 3, 2, 'pendente', 1260, 0],
            ['voo', 8, 'GIG-LIS', 'GIG → LIS (TAP)', 'lisboa', 31, 0, 2, 'confirmada', 6980, 1],
            ['pacote', 1, 'cancun-all-inclusive-6-dias', 'Cancún All-Inclusive', 'cancun', -90, 6, 2, 'concluida', 10580, 1],
            ['hotel', 18, 'overwater-maldives', 'Overwater Maldives', 'maldivas', 45, 6, 2, 'pendente', 25200, 0],
        ];

        $out = [];
        foreach ($seeds as $i => $s) {
            [$type, $clientId, $ref, $title, $dest, $start, $span, $travelers, $status, $total, $paidPct] = $s;
            $id = 2001 + $i;
            $out[] = [
                'id' => $id,
                'code' => 'TV-'.$id,
                'type' => $type,
                'clientId' => $clientId,
                'refSlug' => $ref,
                'title' => $title,
                'destinationSlug' => $dest,
                'startDate' => self::iso($start),
                'endDate' => self::iso($start + ($span ?: 1)),
                'travelers' => $travelers,
                'status' => $status,
                'total' => $total,
                'paid' => (int) round($total * $paidPct),
                'createdAt' => self::iso($start - 30),
            ];
        }

        return $out;
    }

    // ── Dashboard period series (last 6 months) ────────────────────────────

    /** @return array<string,mixed> */
    public static function revenueSeries(): array
    {
        return [
            'categories' => ['Dez', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai'],
            'bookings' => [38, 42, 51, 47, 63, 58],
            'revenue' => [312000, 348000, 421000, 389000, 502000, 476000],
        ];
    }
}
