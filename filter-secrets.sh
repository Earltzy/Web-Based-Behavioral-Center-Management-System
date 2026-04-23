#!/bin/sh
# Clean secrets from repository

for file in $(find . -name "*.php" -type f); do
  sed -i 's/sk_test_[A-Za-z0-9]\{20,\}/getenv("PAYMONGO_SECRET_KEY")/g' "$file"
  sed -i "s/\$secret_key = \"sk_test[^\"]*\";/\$secret_key = getenv(\"PAYMONGO_SECRET_KEY\");/g" "$file"
done
