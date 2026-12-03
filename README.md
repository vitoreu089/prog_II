# Real Contabilidade

A Real Contabilidade é um escritório de contabilidade utilizado como tema deste sistema. O objetivo do projeto é facilitar a organização dos dados dos clientes, tanto pessoas físicas quanto jurídicas, e o acompanhamento das solicitações de serviços contábeis.

O sistema possui uma área administrativa, destinada ao gerenciamento dos clientes e de suas solicitações, e uma área do cliente, na qual é possível consultar os próprios dados, solicitar serviços e enviar documentos.

## Funcionalidades

**Administrador**

- Cadastro, listagem, pesquisa, edição e exclusão de clientes.
- Criação, alteração e remoção de contas de acesso dos clientes.
- Validação dos dígitos verificadores de CPF e CNPJ.
- Consulta de endereço por CEP e seleção de estado e município.
- Gerenciamento das solicitações de serviços.
- Envio, visualização e exclusão de fotos vinculadas às solicitações.

**Cliente**

- Consulta dos próprios dados cadastrais.
- Envio e acompanhamento de solicitações de serviços.
- Envio de fotos por arquivo ou pela câmera.
- Visualização dos documentos das próprias solicitações e exclusão das fotos enviadas pela própria conta.

## Tecnologias utilizadas

- PHP 8.2 ou superior e Laravel 12.
- MariaDB/MySQL.
- Blade, HTML, CSS e Bootstrap 5.3.6.
- JavaScript, AJAX (Fetch API) e JSON.
- Composer.

## Integrações e APIs

### ViaCEP

