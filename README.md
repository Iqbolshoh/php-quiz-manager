# 🧪 PHP Quiz Manager

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Storage](https://img.shields.io/badge/storage-JSON_file-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🎯 A small quiz app in plain PHP: an admin builds multiple-choice questions, and anyone can take the test in the browser and see their score right away. No database, no framework, no build step.

Questions live in one JSON file (`data/tests.json`). The public page loads them, lets the user answer one question at a time with a progress bar, dots and keyboard shortcuts, and then shows a results screen with the score, total points and the correct answer for every mistake. A password-protected admin panel adds, edits and deletes questions. The interface text is in Uzbek.

![Quiz page](./screenshots/quiz-selected.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

### 📝 Taking a test

- ❓ **One question at a time** with the question number and its point value.
- 📊 **Progress bar and dots** — answered questions turn green, and any dot jumps to its question.
- ⌨️ **Keyboard shortcuts** — `←` / `→` to move, `1`–`8` to pick an option.
- 🏆 **Results screen** — correct answers, total points, percentage and a per-question review that shows the right answer for every mistake.
- 🖨️ **Print** the results, or start again with one click.
- 🌗 **Dark and light themes**, remembered in `localStorage`.
- 📱 **Responsive** layout that works on phones.

### 🛠️ Admin panel

- 🔐 **Login with a simple captcha** — the code is single-use and changes after every attempt.
- 📋 **Question list** with the number of options and points.
- ➕ **Add questions** with any number of options, the correct answer and points.
- ✏️ **Edit and 🗑️ delete** questions, with success messages after each action.
- ✅ **Server-side validation** — empty question, fewer than 2 options or points below 1 are rejected with clear messages.
- 🛡️ **CSRF tokens** on every form and login checks on every admin action.
- 💾 **JSON storage** written with a file lock, so no database is needed.

## 📸 Screenshots

### 📝 Quiz

| Question | Answer selected |
| :---: | :---: |
| ![Question](./screenshots/quiz-question.webp) | ![Selected](./screenshots/quiz-selected.webp) |
| **Last question** | **Results** |
| ![Last question](./screenshots/quiz-last-question.webp) | ![Results](./screenshots/quiz-results.webp) |

### 🌙 Dark theme

| Question | Answer selected | Results |
| :---: | :---: | :---: |
| ![Dark question](./screenshots/dark-quiz-question.webp) | ![Dark selected](./screenshots/dark-quiz-selected.webp) | ![Dark results](./screenshots/dark-quiz-results.webp) |

### 🛠️ Admin panel

| Login | Login error |
| :---: | :---: |
| ![Login](./screenshots/admin-login.webp) | ![Login error](./screenshots/admin-login-error.webp) |
| **Dashboard** | **Question list** |
| ![Dashboard](./screenshots/admin-dashboard.webp) | ![Questions](./screenshots/admin-tests.webp) |
| **Add a question** | **Validation errors** |
| ![Create](./screenshots/admin-create.webp) | ![Create errors](./screenshots/admin-create-errors.webp) |
| **Filled form** | **Question added** |
| ![Filled form](./screenshots/admin-create-filled.webp) | ![Created](./screenshots/admin-tests-created.webp) |
| **Edit a question** | **Question updated** |
| ![Edit](./screenshots/admin-edit.webp) | ![Updated](./screenshots/admin-tests-updated.webp) |

<p align="center"><b>Question deleted</b><br><img src="./screenshots/admin-tests-deleted.webp" alt="Question deleted" width="49%"></p>

### 📱 Mobile

| Quiz | Selected | Results |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-quiz-question.webp" alt="Mobile quiz" width="240"> | <img src="./screenshots/mobile-quiz-selected.webp" alt="Mobile selected" width="240"> | <img src="./screenshots/mobile-quiz-results.webp" alt="Mobile results" width="240"> |
| **Admin login** | **Admin dashboard** | **Question list** |
| <img src="./screenshots/mobile-admin-login.webp" alt="Mobile login" width="240"> | <img src="./screenshots/mobile-admin-dashboard.webp" alt="Mobile dashboard" width="240"> | <img src="./screenshots/mobile-admin-tests.webp" alt="Mobile questions" width="240"> |

## 🧭 How to Use

1. 🌐 Open the home page — the first question appears.
2. 👆 Click an option (or press `1`–`4`), then **Keyingi** to go on. **Oldingi** goes back.
3. ✅ On the last question press **Yakunlaş** to see your score and the review.
4. 🔐 Admins go to `/admin/`, sign in and manage questions under **testlar** and **test qöşiş**.

### 🔑 Default admin login

| Username | Password |
| --- | --- |
| `admin` | `12345678` |

Plus the 5-character code shown under the form. The credentials are set at the top of `admin/login.php`.

> ⚠️ Change the password before you put the app on a public server. `data/tests.json` is public (the quiz page reads it), so it also contains the correct answers.

## 🚀 Getting Started

### Requirements

- PHP **8.1+** (no extensions beyond the defaults)
- An internet connection for the Tailwind CSS, Lucide, Font Awesome and Google Fonts CDNs

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-quiz-manager.git
cd php-quiz-manager
```

### 2️⃣ Run it

```bash
php -S localhost:8000
```

Open <http://localhost:8000> for the quiz and <http://localhost:8000/admin/> for the admin panel.

On Apache or Nginx, copy the folder into your web root. The web server user needs write access to `data/tests.json`.

## 🗂 Structure

```
php-quiz-manager/
├── index.php              # Public quiz page (Tailwind + vanilla JS)
├── data/
│   └── tests.json         # Questions: id, question, variants, correctIndex, points
├── admin/
│   ├── bootstrap.php      # Session, login check, CSRF, JSON read/write, validation
│   ├── login.php          # Login form with a one-time captcha
│   ├── logout.php
│   ├── header.php         # Admin layout: sidebar and top bar
│   ├── footer.php
│   ├── index.php          # Dashboard
│   ├── test.php           # Question list
│   ├── test-create.php    # Add a question
│   ├── test-edit.php      # Edit a question
│   └── test-delete.php    # Delete a question (POST only)
└── screenshots/           # Images used in this README
```

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

- **Backend:** plain PHP with sessions and a JSON file store
- **Frontend:** Tailwind CSS (CDN), vanilla JavaScript, Lucide and Font Awesome icons, Inter font

## 🤝 Contributing

Contributions are welcome! A few ideas:

- ⏱️ an optional timer per question or per test;
- 🗂️ several quizzes or categories instead of one question list;
- 🔀 shuffled questions and options;
- 🔒 scoring on the server so the answers stay private;
- 👤 hashed admin passwords kept in a config file.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
