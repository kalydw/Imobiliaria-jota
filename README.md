# Jota Imóveis (Node.js)

Site e painel administrativo da Jota Imóveis — aluguel de apartamentos em Ciudad del Este.
Reescrito em **Node.js (Express + EJS + SQLite)**. O visual (HTML/CSS) é o mesmo do site original.

## Stack
- **Express** — rotas e servidor HTTP
- **EJS** — templates renderizados no servidor
- **better-sqlite3** — banco SQLite (arquivo único, criado e populado no primeiro start)
- **express-session** (+ store SQLite) — sessão do admin
- **bcryptjs** — hash de senha
- **multer** — upload de imagens

## Requisitos
- Node.js 18+ (testado em 20 e 24)
- Em Linux, build tools para o better-sqlite3 (`g++ make python3`) — só se não houver binário pré-compilado.

## Rodar localmente
```bash
npm install
npm start          # http://localhost:8787
# desenvolvimento (reinicia ao salvar):
npm run dev
```
O banco é criado automaticamente em `data/jota.db` e populado com dados iniciais
(imóveis, clientes, contatos, configurações) na primeira execução.

### Login do painel
- URL: `/login`
- Usuário: `admin`
- Senha: `Trocar@123`  ← **troque após publicar** (veja `SEED_ADMIN_PASSWORD`).

## Variáveis de ambiente
| Variável | Padrão | Descrição |
|---|---|---|
| `PORT` | `8787` | Porta HTTP |
| `HOST` | `0.0.0.0` | Interface de escuta |
| `BASE_URL` | (deriva do request) | URL pública (canonical/og e links absolutos) |
| `SESSION_SECRET` | inseguro | **Defina** um segredo aleatório em produção |
| `DB_PATH` | `data/jota.db` | Caminho do SQLite |
| `SEED_ADMIN_PASSWORD` | `Trocar@123` | Senha do admin no 1º seed |
| `NODE_ENV` | `production` | Ambiente |

## Estrutura
```
server.js              entrypoint
src/
  app.js               configuração do Express
  config.js            configurações/env
  db.js                SQLite: schema + seed (migrados do antigo banco.sql)
  repo.js              consultas (público e admin)
  helpers.js           formatação, slugs, vídeos, datas
  i18n.js              dicionários pt/es
  middleware.js        locale, locals (helpers das views), CSRF, flash, auth
  upload.js            uploads (multer) e remoção de imagens
  routes/
    public.js          home, catálogo, imóvel, regiões, sobre, links, contato, link curto
    auth.js            login/logout
    admin.js           dashboard + CRUD (imóveis, clientes, contatos, configurações)
views/                 templates EJS (partials + páginas + admin/)
locales/               pt.json, es.json
assets/                CSS/JS/imagens (reaproveitados do site original)
uploads/               imagens enviadas (imóveis e hero da home)
data/                  banco SQLite (gerado; ignorado no git)
deploy/                systemd + script de setup para Ubuntu/VPS
```

## Deploy (Ubuntu 24 + Nginx Proxy Manager)
A app roda em HTTP na porta `8787`; o NPM faz domínio/HTTPS na frente.
```bash
sudo bash deploy/setup-ubuntu.sh
```
Depois siga os passos impressos (definir `SESSION_SECRET`/`BASE_URL`, subir o serviço,
criar o Proxy Host no NPM, liberar firewall, trocar a senha admin).

Arquitetura: **Internet → Nginx Proxy Manager (HTTPS) → Node :8787 → SQLite**.

## Observações
- Os arquivos `.php` da versão antiga continuam no repositório, mas **não são usados**
  pela aplicação Node (podem ser removidos com segurança).
- CSRF protege todos os formulários (inclusive o de contato público), as senhas usam
  bcrypt e os uploads validam extensão/MIME e tamanho (até 5 MB).
