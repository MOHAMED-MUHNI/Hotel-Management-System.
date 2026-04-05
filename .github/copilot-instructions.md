I am developing a custom, hand-coded Hotel Management System.

Stack rules:
- Backend: Vanilla PHP only
- Database: MySQL with PDO
- Frontend: Vanilla JavaScript (ES6+) with Fetch API
- Do not suggest frameworks like Laravel, React, jQuery, or template boilerplate

Implementation rules:
- All database interactions must use prepared statements via the pdo() helper from includes/functions.php
- All API endpoints must return strict JSON with Content-Type: application/json
- Use appropriate HTTP status codes for validation and method errors
- Keep the existing UI style and CSS variable system in assets/css/style.css
- Never hardcode secrets in code; load from environment or config
