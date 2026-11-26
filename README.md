# 🏫 SASL - Sistema de Agendamento de Salas e Laboratórios

Um sistema web prático e eficiente desenvolvido para gerenciar reservas de espaços acadêmicos, garantindo que professores e alunos tenham acesso organizado às salas de aula e laboratórios. Projeto desenvolvido como parte dos requisitos do curso de Informática para Internet do IFAC.

## 🚀 Tecnologias Utilizadas

O projeto foi construído utilizando a arquitetura **MVC** (Model-View-Controller) para garantir um código limpo e organizado, com as seguintes ferramentas:

* **[Laravel](https://laravel.com/)**: Framework PHP robusto para a estruturação do back-end.
* **[Tailwind CSS](https://tailwindcss.com/)**: Framework CSS utilitário para garantir um front-end moderno, ágil e responsivo (via Laravel Breeze).
* **[MariaDB](https://mariadb.org/)**: Banco de dados relacional (gerenciado via **XAMPP**).

## ⚙️ Pré-requisitos

Você pode rodar o projeto de duas formas:
* **Opção 1 (Recomendada): Usando Docker** — Precisa apenas do [Docker Desktop](https://www.docker.com/products/docker-desktop/) e [Git](https://git-scm.com/).
* **Opção 2: Manualmente** — Precisa de PHP, Composer, Node.js/NPM, Git e [XAMPP](https://www.apachefriends.org/pt_br/index.html).

---

## 🐳 Como rodar com Docker (Recomendado)

Com o Docker, você não precisa instalar PHP, Composer, Node ou XAMPP na sua máquina. Tudo sobe automaticamente em containers!

1. **Clone o repositório e acerte a pasta:**
   ```bash
   git clone https://github.com/PedroL-Melo/SASL.git
   cd SASL
   ```

2. **Suba os containers (na primeira vez fará o build automaticamente):**
   ```bash
   docker compose up -d --build
   ```
   > 💡 *O que isso faz automaticamente:*
   > - Cria o `.env` a partir do `.env.example`.
   > - Instala todas as dependências do Composer.
   > - Gera a chave da aplicação (`APP_KEY`).
   > - Inicia o servidor Web (Nginx), o PHP-FPM, o banco MariaDB e o Vite com hot-reload!

3. **Instalação de Dependências e Configuração do Banco:**
   ```bash
   docker compose exec app composer install

   docker compose exec app php artisan key:generate

   docker compose exec app php artisan migrate --seed
   ```
   > Como os volumes do Docker mapeiam a sua máquina local (o que pode ocultar a pasta vendor gerada no
   > build), instale as dependências diretamente dentro do container da aplicação e gere a chave do projeto.

4. **Execute as migrações do banco de dados:**
   ```bash
   docker compose exec app php artisan migrate
   ```

5. **Acesse no navegador:**
   - Aplicação: [http://localhost:8000](http://localhost:8000)
   - Vite (Hot-reload de assets): [http://localhost:5173](http://localhost:5173)
   - MariaDB: disponível na porta `3307` do seu computador (caso queira conectar via DBeaver ou HeidiSQL: Host `127.0.0.1`, Porta `3307`, Usuário `root`, Senha `root`, Database `projeto_alvaro`).

6. **Contas Padrão (Seeder):**
   Ao executar `docker compose exec app php artisan migrate --seed`, o sistema cria automaticamente (de forma idempotente via `firstOrCreate`) os usuários padrão de cada cargo:

   | Cargo | E-mail | Senha | Observação |
   | :--- | :--- | :--- | :--- |
   | **Admin Principal** (`admin`) | `admin@gmail.com` | `admin` | Configurável via `ADMIN_EMAIL`, `ADMIN_PASSWORD` e `ADMIN_NAME` no `.env` |
   | **Gestor de Espaços** (`gestor_espacos`) | `gestor@ifac.edu.br` | `password` | Cadastra, edita e exclui Salas e Laboratórios |
   | **Aprovador** (`aprovador`) | `aprovador@ifac.edu.br` | `password` | Aprova ou rejeita solicitações de agendamento |
   | **Aluno** (`aluno`) | `aluno@ifac.edu.br` | `password` | Visualiza espaços e solicita agendamentos |

   > Novos usuários cadastrados pela tela de registro (`/register`) entram com o cargo **`pendente`** até serem liberados pelo **Admin Principal**.

7. **Comandos úteis no Docker:**
   - **Ver logs:** `docker compose logs -f`
   - **Comandos Artisan:** `docker compose exec app php artisan <comando>`
   - **Rodar testes (Pest):** `docker compose exec app php artisan test`
   - **Parar containers:** `docker compose down` *(os dados do MariaDB persistem no volume `mariadb_data`)*

---

## 🛠️ Como rodar o projeto manualmente (Sem Docker)

Siga o passo a passo abaixo para rodar o SASL no seu computador:

1.  **Clone o repositório:**
    ```bash
    git clone https://github.com/PedroL-Melo/SASL.git
    ```

2.  **Acesse a pasta do projeto:**
    ```bash
    cd SASL
    ```

3.  **Instale as dependências do PHP (Laravel):**
    ```bash
    composer install
    ```

4.  **Instale as dependências do Front-end (Vite/Tailwind):**
    ```bash
    npm install
    ```

5.  **Configure o ambiente:**
    * Faça uma cópia do arquivo `.env.example` e renomeie para `.env`.
    * Abra o arquivo `.env` e configure a conexão com o banco de dados do XAMPP:
        ```env
        DB_CONNECTION=mariadb
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=sasl_db  # (Lembre-se de criar este banco no phpMyAdmin)
        DB_USERNAME=root
        DB_PASSWORD=
        ```

6.  **Gere a chave de criptografia da aplicação:**
    ```bash
    php artisan key:generate
    ```

7.  **Crie as tabelas no banco de dados:**
    *Certifique-se de que o Apache e o MySQL estão rodando no painel do XAMPP.*
    ```bash
    php artisan migrate
    ```

8.  **Compile os arquivos de CSS/JavaScript (Front-end):**
    ```bash
    npm run build
    ```
    *(Para quem for desenvolver e editar o código ao vivo, utilize `npm run dev` em um terminal separado).*

9.  **Inicie o servidor local (Back-end):**
    ```bash
    php artisan serve
    ```

Acesse no seu navegador: `http://localhost:8000`

## 👥 Equipe de Desenvolvimento

Projeto desenvolvido em equipe por:
* **Pedro Lucas**
* **Aline Vitória**
* **Esther Motta**
* **Ana Letícia**
* **Vinícius Santos**
* **Giovanni Santos**