O [ViaCEP](https://viacep.com.br/) é utilizado para facilitar o cadastro do endereço. Ao informar o CEP e realizar a busca, o sistema consulta a API e preenche os campos de logradouro, bairro, cidade e estado, quando disponíveis. O número e o complemento são preenchidos manualmente.

### IBGE

A [API de Localidades do IBGE](https://servicodados.ibge.gov.br/api/docs/localidades) é utilizada para listar os municípios de acordo com o estado selecionado. Dessa forma, o endereço também pode ser preenchido sem a consulta de CEP. Caso a API esteja indisponível, a cidade pode ser informada manualmente.

### Validação de CPF e CNPJ

A validação é feita por uma API interna do sistema (`POST /api/documentos/validar`). Ao sair do campo de CPF/CNPJ, o JavaScript envia o documento para o Laravel e apresenta o resultado da validação.
A validação é matemática e não consulta a Receita Federal. Portanto, um resultado válido não confirma a existência ou a titularidade do documento. Os documentos de demonstração cadastrados nas versões anteriores podem ser mantidos se não forem alterados; novos documentos precisam passar pela validação.

### Câmera

A captura de imagens utiliza a API [MediaDevices.getUserMedia()](https://developer.mozilla.org/en-US/docs/Web/API/MediaDevices/getUserMedia) do navegador. Na página de documentos de uma solicitação, o usuário pode abrir a câmera, capturar uma foto, visualizar a imagem e confirmar o envio. Também é possível selecionar uma imagem já existente no dispositivo.
São aceitas imagens JPG, JPEG, PNG e WEBP de até 5 MB. A câmera precisa de autorização do navegador e funciona em localhost ou HTTPS. As fotos são armazenadas em `storage/app/private/documentos` e acessadas por rotas protegidas do Laravel. O banco de dados guarda as informações dos anexos e seus relacionamentos.

## Banco de dados

O banco é composto por quatro tabelas principais:

| Tabela | Finalidade |
| --- | --- |
| `users` | Usuários, senhas armazenadas como hash e perfis de acesso. |
| `clientes` | Dados de identificação, contato e endereço dos clientes. |
| `solicitacoes` | Solicitações de serviços vinculadas aos clientes. |
| `anexos` | Informações das imagens vinculadas às solicitações. |

Um cliente pode possuir uma conta de acesso e várias solicitações. Cada solicitação pode possuir vários anexos. As tabelas e os relacionamentos são criados pelas migrations do Laravel.

## Organização do projeto

O sistema segue a arquitetura MVC. Os models representam os dados, as views Blade apresentam as interfaces e os controllers recebem as requisições e executam as regras da aplicação.

```text
app/
    Http/Controllers/  # Autenticação, clientes, solicitações e documentos
    Http/Middleware/   # Controle dos perfis de acesso
    Models/           # User, Cliente, Solicitacao e Anexo
    Support/          # Validação de CPF e CNPJ
bootstrap/            # Inicialização do Laravel
config/               # Configurações da aplicação
database/
    migrations/       # Estrutura do banco de dados
    seeders/          # Dados de demonstração
public/assets/        # Logo, Bootstrap, CSS e JavaScript
resources/views/      # Interfaces Blade
routes/web.php        # Rotas do sistema
storage/              # Arquivos privados, logs, sessões e cache
```

## Instalação e execução

O sistema pode ser executado no Windows ou no Linux. É necessário ter:

- PHP 8.2 ou superior, em versão compatível com as dependências do projeto;
- Composer;
- MariaDB ou MySQL (pode ser utilizado o XAMPP);
- Extensões do PHP exigidas pelo Laravel, incluindo `pdo_mysql`, `mbstring`, `fileinfo`, `curl` e XML/DOM.

O Bootstrap já está incluído no projeto, sem necessidade de instalar Node.js. O MySQL Workbench ou o phpMyAdmin podem ser utilizados para criar e administrar o banco de dados.

O projeto pode ficar em qualquer pasta. Não é necessário colocá-lo no `htdocs` do XAMPP, pois o Laravel utiliza o servidor de desenvolvimento do PHP. O XAMPP é utilizado apenas para iniciar o banco de dados.

### 1. Conferir o ambiente

**Windows**

Instale o XAMPP e o Composer, caso ainda não estejam instalados. Durante a instalação do Composer, é possível selecionar o executável PHP do XAMPP (normalmente `C:\xampp\php\php.exe`). Se o comando `php` não for reconhecido no terminal, adicione a pasta `C:\xampp\php` à variável de ambiente `Path` do Windows, ajustando o caminho caso o XAMPP esteja instalado em outro local. Abra um novo terminal após a alteração.

No Prompt de Comando ou PowerShell, execute:

```powershell
php -v
composer --version
php -m
php --ini
```

**Linux (Ubuntu)**

O PHP utilizado pelo terminal pode ser diferente do PHP do XAMPP. Caso seja necessário instalar o PHP e o Composer pelo gerenciador de pacotes do Ubuntu, execute:

```bash
sudo apt update
sudo apt install php-cli php-mysql php-mbstring php-xml php-curl php-zip composer unzip
```

Confira a versão instalada e as extensões disponíveis:

```bash
php -v
composer --version
php -m
php --ini
```

Nos dois sistemas, verifique se a versão do PHP é compatível e se a extensão `pdo_mysql` aparece na lista. O comando `php --ini` informa qual arquivo de configuração é utilizado pelo PHP do terminal.

### 2. Iniciar o banco de dados

**Windows:** abra o XAMPP Control Panel e clique em **Start** na linha MySQL. Não é necessário iniciar o Apache, exceto se quiser utilizar o phpMyAdmin pelo navegador.

**Linux:** execute o comando abaixo, considerando o caminho padrão do XAMPP:

```bash
sudo /opt/lampp/lampp startmysql
```

Caso utilize uma instalação independente do MariaDB ou MySQL, basta iniciar o serviço correspondente; não é necessário instalar o XAMPP.

Nos dois sistemas, execute no MySQL Workbench ou no phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS real_contabilidade_laravel;
```

Também é possível utilizar o arquivo `database/criar_banco.sql`.

### 3. Instalar as dependências e configurar o ambiente

Extraia o projeto e abra o terminal na pasta que contém o arquivo `artisan`.

Execute o comando abaixo no Windows ou no Linux:

```bash
composer install --no-dev
```

Em uma instalação nova, crie o arquivo `.env` a partir do modelo disponibilizado no projeto. Utilize apenas o comando correspondente ao seu terminal:

**Windows: Prompt de Comando (CMD):**

```bat
copy .env.example .env
```

**Windows: PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux:**

```bash
cp .env.example .env
```

Não substitua o `.env` se ele já estiver configurado. Confira as seguintes variáveis no arquivo:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=real_contabilidade_laravel
DB_USERNAME=root
DB_PASSWORD=
DB_SOCKET=

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

Essa configuração utiliza a conexão TCP e pode ser usada tanto no Windows quanto no Linux. Ajuste o usuário, a senha e a porta conforme a configuração do banco. Deixe `DB_SOCKET` vazio no Windows. No Linux, caso seja necessário utilizar o socket do XAMPP, configure `DB_SOCKET=/opt/lampp/var/mysql/mysql.sock`.

### 4. Preparar o Laravel

Os comandos abaixo são os mesmos no Windows e no Linux:

```bash
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
```

O comando `key:generate` deve ser executado apenas em uma instalação nova, para gerar a chave `APP_KEY`. Em uma instalação existente, preserve o arquivo `.env` e a chave já configurada. As migrations criam as tabelas e o seeder padrão cria a conta administrativa.

Para incluir clientes e uma conta de demonstração, opcionalmente execute:

```bash
php artisan db:seed --class=ClienteSeeder
php artisan db:seed --class=AcessoDemoSeeder
```

### 5. Iniciar o servidor

No Windows ou no Linux, execute:

```bash
php artisan serve
```

Acesse: http://localhost:8000

Mantenha o terminal aberto enquanto utiliza o sistema. Para encerrar o servidor, pressione `Ctrl + C`.

As pastas `storage` e `bootstrap/cache` precisam permitir escrita pelo usuário que executa o PHP. Caso haja erro de permissão no Linux, e o projeto pertença ao usuário atual, execute na raiz do projeto:

```bash
chmod -R u+rwX storage bootstrap/cache
```

ViaCEP e IBGE precisam de acesso à internet. Caso o PHP limite o envio de imagens, confira no arquivo `php.ini` indicado por `php --ini` as opções `upload_max_filesize` (pelo menos `5M`) e `post_max_size` (por exemplo, `8M`). Reinicie o servidor Laravel após alterar o arquivo.

## Contas de demonstração

| Perfil | E-mail | Senha |
| --- | --- | --- |
| Administrador | admin@real.local | Real@123 |
| Cliente | cliente@real.local | Cliente@123 |

A conta administrativa é criada pelo seeder padrão. A conta de cliente é criada pelo `AcessoDemoSeeder`. Essas credenciais são destinadas exclusivamente à demonstração local.

Para criar outra conta de cliente, entre como administrador, localize um cliente cadastrado e selecione **Criar acesso**. Após definir o e-mail e a senha, o cliente poderá utilizar a mesma página de login do administrador.

As solicitações são iniciadas com a situação Pendente e podem ser atualizadas pelo administrador para Em andamento, Concluída ou Cancelada.

## Atualização de uma instalação existente

Faça um backup do banco de dados e mantenha o `.env` da instalação anterior. Caso existam fotos anexadas, preserve também o conteúdo de `storage/app/private/documentos`.

Na pasta da nova versão, execute:

```bash
composer install --no-dev
php artisan config:clear
php artisan optimize:clear
php artisan migrate
php artisan serve
```

Não utilize `migrate:fresh`, pois esse comando exclui as tabelas existentes. As migrations adicionais permitem atualizar a estrutura mantendo os registros.

## Solução de problemas

Caso ocorra erro 500, confira se o arquivo `.env` existe, se a variável `APP_KEY` está preenchida e se as migrations foram executadas. Em uma instalação nova sem chave, execute `php artisan key:generate`. Depois, limpe as configurações com `php artisan config:clear`.

Para consultar as últimas mensagens do log:

**Windows: PowerShell:**

```powershell
Get-Content storage/logs/laravel.log -Tail 30
```

**Linux:**

```bash
tail -n 30 storage/logs/laravel.log
```

Se o erro estiver relacionado à conexão com o banco, confirme se o serviço está iniciado e se as configurações `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` estão corretas.

## Repositório

https://github.com/vitoreu089/prog_II

Projeto desenvolvido para a disciplina de Programação II, do curso de Sistemas de Informação da Universidade Estadual de Montes Claros (Unimontes).
