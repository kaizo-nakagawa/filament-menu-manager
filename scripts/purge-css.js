import fs from 'fs';
import path from 'path';
import { execSync } from 'child_process';

// Read the Vite manifest to get the actual CSS filename
const manifestPath = './resources/dist/.vite/manifest.json';
const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));

// Find the CSS file in the manifest
let cssFile = null;
for (const [key, value] of Object.entries(manifest)) {
    if (value.css && value.css.length > 0) {
        cssFile = value.css[0];
        break;
    }
}

if (cssFile) {
    console.log(`Purging CSS file: ${cssFile}`);
    
    // Run the filament-purge command
    try {
        const result = execSync(`npx filament-purge -i resources/dist/${cssFile} -o resources/dist/${cssFile}`, {
            stdio: 'inherit',
            encoding: 'utf-8'
        });
        console.log('CSS purged successfully!');
    } catch (error) {
        console.error('Error running filament-purge:', error.message);
    }
} else {
    console.log('No CSS file found in manifest to purge');
}