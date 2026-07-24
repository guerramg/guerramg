# Raphael Guerra

<p align="center">
  <img src="banner.svg" alt="Banner"/>
</p>

<h1 align="center">👋 Hi, I'm Raphael Guerra</h1>
<h3 align="center">Founder & Lead Developer @ i9 Soluções Inteligentes</h3>

<p align="center"><i>Turning Ideas into Intelligent Solutions.</i></p>

---

## 🌎 Languages

- 🇧🇷 Português
- 🇺🇸 English
- 🇪🇸 Español

---

## 🇧🇷 Sobre

Gerente de TI, Desenvolvedor Full Stack e Mobile, especialista em infraestrutura, IA e automações. Fundador da **i9 Soluções Inteligentes**, entregando soluções sob medida para empresas.

### 💼 Especialidades

- Backend (PHP, Python, Java, Node.js)
- Flutter
- Laravel, Django, FastAPI
- APIs REST
- IA (OpenAI, Claude)
- n8n, Evolution API, Baileys
- Docker, Linux, Nginx, Apache
- MySQL, PostgreSQL, SQL Server e MongoDB

### 📊 GitHub

![Stats](https://github-readme-stats.vercel.app/api?username=guerramg&show_icons=true&theme=tokyonight)

![Top Langs](https://github-readme-stats.vercel.app/api/top-langs/?username=guerramg&layout=compact&theme=tokyonight)

---

## 🇺🇸 About

IT Manager, Full Stack & Mobile Developer focused on intelligent software, infrastructure, AI and automation.

---

## 🇪🇸 Acerca de

Gerente de TI y Desarrollador Full Stack & Mobile especializado en infraestructura, IA y automatización.

---

## 📫 Contact

- 🌐 https://i9ja.com.br
- 💼 https://linkedin.com/in/raphael-guerra-dev
- 📧 raphael@i9ja.com.br
- 🐙 https://github.com/guerramg

> Passionate about backend development, investments, motorcycles and traveling.

---

## 🐳 Docker PHP 8.3

Este repositório agora inclui um ambiente Docker para rodar o projeto localmente e também publicar em uma VPS/CyberPanel com PHP 8.3.

### Requisitos

- Docker
- Docker Compose v2

### Rodar localmente

```bash
cp .env.example .env
docker compose up -d --build
```

Acesse:

- Aplicação: http://localhost:8080
- Healthcheck: http://localhost:8080/health.php

### Usar a imagem local do template PHP

Se você já tem uma imagem local de template PHP, informe o nome dela no `.env`:

```env
PHP_BASE_IMAGE=nome-da-sua-imagem-template:tag
```

Depois reconstrua:

```bash
docker compose build --no-cache
docker compose up -d
```

Por padrão, o build usa `php:8.3-apache`.

### Deploy na VPS/CyberPanel

1. Envie os arquivos para a VPS.
2. Copie o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```

3. Ajuste `APP_PORT` no `.env` para uma porta interna livre, por exemplo `8080`.
4. Suba o container:

   ```bash
   docker compose up -d --build
   ```

5. No CyberPanel, configure o domínio/subdomínio como proxy reverso apontando para:

   ```text
   http://127.0.0.1:8080
   ```

> Caso mude `APP_PORT`, use a mesma porta na configuração do proxy reverso.
