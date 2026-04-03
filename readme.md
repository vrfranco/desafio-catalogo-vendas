# Desafio

# Instalação

### Pré-requisitos

- [Docker](https://www.docker.com/) e [Docker Compose](https://docs.docker.com/compose/) instalados

## Screenshots

<img width="997" height="804" alt="image" src="https://github.com/user-attachments/assets/bec6b958-ce2d-4c40-b99c-3eb6ac0cc357" />


### Passos

1. Clone o repositório e acesse a pasta do projeto:

```bash
git clone <url-do-repositorio>
cd catalogo-de-produtos
```

2. Suba os containers:

```bash
docker compose up -d
```

3. Instale as dependências do backend:

```bash
docker compose exec backend composer install
```

4. Copie o arquivo de variáveis de ambiente e configure conforme necessário:

```bash
cp backend/.env.example backend/.env
docker compose exec backend php artisan key:generate
```

5. Execute as migrations:

```bash
docker compose exec backend php artisan migrate
```

6. Popule o banco com dados de teste:

```bash
docker compose exec backend php artisan db:seed
```

Após o seed, os seguintes dados estarão disponíveis:

| Campo | Valor |
|-------|-------|
| E-mail | `admin@example.com` |
| Senha | `password` |

Também serão criados 4 usuários aleatórios, 5 categorias e 20 produtos.

7. Instale as dependências do frontend:

```bash
docker compose exec frontend npm install
```

A aplicação estará disponível em:

- **Frontend:** http://localhost:5173
- **Backend (API):** http://localhost:8000

# Benchmark
