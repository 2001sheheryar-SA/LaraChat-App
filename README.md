# LaraChat

An AI chat application built with Laravel, inspired by ChatGPT. It uses OpenRouter to connect to AI models and lets you organise conversations, protect private chats and save useful items.

## Overview

LaraChat gives you a familiar chat interface where you type a message and receive a reply from an AI model. Alongside chatting, you can manage your conversations, create projects and keep items in a library.

> **Note:** The app currently works only with **free text chat models** on OpenRouter. Paid models, image generation, audio and other non-text features are not supported.

## Features

### Chat Management
- **Create chats:** start a new conversation at any time.
- **Delete chats:** remove conversations you no longer need.
- **Duplicate chats:** copy a conversation to explore a different direction without changing the original.

### Chat Privacy
- **Lock chats:** restrict access to a private conversation.
- **Chat passcode:** set a passcode that is required to open a locked chat.

### Projects
- Create projects to organise your work by topic or purpose.

### Library
- Add items to a library so you can keep them and come back to them later.

## How It Works

### Chat Flow
1. The user creates a new chat or opens an existing one.
2. The user types a message and sends it.
3. The application passes the message to OpenRouter using your API key.
4. OpenRouter forwards it to a free text model.
5. The model's reply is returned to the application and shown in the chat.

### Chat Lock Flow
1. The user sets a passcode for a chat and locks it.
2. When someone tries to open the locked chat, the app asks for the passcode.
3. A correct passcode opens the chat. An incorrect one keeps it locked.

### Duplicate Chat Flow
1. The user chooses a chat to duplicate.
2. The app creates a copy of it.
3. The user continues in the copy while the original stays as it was.

### Project Flow
1. The user creates a new project and names it.
2. The project is available for organising related work.

### Library Flow
1. The user adds an item to the library.
2. The item stays there for later reference.

## Built With

- **Laravel** (PHP framework)
- **OpenRouter API** (access to AI models)

## Getting Started

### Requirements
- PHP and Composer
- A database supported by Laravel
- An OpenRouter account and API key

### Setup
1. Clone the repository.
2. Install the project dependencies.
3. Create your environment file from the example file.
4. Add your database details and OpenRouter API key to the environment file.
5. Generate the application key and run the database migrations.
6. Start the application and open it in your browser.

> **Keep your API key private.** Never commit your environment file to GitHub.

## Limitations

- Only free text chat models are supported.
- Free models have usage limits, so replies may sometimes be slow or unavailable.

## Future Improvements

- Support for paid models
- Image and file support
- Chat search
- Exporting chats

## Disclaimer

This is an independent project and is not affiliated with or endorsed by OpenAI, ChatGPT or OpenRouter.
