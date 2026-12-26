/*
 * Age Verification API — Node.js example (Node 18+, no dependencies).
 *
 * Get a key from RapidAPI or api.market (both have a free tier), then:
 *   export API_KEY="your_key_here"
 *   node node_example.js https://example.com/selfie.jpg
 */
import { readFile } from "node:fs/promises";

const API_KEY = process.env.API_KEY;
if (!API_KEY) throw new Error("set API_KEY first");
const BASE = "https://prod.api.market/api/v1/northgate-ai/age-verification-ai";

async function estimateFromUrl(imageUrl) {
  const resp = await fetch(`${BASE}/v1/estimate`, {
    method: "POST",
    headers: { "x-api-market-key": API_KEY, "Content-Type": "application/json" },
    body: JSON.stringify({ image_url: imageUrl }),
  });
  if (!resp.ok) throw new Error(`HTTP ${resp.status}: ${await resp.text()}`);
  return resp.json();
}

async function estimateFromFile(path) {
  const form = new FormData();
  form.append("image", new Blob([await readFile(path)]), "image.jpg");
  const resp = await fetch(`${BASE}/v1/estimate`, {
    method: "POST",
    headers: { "x-api-market-key": API_KEY },
    body: form,
  });
  if (!resp.ok) throw new Error(`HTTP ${resp.status}: ${await resp.text()}`);
  return resp.json();
}

const arg = process.argv[2] ?? "selfie.jpg";
const result = arg.startsWith("http") ? await estimateFromUrl(arg) : await estimateFromFile(arg);

if (!result.face_detected) {
  console.log("No face detected in the image.");
} else {
  console.log(`Estimated age: ${result.estimated_age} (${result.age_range})`);
  console.log(`Confidence:    ${result.confidence}`);
  console.log(`Over 18:       ${result.over_18}`);
  console.log(`Over 21:       ${result.over_21}`);
}
