#!/bin/bash

# Remove hardcoded Stripe/PayMongo secrets from all commits
find . -name "*.php" -type f ! -path "./.git/*" -print0 | xargs -0 sed -i 's/sk_test_[A-Za-z0-9]\{20,\}//g'
find . -name "*.php" -type f ! -path "./.git/*" -print0 | xargs -0 sed -i 's/"sk_test_[^"]*"/getenv("PAYMONGO_SECRET_KEY")/g'
find . -name "*.php" -type f ! -path "./.git/*" -print0 | xargs -0 sed -i "s/'sk_test_[^']*'/getenv('PAYMONGO_SECRET_KEY')/g"
