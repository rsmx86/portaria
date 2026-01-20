# 📦 Sistema de Controle de Custódia - Pockets

![Status do Projeto](https://img.shields.io/badge/Status-Em%20Produ%C3%A7%C3%A3o-success)
![PHP](https://img.shields.io/badge/PHP-8.x-blue)
![MySQL](https://img.shields.io/badge/MySQL-DB-orange)

Uma solução prática e eficiente desenvolvida para gerenciar a retirada e devolução de coletores de dados (Pockets) em ambiente corporativo. O sistema garante a rastreabilidade dos ativos, controle de turnos e segurança no processo de custódia.

## 🚀 Funcionalidades

- **Login Inteligente**: Reconhecimento de sessão para evitar registros duplicados no mesmo turno.
- **Rastreabilidade Total**: Registro de entrada, saída, início e fim de intervalo (almoço).
- **Segurança Administrativa**: Travas de segurança para saídas antecipadas ou retornos de intervalo fora do padrão, exigindo senha master.
- **Assinatura Digital**: Geração de hash SHA-256 único para cada movimentação, garantindo a integridade dos dados.
- **Relatórios Administrativos**: 
  - Filtros por data, usuário, ID do pocket e horário.
  - Identificação visual de exceções (Saída Antecipada `(ANT)` e intervalos curtos).
  - Exportação de dados para Excel (CSV).
  - Layout otimizado para impressão de protocolos físicos.

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.x
- **Banco de Dados:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Design Responsivo e Print-friendly)
- **Versionamento:** Git

## 📋 Pré-requisitos

- Servidor Web (XAMPP, WAMP, Apache ou Nginx)
- PHP >= 7.4
- MySQL

## 🔧 Instalação

1. Clone o repositório:
   ```bash
   git clone [https://github.com/rsmx86/portaria.git](https://github.com/rsmx86/portaria.git)