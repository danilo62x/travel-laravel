# Viagens / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Agência de viagens online em Laravel 11 + Tailwind: site público (busca de voos/hotéis/pacotes, destinos, detalhe com itinerário, minhas viagens, checkout com voucher) e área da agência com dashboard (reservas, receita, destinos), reservas, pacotes, clientes e financeiro. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Busca de voos, hotéis e pacotes com filtros
- Pacote com itinerário dia-a-dia + checkout/voucher
- Minhas viagens (próximas/passadas)
- Dashboard: reservas, receita, destinos populares
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Buscar: Voos, hotéis e pacotes
- Pacote: Itinerário e reserva
- Minhas viagens: Próximas e passadas
- Dashboard: Reservas e destinos

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `agente@viagens.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/travel-react
- Vue 3: https://github.com/danilo62x/travel-vue3
- Angular 19: https://github.com/danilo62x/travel-angular
- HTML estático: https://github.com/danilo62x/travel-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
