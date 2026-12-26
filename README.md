# Age Verification API — estimate age from a photo

Privacy-preserving **age verification / age estimation API**. Send one photo, get back an
estimated age, a confidence score, an age range, and `over_18` / `over_21` flags. The image is
analysed in memory and never stored (`pii_stored` is always `false`).

This is **age estimation, not identity verification** — no ID-document upload, no face database,
no biometric enrolment. You get an estimate and a confidence score, and you choose your own
threshold.

> Built for the wave of age-assurance law — UK Online Safety Act, EU DSA, US state laws
> (California AB 1043, Texas, Utah). Any site serving alcohol, vaping, gambling, adult or other
> 18+ content now has a duty to check age. This is the self-serve, pay-as-you-go API for that —
> no sales call, no enterprise contract.

## Get a key

Subscribe on **[api.market](https://api.market/store/northgate-ai/age-verification-ai)** (there is a
free tier) and use the key it gives you.

## Quick start

### api.market

```bash
curl -X POST 'https://prod.api.market/api/v1/northgate-ai/age-verification-ai/v1/estimate' \
  -H 'x-api-market-key: YOUR_KEY' \
  -F 'image=@selfie.jpg'
```

### RapidAPI

```bash
curl -X POST 'https://<your-rapidapi-host>/v1/estimate' \
  -H 'X-RapidAPI-Key: YOUR_KEY' \
  -F 'image=@selfie.jpg'
```

You can send the image three ways: a multipart `image` file, a JSON `image_url`, or a JSON
`image_base64`. Max 5 MB.

### Response

```json
{
  "estimated_age": 23.6,
  "confidence": 0.72,
  "age_range": "18-30",
  "over_18": true,
  "over_21": true,
  "face_detected": true,
  "model_version": "agenet-2",
  "pii_stored": false
}
```

A photo with no face returns `"face_detected": false`. A request with no image returns `400`.

## Code examples

Landing page: <https://chrtsouk.github.io/age-verification-api/>

Full, runnable examples are in [`examples/`](examples/):

- [`curl.sh`](examples/curl.sh)
- [`python_example.py`](examples/python_example.py)
- [`node_example.js`](examples/node_example.js)
- [`php_example.php`](examples/php_example.php)

## Endpoint

### `POST /v1/estimate`

| Field | In | Type | Required | Notes |
|---|---|---|---|---|
| `image` | multipart form | file | one of the three | JPEG, PNG or WebP, up to 5 MB |
| `image_url` | JSON body | string | one of the three | public URL to the image |
| `image_base64` | JSON body | string | one of the three | base64-encoded image bytes |

Response fields:

| Field | Type | Meaning |
|---|---|---|
| `estimated_age` | number | estimated age in years |
| `confidence` | number | 0–1 confidence in the estimate |
| `age_range` | string | human-readable range, e.g. `18-30` |
| `over_18` | boolean | estimate is at or above 18 |
| `over_21` | boolean | estimate is at or above 21 |
| `face_detected` | boolean | `false` when no face is found |
| `model_version` | string | model used for the estimate |
| `pii_stored` | boolean | always `false` — nothing is kept |

### Status codes

| Code | Meaning |
|---|---|
| 200 | success, result in the body |
| 400 | no image, or the image could not be read |
| 401 | missing or invalid key |
| 403 | key has no active plan for this endpoint |
| 429 | over your plan's rate or quota |
| 5xx | retry once, then contact support |

## How it works

A dedicated face detector runs first, so a person sitting back from the camera is handled
correctly instead of being confidently misjudged. The most prominent face is then passed to the
age model. Everything runs in memory; the image is dropped as soon as the response is built.

## Accuracy (measured, not marketing)

Evaluated on 2,368 held-out faces (`agenet-2`):

- Mean absolute error: **5.8 years**
- No-face rate: 0.17%
- At a Challenge-25 threshold, minor false-pass: 3.8%
- Known limitation: the clean-pass rate varies by group (documented, not hidden). Treat every
  output as an estimate with a confidence score, and escalate borderline cases to a stronger
  check.

## FAQ

**Is this ID verification?** No. It estimates age from a face. There is no document check and no
face is stored.

**Is the image stored?** No. It is analysed in memory and `pii_stored` is always `false`.

**Am I charged for failed calls?** No. Only successful `2xx` responses are billed.

**What does it cost?** On api.market: a free trial of 50 calls, then pay-as-you-go at **$0.002
per successful call** with no monthly fee — you are billed only for successful `2xx` responses.
See the marketplace links above for current pricing.

**Does it help with the UK Online Safety Act and US state age rules?** Facial age estimation is
one of the methods regulators accept as part of age assurance under the UK Online Safety Act, and
it supports the age gating required by US state laws for adult content. Pair it with an ID check
for high-risk cases.

## License

Code examples in this repository: [MIT](LICENSE). The hosted API is a commercial service billed
through the marketplaces above.
