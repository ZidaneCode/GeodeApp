# GEODE — Professional Portfolio & CV Generator

GEODE is a web application developed with PHP and Symfony that allows candidates to create and manage their professional portfolios and generate personalized PDF resumes.

The platform provides a secure way to share professional profiles with recruiters through an access token embedded in the generated PDF resume.

## Project Overview

The main objective of GEODE is to simplify the creation, management, and sharing of professional portfolios.

Candidates can centralize their professional information, generate a professional CV in PDF format, and share it with recruiters while maintaining control over access to their online profiles.

## Main Features

### 1. Portfolio Management
- Create and manage professional portfolios.
- Centralize personal and professional information.
- Organize information used to generate CVs.
- Maintain an online professional profile.

### 2. PDF CV Generation
- Generate PDF resumes using portfolio information.
- Automatically integrate an access token into the generated CV.
- Provide candidates with a downloadable document to share with recruiters.

### 3. Secure Profile Access
- Generate an access token associated with a candidate's profile.
- Embed the access token in the generated PDF.
- Allow recruiters to access the corresponding online portfolio using the token.
- Control access to professional information.

## Technical Architecture

GEODE is developed as a Symfony web application.

- **Backend:** PHP with Symfony 6.4.
- **Persistence:** Doctrine ORM.
- **Presentation:** Twig templates.
- **PDF Generation:** Dompdf.
- **Security:** Symfony Security.
- **Email:** Symfony Mailer.

## Technologies

| Category | Technologies |
|---|---|
| Backend | PHP 8.1+, Symfony 6.4 |
| ORM | Doctrine ORM |
| Template Engine | Twig |
| PDF Generation | Dompdf |
| Security | Symfony Security |
| Email | Symfony Mailer, SendGrid |
| Testing | PHPUnit |
| Frontend | HTML, CSS, JavaScript |

## Security and Access Control

GEODE implements a token-based mechanism to facilitate secure access to candidate portfolios.

The generated PDF resume contains an access token that recruiters can use to consult the candidate's online profile.

This mechanism aims to provide controlled sharing of professional information.

## Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- Symfony CLI (recommended)
- A configured database

### Installation

Clone the repository:

```bash
git clone https://github.com/ZidaneCode/GeodeApp.git

cd GeodeApp
```

Install dependencies:

```bash
composer install
```

Configure environment variables in the `.env` file.

Create and migrate the database:

```bash
php bin/console doctrine:database:create

php bin/console doctrine:migrations:migrate
```

Start the Symfony development server:

```bash
symfony server:start
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Project Status

Under development.

## Author

**Zidane Redjdal**

- GitHub: https://github.com/ZidaneCode
- LinkedIn: https://www.linkedin.com/in/zidane-redjdal-33853b288/
