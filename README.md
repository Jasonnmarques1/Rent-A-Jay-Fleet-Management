# 🚀 RENT-A-JAY - Fleet Management System

![Status](https://img.shields.io/badge/Status-Completo-brightgreen)
![Tech](https://img.shields.io/badge/Stack-PHP%20%7C%20MySQL%20%7C%20C%23-blue)

**RENT-A-JAY** é uma solução Full-Stack para gestão de frotas automóveis, combinando um painel administrativo web com um simulador de telemetria GPS em tempo real.

---

## 🛠️ Tecnologias e Arquitetura

O sistema foi desenhado para demonstrar a integração entre diferentes ecossistemas de programação:

* **Web (Frontend/Backend):** PHP Nativo, HTML5, CSS3 (Design Moderno/Glassmorphism).
* **Base de Dados:** MySQL (Relacional) com triggers e chaves estrangeiras.
* **Integração 3D/Mapas:** Leaflet.js para rastreio geográfico.
* **Automação/Robótica:** Aplicação Console em C# (.NET) que simula o envio de coordenadas GPS via socket/base de dados.



---

## 🖥️ Funcionalidades Principais

### 1. Dashboard Inteligente
* Visualização de KPIs (Veículos ativos, em manutenção e disponíveis).
* Gráficos dinâmicos com **Chart.js** para análise de estado da frota.

### 2. Rastreio 3D em Tempo Real
* Mapa interativo que exibe a posição exata de cada veículo.
* **Modo Tático 3D** com filtros neon para visualização noturna.
* HUD (Heads-Up Display) com coordenadas e telemetria live.

### 3. Gestão Administrativa (RBAC)
* **Admin:** Controlo total (CRUD) sobre veículos, motoristas e gestão de utilizadores.
* **Visitante (Turista):** Acesso apenas de leitura para demonstração segura do sistema.

### 4. Relatórios Profissionais
* Geração de relatórios automáticos em **PDF** (via FPDF) com o inventário atualizado da frota.

---

## 🤖 Simulador GPS (C#)

O componente C# funciona como um "robô" de telemetria. Ele:
1. Conecta-se à base de dados MySQL.
2. Identifica veículos com o status `em_uso`.
3. Calcula movimentos aleatórios baseados em coordenadas reais de Lisboa.
4. Atualiza o sistema a cada 2 segundos, permitindo o efeito de movimento no mapa web.

---

## 🚀 Como Executar o Projeto

1.  **Base de Dados:**
    * Importe o ficheiro `rent_a_jay.sql` no seu MySQL Workbench ou phpMyAdmin.
2.  **Configuração Web:**
    * Coloque a pasta `website` no seu servidor local (XAMPP/WAMP).
    * Ajuste as credenciais em `db.php`.
3.  **Simulador:**
    * Abra o projeto na pasta `simulador` com o Visual Studio.
    * Execute (F5) para iniciar a transmissão de dados GPS.

---


📫 **Contacto:** 
https://jasonportfolioweb.netlify.app/
https://www.linkedin.com/in/jason-marques-194ab0216/
