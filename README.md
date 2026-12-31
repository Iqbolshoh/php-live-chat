# 💬 PHP Live Chat

A real-time messenger written in pure PHP and MySQL. Users register, pick a contact and chat with text, images and voice messages. The page updates over AJAX, with no reloads.

![Chat](screenshots/chat.png)

## ✨ Features

- 👤 **Accounts**: register, log in and log out, with CSRF-protected forms and hashed passwords
- 🖼️ **Profiles**: upload an avatar and update your name
- 📇 **Contacts**: every user in a list with unread counters and search
- 💬 **Messages**: text, 📷 images and 🎤 voice recordings
- ✏️ **Edit and delete** your own messages
- 😍 **Reactions** on any message
- ✔️ **Read receipts**: sent ✓ and read ✓✓
- 🔎 **Search** inside a conversation
- 🌐 **4 languages**: Uzbek, English, Russian and Tajik
- 📱 **Responsive** dark UI built with Tailwind CSS

## 📸 Screenshots

| Login | Register |
|---|---|
| ![Login](screenshots/login.png) | ![Register](screenshots/register.png) |

| Contacts | Mobile |
|---|---|
| ![Contacts](screenshots/contacts.png) | <img src="screenshots/mobile.png" width="260" alt="Mobile"> |

## 🛠 Tech stack

- ⚙️ PHP 8 with PDO (prepared statements)
- 🗄️ MySQL / MariaDB
- ⚡ Vanilla JavaScript (fetch / AJAX polling)
- 🎨 Tailwind CSS (CDN)

## 🚀 Getting started

```bash
git clone https://github.com/Iqbolshoh/php-live-chat.git
cd php-live-chat
mysql -u root -p < database.sql   # creates live_chat_db with sample users
```

Set your database credentials in `db.php` (`DB_SERVER`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`), then start a server:

```bash
php -S 127.0.0.1:8000
```

Open http://127.0.0.1:8000/login/ and register an account. The `uploads/` folders must be writable by PHP.

> ⚠️ `database.sql` starts with `DROP DATABASE IF EXISTS live_chat_db`. Import it only into a server where that database holds nothing you need.

## 📁 Project structure

```
├── index.php            # chat page (contacts + conversation)
├── login/ register/ logout/
├── profile.php          # avatar and name updates
├── send_message.php     # text, image and audio messages
├── get_messages.php · get_contacts.php
├── update_message.php · delete_message.php · react_message.php
├── db.php               # PDO connection and settings
├── database.sql         # schema and sample data
└── uploads/             # avatars, images, audio
```

## 📄 License

Released under the [MIT License](LICENSE).

## 📬 Contact

- 📧 Email: [iilhomjonov777@gmail.com](mailto:iilhomjonov777@gmail.com)
- 📞 Phone: [+998 99 779 93 33](tel:+998997799333)
- 💬 Telegram: [+998997799333](https://t.me/+998997799333)
- 🟢 WhatsApp: [wa.me/998997799333](https://wa.me/998997799333)
- 🐙 GitHub: [iqbolshoh](https://github.com/iqbolshoh)
- 💼 LinkedIn: [iqbolshoh](https://linkedin.com/in/iqbolshoh)
- 🐦 X (Twitter): [@iqbolshoh_dev](https://x.com/iqbolshoh_dev)
- ▶️ YouTube: [@iqbolshoh_dev](https://www.youtube.com/@iqbolshoh_dev)
- 📸 Instagram: [iqbolshoh.dev](https://instagram.com/iqbolshoh.dev)
