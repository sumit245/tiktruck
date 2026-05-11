# API Requirements for Trucker ERP Login

This document lists backend APIs required by the current login UI and upcoming production auth flow.
Current UI routes directly to `/dashboard` without authentication logic, but these APIs are required for integration.

## 1) Login / Authenticate

- **Endpoint**: `POST /api/v1/auth/login`
- **Purpose**: Validate trucker credentials and create authenticated session/token.
- **Called from**: Login form submit action.
- **Headers**:
  - `Content-Type: application/json`
  - `Accept: application/json`
  - `X-Client-Platform: web` (recommended)
- **Request Body**:
  - `identifier` (string, required): work email or mobile number.
  - `password` (string, required): account password.
  - `remember` (boolean, optional): longer session duration if `true`.
- **Success (200)**:
  - `access_token` (string)
  - `refresh_token` (string, optional if cookie-based refresh is used)
  - `token_type` (string, example: `Bearer`)
  - `expires_in` (number, seconds)
  - `user` object:
    - `id`, `name`, `role`, `email`, `mobile`, `status`
  - `redirect_to` (string, optional, default `/dashboard`)
- **Failure**:
  - `401` invalid credentials
  - `423` account locked
  - `429` rate limited
  - `422` validation errors
- **UI Expectation**:
  - Human-readable error message in `message`.
  - Field errors in `errors.identifier` and/or `errors.password`.

## 2) Refresh Session / Token

- **Endpoint**: `POST /api/v1/auth/refresh`
- **Purpose**: Issue new access token when current token expires.
- **Called from**: Auth interceptor/background token refresh.
- **Headers**:
  - `Accept: application/json`
  - `Authorization: Bearer <refresh_or_access_token>` (based on selected model)
- **Request Body**:
  - `refresh_token` (string, required if not sent via cookie/header)
- **Success (200)**:
  - `access_token`, `expires_in`, `token_type`
- **Failure**:
  - `401` refresh token invalid/expired
- **UI Expectation**:
  - On refresh failure, clear local session and route to `/`.

## 3) Current Authenticated User

- **Endpoint**: `GET /api/v1/auth/me`
- **Purpose**: Fetch logged-in trucker profile and role data for UI bootstrapping.
- **Called from**: App startup after successful login or page refresh.
- **Headers**:
  - `Accept: application/json`
  - `Authorization: Bearer <access_token>`
- **Success (200)**:
  - `user` object:
    - `id`, `name`, `role`, `permissions[]`, `email`, `mobile`, `avatar_url`, `status`
- **Failure**:
  - `401` unauthenticated
  - `403` authenticated but not allowed for trucker ERP scope

## 4) Logout

- **Endpoint**: `POST /api/v1/auth/logout`
- **Purpose**: Revoke current session/token and close user session.
- **Called from**: Logout action in header/profile menu.
- **Headers**:
  - `Accept: application/json`
  - `Authorization: Bearer <access_token>`
- **Request Body**:
  - Optional `all_devices` (boolean): revoke sessions across all devices if true.
- **Success (200)**:
  - `message` (string)
- **Failure**:
  - `401` unauthenticated or token already invalid
- **UI Expectation**:
  - Always clear local auth state and redirect to `/`.

## 5) Forgot Password (Initiate Reset)

- **Endpoint**: `POST /api/v1/auth/forgot-password`
- **Purpose**: Start password reset flow for email/mobile-based account recovery.
- **Called from**: “Forgot password?” link/form.
- **Headers**:
  - `Content-Type: application/json`
  - `Accept: application/json`
- **Request Body**:
  - `identifier` (string, required): registered email or mobile.
  - `channel` (string, optional): `email` or `sms`.
- **Success (200)**:
  - `message` (generic success message to avoid account enumeration)
  - `reset_flow` (optional metadata for UI)
- **Failure**:
  - `422` validation errors
  - `429` rate limited
- **UI Expectation**:
  - Same success response regardless of whether account exists.

## 6) Reset Password (Complete Reset)

- **Endpoint**: `POST /api/v1/auth/reset-password`
- **Purpose**: Complete reset after user receives OTP/reset token.
- **Request Body**:
  - `identifier` (string, required)
  - `token` or `otp` (string, required)
  - `new_password` (string, required)
  - `new_password_confirmation` (string, required)
- **Success (200)**:
  - `message` and optional login token payload
- **Failure**:
  - `400` invalid/expired token
  - `422` validation errors

## Security and Session Requirements

- Access token expiry should be short (example: 15-30 minutes).
- Refresh token/session expiry should be longer and revocable.
- Rate limit login and forgot-password endpoints.
- Return uniform auth error shapes:
  - `message` (string)
  - `errors` (object, optional per-field details)
  - `code` (machine-readable error code, recommended)

## Frontend Integration Notes

- UI will submit `identifier`, `password`, and `remember` from login page.
- On successful `login`, frontend routes user to `/dashboard`.
- Route guards should use `auth/me` to validate session on reload.
- If API returns `403` for non-trucker roles, UI should show access-denied state and logout option.
