PT/EN


💻 Sistema de autenticação e gerenciamento de posts com Laravel

Desenvolvi uma aplicação utilizando Laravel focada em autenticação, controle de acesso e boas práticas de arquitetura.

🔐 O sistema possui autenticação com validação de login e senha, redirecionamento de rotas de acordo com o perfil do usuário (Admin ou User) e proteção de rotas via middleware personalizado.

⚙️ A autorização foi implementada com Gates, permitindo que apenas administradores possam excluir posts.
A lógica de negócio foi organizada em Services, garantindo um código mais limpo, desacoplado e fácil de manter (utilizando o padrão Dependency Injection).

🌐 Também implementei o Route Fallback para lidar com rotas inexistentes e uma estrutura de layout compartilhado com Blade Templates (@extends main_layouts).

🧰 Principais tecnologias e conceitos utilizados:
Laravel 11
PHP 8.4
Middleware personalizado
Gates (autorização)
Services e Injeção de Dependência
Blade Templates
Controle de rotas e Fallback

1. Clone o repositório:

```bash
git clone https://github.com/Joaovitourr/Laravel_Auth.git
cd Laravel_Auth

/// EN 




💻 Authentication and Post Management System built with Laravel

I developed a Laravel application focused on authentication, access control, and clean architecture principles.

🔐 The system includes user login and password validation, route redirection based on user roles (Admin and User), and protected routes using a custom middleware.

⚙️ Authorization is managed using Gates, allowing only administrators to delete posts.
Business logic is organized in Service classes, following the Dependency Injection pattern for cleaner and more maintainable code.

🌐 A Route Fallback was implemented to handle non-existent routes, and the layout structure was created with Blade Templates (@extends main_layouts).

🧰 Main technologies and concepts used:

Laravel 11
PHP 8.4
Custom Middleware
Gates (Authorization)
Services & Dependency Injection
Blade Templates
Route Control & Fallback Handling



1. Clone:

```bash
git clone https://github.com/Joaovitourr/Laravel_Auth.git
cd Laravel_Auth
