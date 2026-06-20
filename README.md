# Jota Imóveis

Sistema de aluguel de apartamentos em Ciudad del Este, preparado para PHP 8+ e MySQL/MariaDB.

## Requisitos

- PHP 8 ou superior com extensão PDO MySQL
- MySQL 5.7+/MariaDB 10.4+
- Apache ou Nginx
- XAMPP para desenvolvimento local, se desejado

## Configuração local com XAMPP

1. Coloque o projeto dentro da pasta `htdocs` do XAMPP.
2. Copie `php/config.example.php` para `php/config.php`.
3. Ajuste em `php/config.php`:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `DB_CHARSET`
   - `BASE_URL`
4. Inicie Apache e MySQL no painel do XAMPP.
5. Abra o phpMyAdmin e importe `database/banco.sql`.
6. Acesse o projeto pela URL configurada em `BASE_URL`.

O arquivo `database/banco.sql` cria automaticamente o banco `jota_imoveis`, suas tabelas e os dados iniciais.

## Login temporário

- Acesse `login.php` pelo navegador (por exemplo, `http://localhost/Imoveis%20jota/login.php`).
- Usuário: `admin`
- Senha: `Trocar@123`

A senha está armazenada no banco apenas como hash bcrypt compatível com `password_verify()`.
O arquivo `admin.php` é protegido por sessão e redireciona visitantes não autenticados para a tela de login.

**Troque a senha temporária antes de publicar ou entregar o sistema ao cliente.**

## Gestão de imóveis

Após entrar no painel, acesse **Imóveis** no menu lateral:

- Use **Cadastrar imóvel** para preencher os dados e enviar a imagem principal e fotos adicionais.
- Use o ícone de lápis na listagem para editar. Se nenhuma nova imagem principal for enviada, a imagem atual será mantida.
- Use o ícone de lixeira para excluir. A confirmação remove o imóvel, suas fotos adicionais no banco e os arquivos locais existentes.
- Na edição, cada foto adicional pode ser excluída individualmente.

Os uploads aceitam JPG, PNG e WEBP com até 5 MB por arquivo e são gravados em `uploads/imoveis/`. Na hospedagem, essa pasta precisa ter permissão de escrita para o usuário do servidor web.


## Estrutura de pastas

- index.php, login.php e admin.php: entradas principais do sistema.
- php/: conexão, autenticação, CSRF, traduções e funções auxiliares.
- assets/css/style.css: estilos do site público, login e painel.
- assets/js/script.js: interações do site e do painel.
- assets/images/: imagens estáticas do projeto.
- assets/icons/: ícones e favicon locais.
- database/banco.sql: estrutura e dados iniciais do MySQL/MariaDB.
- uploads/imoveis/: imagens enviadas pelo CRUD de imóveis.
- uploads/site/: imagem configurável da página inicial.
- lang/: dicionários de português e espanhol.

O arquivo php/config.php contém credenciais locais e não deve ser enviado ao GitHub. Use php/config.example.php como modelo.
## Produção

Na Oracle Cloud, crie `php/config.php` com as credenciais reais e ajuste `BASE_URL` para o domínio HTTPS. Nunca versione esse arquivo.

## Estado atual

O banco, a conexão PDO e o login administrativo por sessão estão preparados. O Dashboard e a área administrativa de Imóveis já usam o banco, incluindo filtros, cadastro, edição, exclusão e uploads. As demais abas administrativas e o catálogo público ainda usam dados locais/`localStorage`; a migração dessas áreas será feita nas próximas etapas.
