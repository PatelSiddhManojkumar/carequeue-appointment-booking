# Security Architecture Update

This update treats CareQueue as a public internet API that may handle real users and sensitive appointment data.

## 1. Vulnerabilities Fixed

| Vulnerability | Before | After |
| --- | --- | --- |
| Missing rate limiting | Unlimited calls to endpoints, including login | IP-based and user-based limits with `429`, quota headers, and configurable environment values |
| Missing API authentication and authorization | Backend had page sessions, but no token-secured API boundary | JWT bearer tokens are validated on every protected API request, with admin/customer role guards |
| Unsafe CORS posture | No explicit API CORS policy | API accepts only configured trusted origins and returns strict CORS headers |

## 2. Rate Limiting

Implementation files:

- `app/Core/RateLimiter.php`
- `database/migrations/001_create_tables.sql`
- `config/security.php`

The limiter stores counters in the `rate_limits` database table. Public API traffic is limited by IP address. Authenticated API traffic is limited by both IP address and authenticated user ID.

Configurable values:

```env
RATE_LIMIT_REQUESTS=100
RATE_LIMIT_WINDOW_SECONDS=60
LOGIN_RATE_LIMIT_REQUESTS=10
```

Response headers:

```http
X-RateLimit-Limit: 100
X-RateLimit-Remaining: 72
X-RateLimit-Reset: 1777487352
```

When the quota is exceeded:

```http
HTTP/1.1 429 Too Many Requests
Retry-After: 31
```

Why this matters: login brute force, credential stuffing, scraping, and accidental traffic spikes become bounded. The implementation fails closed with `503` if the limiter storage is unavailable, because silently disabling rate limits is unsafe for a public API.

## 3. Authentication and Authorization

Implementation files:

- `app/Core/TokenService.php`
- `app/Core/ApiGuard.php`
- `app/Controllers/ApiController.php`
- `config/security.php`

Clients authenticate through:

```http
POST /api/login
```

The response contains a short-lived signed bearer token. Protected routes require:

```http
Authorization: Bearer <token>
```

Role examples:

- Customer-only: `POST /api/appointments`, `GET /api/appointments/mine`
- Admin-only: `GET /api/admin/appointments`, `POST /api/admin/appointments/update`
- Shared: `GET /api/me`

Unauthenticated requests return:

```http
HTTP/1.1 401 Unauthorized
```

Authenticated users with the wrong role return:

```http
HTTP/1.1 403 Forbidden
```

Secrets are read from the environment:

```env
JWT_SECRET=change-this-to-a-long-random-production-secret
JWT_ISSUER=carequeue-api
JWT_TTL_MINUTES=60
```

Why this matters: attackers cannot access private customer data or admin operations simply by calling URLs. Every protected request is independently verified, which is required for stateless APIs used by frontend applications.

## 4. Strict CORS

Implementation files:

- `app/Core/Cors.php`
- `config/security.php`

Allowed origins are explicit:

```env
CORS_ALLOWED_ORIGINS=http://localhost:3000,http://localhost:5173
CORS_ALLOWED_METHODS=GET,POST,PUT,PATCH,DELETE,OPTIONS
CORS_ALLOWED_HEADERS=Authorization,Content-Type,Accept,X-Requested-With
CORS_ALLOW_CREDENTIALS=true
```

Allowed requests receive:

```http
Access-Control-Allow-Origin: http://localhost:3000
Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS
Access-Control-Allow-Headers: Authorization, Content-Type, Accept, X-Requested-With
Access-Control-Allow-Credentials: true
Vary: Origin
```

Untrusted browser origins receive:

```http
HTTP/1.1 403 Forbidden
```

Why this matters: malicious websites cannot use a victim browser as a bridge into authenticated API calls. Wildcard origins are avoided because this API supports authentication.

## 5. Working API Prototype

Start PHP:

```bash
php -S localhost:8000 -t public
```

Login as customer:

```bash
curl -i -X POST http://localhost:8000/api/login \
  -H "Origin: http://localhost:3000" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"customer@carequeue.test\",\"password\":\"Customer@123\",\"role\":\"customer\"}"
```

Create an appointment:

```bash
curl -i -X POST http://localhost:8000/api/appointments \
  -H "Origin: http://localhost:3000" \
  -H "Authorization: Bearer YOUR_CUSTOMER_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"name\":\"Rohan Customer\",\"email\":\"customer@carequeue.test\",\"phone\":\"+91 98765 43210\",\"preferred_datetime\":\"2026-05-05T10:30\",\"reason\":\"Need a secure API appointment flow review.\"}"
```

Try admin data with a customer token:

```bash
curl -i http://localhost:8000/api/admin/appointments \
  -H "Origin: http://localhost:3000" \
  -H "Authorization: Bearer YOUR_CUSTOMER_TOKEN"
```

Expected result: `403 Forbidden`.

Try without a token:

```bash
curl -i http://localhost:8000/api/me \
  -H "Origin: http://localhost:3000"
```

Expected result: `401 Unauthorized`.

Try from an untrusted origin:

```bash
curl -i http://localhost:8000/api/me \
  -H "Origin: https://evil.example" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Expected result: `403 Forbidden`.

## 6. Additional Hardening Recommendations

- Run only over HTTPS in production.
- Store tokens in memory or secure platform storage, not localStorage for high-risk frontends.
- Add refresh-token rotation if sessions need to last longer than the access-token TTL.
- Add audit logs for admin status changes.
- Add account lockout or step-up verification after repeated failed login attempts.
- Put MySQL and PHP behind private networking where possible.
- Add centralized monitoring for `401`, `403`, `429`, and `5xx` spikes.
