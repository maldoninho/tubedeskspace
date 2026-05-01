# TubeDeskSpace

Plataforma modular de criação de conteúdo construída em PHP 8.1+ puro com arquitetura Clean Architecture + PSR-4.

## Requisitos
- PHP 8.1 ou superior
- MySQL 5.7+ ou MariaDB 10.3+
- Apache 2.4+ com mod_rewrite OU Nginx
- Composer 2.x

## Instalação

```bash
# 1. Instalar dependências
composer install

# 2. Configurar ambiente
cp .env.example .env
php bin/console key:generate

# 3. Criar banco e rodar migrations
php bin/console db:create
php bin/console migrate

# 4. Criar admin
php bin/console user:create-admin

# 5. Subir servidor local
composer serve
```

Acesse: http://localhost:8000

## Arquitetura

- `public/` — DocumentRoot (único ponto exposto)
- `src/` — código da aplicação (PSR-4: `TubeDeskSpace\`)
  - `Core/` — bootstrap, container, router
  - `Http/` — controllers, middleware, requests
  - `Domain/` — entidades e regras de negócio
  - `Infrastructure/` — persistência, segurança, templates
  - `Support/` — helpers, config, logger
- `modules/` — módulos plugáveis (YouTube, Instagram, etc.)
- `resources/` — views e traduções
- `database/` — migrations e seeders
- `storage/` — logs, cache, sessions (fora do webroot)
- `config/` — configurações por ambiente
- `bin/` — scripts CLI

## Segurança
- Argon2id + pepper para senhas
- AES-256-GCM para dados sensíveis
- CSRF double-submit + rate limiting
- Session fingerprint e regeneração
- CSP restritiva + security headers
- DocumentRoot isolado em `public/`
