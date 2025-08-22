#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
LOGIN_SCRIPT="$PROJECT_ROOT/api/login.php"

run_test() {
  local docroot="$1"
  echo "Testing with DOCUMENT_ROOT=$docroot"
  output=$(echo '{"role":"invalid"}' | DOCUMENT_ROOT="$docroot" REQUEST_METHOD=POST php "$LOGIN_SCRIPT")
  echo "$output" | grep -q '"message":"Invalid role."'
}

run_test "/tmp/fake1"
run_test "/var/www/html"

echo "Login integration tests passed."

