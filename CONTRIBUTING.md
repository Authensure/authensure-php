# Contributing to Authensure PHP SDK

Thank you for your interest in contributing to the Authensure PHP SDK!

## Getting Started

1. Fork the repository
2. Clone your fork:
   ```bash
   git clone https://github.com/YOUR_USERNAME/authensure-php.git
   cd authensure-php
   ```
3. Install dependencies:
   ```bash
   composer install
   ```
4. Run tests:
   ```bash
   composer test
   ```

## Development Workflow

1. Create a feature branch:
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. Make your changes following the code style guidelines

3. Write tests for your changes

4. Run the test suite:
   ```bash
   composer test
   ```

5. Run static analysis:
   ```bash
   composer phpstan
   ```

6. Check code style:
   ```bash
   composer cs-check
   ```

7. Fix code style issues:
   ```bash
   composer cs-fix
   ```

8. Commit your changes:
   ```bash
   git commit -m "feat: Add your feature description"
   ```

9. Push and create a Pull Request

## Code Style

- Follow PSR-12 coding standards
- Use strict types in all files
- Write PHPDoc blocks for public methods
- Use type hints for parameters and return types

## Testing

- Write PHPUnit tests for all new functionality
- Use mocking for HTTP requests
- Aim for high test coverage

## Commit Messages

Use conventional commits:
- `feat:` New feature
- `fix:` Bug fix
- `docs:` Documentation
- `test:` Tests
- `refactor:` Refactoring
- `chore:` Maintenance

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
