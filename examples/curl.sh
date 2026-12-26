#!/usr/bin/env bash
# Age Verification API — curl examples
# Get a key from RapidAPI or api.market (both have a free tier), then export it:
#   export API_KEY="your_key_here"

set -euo pipefail
: "${API_KEY:?set API_KEY first}"

# --- api.market -------------------------------------------------------------
BASE="https://prod.api.market/api/v1/northgate-ai/age-verification-ai"

# 1) upload a file
curl -sS -X POST "$BASE/v1/estimate" \
  -H "x-api-market-key: $API_KEY" \
  -F "image=@selfie.jpg"
echo

# 2) by public image URL
curl -sS -X POST "$BASE/v1/estimate" \
  -H "x-api-market-key: $API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"image_url":"https://example.com/selfie.jpg"}'
echo

# --- RapidAPI ---------------------------------------------------------------
# Same request, different host + header name:
#   curl -sS -X POST "https://<your-rapidapi-host>/v1/estimate" \
#     -H "X-RapidAPI-Key: $API_KEY" \
#     -F "image=@selfie.jpg"
