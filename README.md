# 📱 Aplicativo Mobile – Sistema de Controle de Chaves

## 📌 Sobre o projeto

Aplicativo mobile desenvolvido utilizando React Native e Expo. O objetivo é permitir que os usuários realizem cadastro, login e autenticação, além de consumir uma API REST desenvolvida em Laravel para o gerenciamento do sistema de Controle de Chaves do SESI.

## 🎯 Objetivo do MVP

- Realizar cadastro de usuários.
- Efetuar login e autenticação.
- Armazenar o token de autenticação localmente.
- Manter a sessão do usuário.
- Consumir informações da API.
- Realizar operações de gerenciamento de dados.

## 🚀 Tecnologias utilizadas

- React Native
- Expo
- JavaScript
- Axios
- AsyncStorage
- React Navigation
- Laravel
- PHP
- Laravel Sanctum
- MySQL

## 📲 Funcionalidades

- Tela de Login.
- Tela de Cadastro.
- Validação dos dados dos usuários.
- Autenticação por token.
- Armazenamento de dados com AsyncStorage.
- Integração com API REST.
- Comunicação utilizando métodos GET, POST, PUT e DELETE.

## ⚙️ Como executar o projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/moura-9k/site-chave.git
```

### 2. Acessar a pasta

```bash
cd site-chaves
```

### 3. Instalar as dependências

```bash
npm install
```

### 4. Iniciar o projeto

```bash
npx expo start
```

## 🔌 Integração com API

O aplicativo mobile realiza a comunicação com uma API REST desenvolvida em Laravel, responsável pela autenticação dos usuários e pelo gerenciamento das informações do sistema.

### Endpoints utilizados

- POST `/login` – Realizar login.
- POST `/register` – Cadastrar usuário.
- GET `/user` – Consultar usuário autenticado.

**Comunicação:** Axios.

**Armazenamento do token:** AsyncStorage.

## 📂 Estrutura do projeto

```text
src/
├── components/
├── screens/
├── services/
└── routes/
```

## 📄 Documentação do projeto

- 💻 **GitHub:** [Repositório do projeto] (https://github.com/moura-9k/site-chave.git)
- 📬 **API (Postman):** [Documentação da API](https://documenter.getpostman.com/view/58957387/2sBYHUReuC)
- 🎨 **Protótipo (Figma):** [Protótipo do Controle de Chaves](https://www.figma.com/proto/2IGaXHdNMGdda6ukCNkpUK/Sistemas-de-chaves?node-id=0-1&t=YJ6XZNojk93L9h8a-1)
- 📊 **Trello:** [Quadro de tarefas](https://trello.com/invite/b/6ab10f646e0eea5da97dd69b/ATTId6b5c75d25e6023deda0fd17fcbdd805043916D1/teste)

## 👨‍💻 Autor

**Leonardo Moura**

Projeto desenvolvido para fins acadêmicos, como parte do curso de Desenvolvimento de Sistemas do SENAI, com o objetivo de aplicar conhecimentos em desenvolvimento mobile, React Native e integração com APIs REST.