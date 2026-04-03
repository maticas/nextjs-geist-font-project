#!/usr/bin/env bash
set -euo pipefail

OUTPUT="instructorpickleball_argentina.zip"

zip -r "$OUTPUT" \
  config.php \
  auth.php \
  login.php \
  register.php \
  logout.php \
  index.php \
  checkout.php \
  webhook_mp.php \
  dashboard.php \
  admin.php \
  schema.sql

echo "ZIP generado: $OUTPUT"
