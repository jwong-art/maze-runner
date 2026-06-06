import { mkdir, readFile, writeFile } from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const projectRoot = path.resolve(__dirname, "..", "..");
const desktopRoot = path.resolve(__dirname, "..");
const sourcePath = path.join(projectRoot, "index.php");
const outputDir = path.join(desktopRoot, "app");
const outputPath = path.join(outputDir, "index.html");

const php = await readFile(sourcePath, "utf8");
const versionMatch = php.match(/\$appVersion\s*=\s*'([^']+)'/);
const version = versionMatch ? versionMatch[1] : "0.0.0";

let html = php
  .replace(/^<\?php[\s\S]*?\?>\s*/, "")
  .replace(
    /const seed = <\?php echo json_encode\(\(string\) \$seed\); \?>;/,
    "const seed = String(Math.floor(Math.random() * Number.MAX_SAFE_INTEGER) + 1);"
  )
  .replace(
    /const appVersion = <\?php echo json_encode\(\$appVersion\); \?>;/,
    `const appVersion = ${JSON.stringify(version)};`
  );

if (html.includes("<?php")) {
  throw new Error("Renderer preparation left PHP code in the generated HTML.");
}

await mkdir(outputDir, { recursive: true });
await writeFile(outputPath, html, "utf8");
console.log(`Generated ${path.relative(projectRoot, outputPath)} for v${version}`);
