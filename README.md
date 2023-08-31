## SGP-API

Este guia irá ajudá-lo a configurar o ambiente necessário para executar a API do Sistema de Gerenciamento de Projetos e Tarefas em ambiente local.

### Pré-requisitos

1. **PHP 7.3 ou superior:** Certifique-se de ter o PHP instalado em seu sistema. Você pode verificar sua versão do PHP usando o comando `php -v`.

2. **Composer:** O Composer é uma ferramenta de gerenciamento de pacotes para PHP. Ele é usado para instalar as dependências do projeto. Você pode baixar o Composer em [getcomposer.org](https://getcomposer.org/download/).

3. **Banco de Dados:** MySQL 8* em ambiente local (xampp | laragon | phpserver)

### Clonando o Repositório

Clone o repositório utilizando o seguinte comando:

```sh
git clone -b master git@10.11.62.153:sites-proderj/sgp-api.git
```

### Instalando Dependências

Navegue até o diretório criado e execute: 

```sh
composer install
```


### Configurando o Ambiente

Após a instalação das dependências, crie um arquivo `.env` ou renomeie o `.env.example` contido na raiz do projeto com a seguinte configuração:

```env
APP_NAME=SGP-API
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/sgp-api/
APP_TIMEZONE=UTC

LOG_CHANNEL=stack
LOG_SLACK_WEBHOOK_URL=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE= //nome da base local criada 
DB_USERNAME= //user definido
DB_PASSWORD= //senha se houver

CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

### Rodar as migrations

Vá até o diretório raiz do projeto e execute:

```sh
php artisan migrate
```

### Crie sua Chave JWT para assinar sua autenticação

```sh
php artisan jwt:secret
```
## Rodar locahost 
Vá até o diretório raiz do projeto e execute:

### sem SSL
```sh
php -S localhost:8000
```
### Com SSL

Instale o [symfony-cli](https://symfony.com/download)

```sh
symfony server:ca:install
```
rode localhost

```sh
symfony server
```

### Próximo passo (em desenvolvimento)
1. criação das migrations (ok)
2. criação dos relacionamentos entre as entidades usando as migrations inserindo as chaves e indices nas tabelas


