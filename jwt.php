<?php
// config/jwt.php

class JWTConfig {
    // ⚠️  Change this to a long, random secret in production!
    const SECRET_KEY  = "IPT1_Super$ecretKey_2025!@#ChangeMe";
    const ALGORITHM   = "HS256";
    const EXPIRY_SECS = 3600;          // 1 hour
    const ISSUER      = "jwt-auth-api";
    const AUDIENCE    = "ipt1-students";
}
