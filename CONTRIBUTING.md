# POS System – Team Contribution Guidelines

## 1. Project Overview

This is a university group project developing a web-based Point of Sale and Inventory Management System.

**Technology stack:**
- Backend: Laravel 12 / PHP
- Frontend: Blade, Bootstrap, JavaScript
- Database: MySQL
- Version control: Git and GitHub

## 2. Team Development Rules

- The `main` branch must always contain stable code.
- Do not push directly to `main`.
- Every feature must be developed in a separate branch.
- All changes must be submitted through Pull Requests.
- Review code before merging.
- Keep commits small and meaningful.

## 3. Branch Naming

Use these naming conventions:

- `feature/` – New functionality
- `fix/` – Bug fixes
- `docs/` – Documentation
- `refactor/` – Code improvements

Examples:

- `feature/authentication`
- `feature/products`
- `feature/pos-sales`
- `fix/login-validation`
- `docs/database-schema`

Create branches from the latest `main`.

## 4. Daily Git Workflow

Before starting work:

```bash
git switch main
git pull origin main
git switch -c feature/your-feature
```

After completing work:

```bash
git status
git add .
git commit -m "feat: describe your changes"
git push -u origin feature/your-feature
```

Create a Pull Request on GitHub with:

- Base: `main`
- Compare: your feature branch

After the Pull Request is reviewed and merged:

```bash
git switch main
git pull origin main
```

## 5. Commit Message Convention

Use meaningful commit messages:

- `feat:` New functionality
- `fix:` Bug fixes
- `docs:` Documentation changes
- `refactor:` Code restructuring
- `test:` Test additions or changes
- `chore:` Configuration and maintenance

Examples:

```text
feat: implement user authentication
feat: add product management
fix: correct stock calculation
docs: update database documentation
chore: configure frontend dependencies
```

## 6. Database Migration Rules

- Never reuse migration filenames.
- Never edit migrations that have already been merged into `main`.
- Create a new migration for every subsequent database change.
- Pull the latest `main` before creating new migrations.
- Test migrations locally before submitting a Pull Request.
- Coordinate changes to shared database tables with the team.

## 7. Environment Configuration

Each developer must:

1. Maintain their own `.env` file.
2. Use their own local database.
3. Never commit `.env` or credentials.
4. Run `composer install` and `npm install` after cloning.
5. Run `php artisan migrate` to prepare the database.

## 8. Pull Request Rules

Every Pull Request should:

- Have a meaningful title.
- Explain what was changed.
- Mention the affected modules.
- Include testing information.
- Be reviewed by another team member.
- Resolve merge conflicts before merging.

## 9. Important Security Rules

- Never commit passwords, API keys or secrets.
- Use Laravel password hashing.
- Validate user input.
- Enforce authorization on the backend.
- Do not rely only on frontend restrictions.

## 10. Team Responsibility

Each developer is responsible for:

- Maintaining their feature branch.
- Testing their changes.
- Writing understandable code.
- Updating relevant documentation.
- Communicating database changes to teammates.

**Golden Rule:** Keep `main` stable. Develop in feature branches. Review before merging.