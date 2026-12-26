"""
Age Verification API — Python example.

Get a key from RapidAPI or api.market (both have a free tier), then:
    export API_KEY="your_key_here"
    python python_example.py selfie.jpg
"""
import os
import sys
import requests

API_KEY = os.environ["API_KEY"]
BASE = "https://prod.api.market/api/v1/northgate-ai/age-verification-ai"


def estimate_from_file(path: str) -> dict:
    with open(path, "rb") as fh:
        resp = requests.post(
            f"{BASE}/v1/estimate",
            headers={"x-api-market-key": API_KEY},
            files={"image": fh},
            timeout=30,
        )
    resp.raise_for_status()
    return resp.json()


def estimate_from_url(image_url: str) -> dict:
    resp = requests.post(
        f"{BASE}/v1/estimate",
        headers={"x-api-market-key": API_KEY},
        json={"image_url": image_url},
        timeout=30,
    )
    resp.raise_for_status()
    return resp.json()


if __name__ == "__main__":
    arg = sys.argv[1] if len(sys.argv) > 1 else "selfie.jpg"
    result = estimate_from_url(arg) if arg.startswith("http") else estimate_from_file(arg)

    if not result["face_detected"]:
        print("No face detected in the image.")
    else:
        print(f"Estimated age: {result['estimated_age']} ({result['age_range']})")
        print(f"Confidence:    {result['confidence']}")
        print(f"Over 18:       {result['over_18']}")
        print(f"Over 21:       {result['over_21']}")
