# 🎬 CAF — Painel de Opiniões sobre Filmes

**Última atualização:** 24 de novembro de 2024

<!-- Se tiverem um GIF ou print do projeto, coloquem aqui:
<div style="display: flex; justify-content: center; align-items: center;">
    <img src="./css/img/demo.gif" alt="Demonstração do projeto CAF" width="800" />
</div>
-->

## 📌 Sobre o projeto

O projeto **CAF** é uma aplicação web sobre o universo dos filmes: o usuário cria uma conta, faz login, busca filmes em uma **API externa**, e pode **favoritar**, **comentar** e **dar nota** para cada um deles, montando o seu próprio painel de opiniões.

Ele foi desenvolvido em **trio** como trabalho da matéria de **JavaScript** na faculdade. Como já estávamos começando a nos familiarizar com o **PHP** em outro projeto, decidimos usá-lo também aqui, para cuidar do login, das sessões e do armazenamento dos dados. Ou seja: a matéria era de JavaScript, e é nele que está a maior parte da lógica da interface (consumo da API, criação dos cards na tela e comunicação com o servidor), enquanto o PHP entra como apoio no back-end.

Assim como nosso projeto anterior, esta aplicação **precisa de um servidor para funcionar**, então ela é executada localmente com o **XAMPP**, utilizando o **Apache** para interpretar os arquivos PHP.

A aplicação possui as seguintes funcionalidades:

- **Login:** tela inicial onde o usuário informa e-mail e senha, que são validados no servidor com PHP. Em caso de erro, uma mensagem é exibida na própria tela. Ao entrar, uma **sessão PHP** é iniciada.
- **Cadastro de usuários:** formulário para criar uma nova conta, com os dados armazenados em um arquivo **JSON**.
- **Recomendados:** página que carrega automaticamente os filmes **populares** do momento, com pôster, título e sinopse, consumindo a [TMDB API](https://developer.themoviedb.org/docs).
- **Ver filmes:** campo de busca por nome de filme. Cada resultado mostra pôster, título, data de lançamento e sinopse, além dos botões **Comentar**, **Avaliar** (nota de 1 a 10) e **Favoritar**.
- **Comentários e notas:** lista de todos os filmes que o usuário comentou ou avaliou, com a opção de **excluir**.
- **Favoritos:** lista dos filmes favoritados, com a opção de **remover**.
- **Perfil:** página com formulário de dados pessoais (apenas a interface).
- **Sugestão:** formulário para enviar sugestões de melhoria (apenas a interface).
- **Sair:** encerra a sessão e volta para a tela de login.

### 🔄 Como funciona

Aqui o **JavaScript** é quem comanda a interface: ele faz as requisições com `fetch` e `async/await` e monta a tela dinamicamente. Para não expor a chave da [TMDB API](https://developer.themoviedb.org/docs) no navegador, as consultas passam por um pequeno **proxy em PHP** (`php/tmdb.php`), que lê a chave do arquivo `.env` no servidor, consulta a TMDB e devolve a resposta ao JS:

1. **Busca e recomendados:** o JS chama o `tmdb.php` (ações `popular` e `search`), que consulta a TMDB, e monta os cards dinamicamente com `createElement`, sem recarregar a página.
2. **Favoritar, comentar e avaliar:** ao clicar nos botões, o JS envia uma requisição `POST` com corpo em **JSON** para o `save_movie_data.php`. O PHP identifica o usuário pela **sessão**, lê o `filmes.json`, atualiza os dados daquele usuário e salva o arquivo.
3. **Listagens (Favoritos e Comentários e notas):** o JS pede ao `get_movie_data.php` os dados salvos do usuário logado e, para cada ID de filme, consulta o `tmdb.php` (ação `details`) para buscar título e pôster e exibir na tela.
4. **Exclusão:** os botões "Excluir" chamam `delete_comment.php` e `delete_favorite.php`, que removem o item do JSON, e o JS remove o card da tela.

### 🗂️ Estrutura do projeto

```
caf/
├── index.php                # Tela de login (valida e-mail/senha e inicia a sessão)
├── .env                     # Chave da TMDB API (ignorado pelo Git, você cria)
├── .env.example             # Modelo do arquivo .env
├── .htaccess                # Bloqueia o acesso ao .env pelo navegador
├── dados/                   # "Banco de dados" (arquivos JSON, ignorados pelo Git)
│   ├── usuarios.json        # Usuários cadastrados
│   └── filmes.json          # Favoritos, comentários e notas de cada usuário
├── html/                    # Páginas do painel
│   ├── recomendados.html    # Filmes populares (TMDB)
│   ├── verFilmes.html       # Busca de filmes + comentar/avaliar/favoritar
│   ├── comentario.php       # Comentários e notas do usuário
│   ├── favoritos.php        # Filmes favoritos do usuário
│   ├── perfil.html          # Perfil do usuário
│   └── melhorias.html       # Sugestões de melhoria
├── js/
│   └── API.js               # Consumo da TMDB API e chamadas ao servidor
├── css/
│   ├── styles.css           # Estilo do login e cadastro
│   ├── home.css             # Estilo geral do painel
│   ├── secoes.css           # Estilo das seções (cards, perfil, sugestões)
│   └── img/                 # Imagens do projeto
└── php/                     # Lógica do servidor
    ├── env.php              # Leitor do arquivo .env
    ├── tmdb.php             # Proxy da TMDB API (usa a chave do .env)
    ├── crud.php             # Cadastro de usuário
    ├── save_movie_data.php  # Salva favorito, comentário ou nota
    ├── get_movie_data.php   # Retorna os dados salvos do usuário logado
    ├── delete_comment.php   # Exclui comentário e nota de um filme
    ├── delete_favorite.php  # Remove um filme dos favoritos
    └── logout.php           # Encerra a sessão
```

## 🛠️ Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript (Fetch API, `async/await`, manipulação do DOM)
- PHP (sessões)
- JSON (armazenamento dos dados)
- Arquivo `.env` (variáveis de ambiente)
- [TMDB API](https://developer.themoviedb.org/docs) (The Movie Database)
- XAMPP (Apache)

## 📚 O que aprendemos

- **JavaScript assíncrono:** uso de `fetch`, `Promises` e `async/await` para consumir uma API e atualizar a página sem recarregá-la.
- **Manipulação do DOM:** criação dinâmica de elementos (`createElement`, `appendChild`, `innerHTML`) para montar os cards de filmes, favoritos e comentários.
- **Consumo de API externa:** leitura da documentação da TMDB, uso de parâmetros de busca (`query`, `language`) e tratamento da resposta em JSON.
- **Comunicação entre front-end e back-end:** envio de dados em JSON via `POST` do JavaScript para o PHP, que lê o corpo da requisição com `php://input`.
- **Variáveis de ambiente e segurança de chaves:** uso de um arquivo `.env` ignorado pelo Git e de um proxy em PHP para não expor a chave da API no front-end.
- **Sessões em PHP:** uso de `session_start`, `$_SESSION`, `session_destroy` e proteção de páginas para usuários não logados.
- **Manipulação de arquivos JSON:** uso de `file_get_contents`, `file_put_contents`, `json_encode` e `json_decode` para armazenar dados por usuário sem banco de dados.
- **Formulários:** envio de dados com `POST` e leitura dos valores no servidor com `$_POST`.
- **Ambiente de desenvolvimento local:** configuração e uso do XAMPP e do servidor Apache.
- **HTML e CSS:** construção de um painel com menu lateral, cards e formulários estilizados.
- **Trabalho em equipe:** projeto desenvolvido em trio, com divisão de tarefas e uso de Git/GitHub.

## 🚀 Como executar o projeto

### ✅ Pré-requisitos

- [XAMPP](https://www.apachefriends.org/pt_br/index.html) instalado (inclui o Apache e o PHP).
- Conexão com a internet (necessária para buscar os filmes na TMDB API).
- Um navegador atualizado (Chrome, Edge, Firefox etc.).

### 📥 Passo a passo

**1. Baixe o projeto**

Clone o repositório com o Git:

```bash
git clone https://github.com/Fernando-Ssousa/caf.git
```

Ou clique em **Code → Download ZIP** no GitHub e extraia o arquivo.

> 💡 Confira o nome da pasta final (neste guia usamos **`caf`**), pois ele fará parte do endereço de acesso.

**2. Copie a pasta para o `htdocs` do XAMPP**

Mova a pasta `caf` para dentro do diretório `htdocs` do XAMPP:

| Sistema | Caminho padrão |
|---|---|
| Windows | `C:\xampp\htdocs\caf` |
| Linux | `/opt/lampp/htdocs/caf` |
| macOS | `/Applications/XAMPP/htdocs/caf` |

**3. Inicie o Apache pelo painel de controle**

1. Abra o **XAMPP Control Panel**.
2. Clique em **Start** ao lado de **Apache**.
3. Aguarde o nome do módulo ficar com fundo **verde**.

> Não é necessário iniciar o MySQL, pois o projeto não utiliza banco de dados.

**4. Verifique os arquivos de dados**

O projeto guarda as informações nos arquivos `dados/usuarios.json` e `dados/filmes.json`. Como ambos estão no `.gitignore` (para não subir dados pessoais), eles **podem não existir** se você clonou o repositório.

Se a pasta `dados` ou os arquivos não existirem, crie-os:

1. Crie a pasta `dados` dentro de `caf`.
2. Dentro dela, crie os arquivos `usuarios.json` e `filmes.json`, cada um contendo apenas:

```json
{}
```

**5. Configure a chave da TMDB API**

A chave da API fica no arquivo `.env` (que está no `.gitignore` e **não** vai para o GitHub). Se ele não existir:

1. Crie uma conta e gere sua chave (**API Key**) em [themoviedb.org/settings/api](https://www.themoviedb.org/settings/api).
2. Copie o arquivo `.env.example` para `.env` (na raiz da pasta `caf`).
3. Abra o `.env` e substitua o valor:

```
TMDB_API_KEY=sua_chave_aqui
```

> 🔒 Nunca coloque a chave direto no código nem envie o `.env` para o GitHub.

**6. Acesse o projeto no navegador**

Digite no navegador:

```
http://localhost/caf/
```

**7. Crie seu primeiro usuário**

Como a lista de usuários começa vazia, ainda não há login válido. Na tela de login, clique em **Cadastre-se**, preencha usuário, e-mail e senha e salve. Você será redirecionado de volta para o login: entre com o **e-mail** e a senha cadastrados.

### ⚠️ Possíveis problemas

- **A página mostra o código PHP ou baixa o arquivo:** o projeto foi aberto direto pelo arquivo (`file:///...`). Acesse sempre por `http://localhost/caf/`, com o Apache em execução.
- **O Apache não inicia (porta 80 em uso):** outro programa, como o Skype ou o IIS, pode estar usando a porta. Feche-o ou altere a porta do Apache em **Config → httpd.conf** (ex.: `Listen 8080`) e acesse por `http://localhost:8080/caf/`.
- **Login sempre retorna "Credenciais incorretas":** confira se o arquivo `dados/usuarios.json` existe e se você está usando o **e-mail** (e não o nome de usuário) para entrar.
- **Os filmes não aparecem (Recomendados ou Ver Filmes):** verifique a conexão com a internet, se o arquivo `.env` existe com a `TMDB_API_KEY` preenchida (passo 5) e se a chave continua válida. Abra o console do navegador (`F12`) para ver a mensagem de erro (ex.: `TMDB_API_KEY não configurada no arquivo .env`).
- **Erro de certificado SSL ao consultar a TMDB:** confira se a extensão `curl` está habilitada (`extension=curl` no `php.ini`, acessível em **Config** no painel do XAMPP) e reinicie o Apache.
- **Mensagem "Usuário não logado":** a sessão expirou ou você abriu uma página interna sem fazer login. Volte para `http://localhost/caf/` e entre novamente.
- **Favoritos ou comentários não aparecem:** o arquivo `dados/filmes.json` pode não existir ou estar sem permissão de escrita. Veja o passo 4.
- **As alterações no código não aparecem:** limpe o cache do navegador com `Ctrl + F5`.

## ⚠️ Observações

Este é um projeto de **estudo**, criado com fins educacionais. Por isso, algumas escolhas foram feitas para simplificar o aprendizado e **não são recomendadas para produção**, como:

- Armazenamento de usuários e dados em arquivos JSON, em vez de um banco de dados.
- Senhas salvas em texto puro, sem criptografia (`password_hash`).
- Páginas `.html` do painel (Recomendados, Ver Filmes, Perfil e Sugestão) sem verificação de sessão: somente as páginas `.php` bloqueiam quem não está logado.
- As páginas **Perfil** e **Sugestão** são apenas visuais: os dados preenchidos não são salvos nem enviados.
- Comentários e notas são exibidos com `innerHTML` sem tratamento, o que abre brecha para injeção de HTML/JS (XSS).

Esses pontos são boas oportunidades de melhoria em versões futuras, como a migração para **MySQL**, o **hash de senhas**, a proteção de todas as rotas com **sessões PHP** e a implementação real das páginas de perfil e sugestões.

## 👥 Autores

- **Fernando dos Santos Sousa** — [GitHub](https://github.com/Fernando-Ssousa)
- **Arthur Fernandes Pereira** — [GitHub](https://github.com/yofernandesz)
- **Caio Coffani** — [GitHub](https://github.com/)

## 📄 Licença

Este projeto está licenciado sob a licença MIT. Consulte o arquivo [LICENSE](./LICENSE) para mais detalhes.
