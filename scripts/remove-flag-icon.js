#!/usr/bin/env node

/**
 * Post-install script to remove deprecated flag-icon-css package
 * This package is a nested dependency of admin-lte but is not used in the application
 */

import { rmSync } from 'fs';
import { join } from 'path';
import { fileURLToPath } from 'url';
import { dirname } from 'path';

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);
const projectRoot = join(__dirname, '..');
const flagIconPath = join(projectRoot, 'node_modules', 'admin-lte', 'node_modules', 'flag-icon-css');

try {
    rmSync(flagIconPath, { recursive: true, force: true });
    console.log('✅ Removed deprecated flag-icon-css package');
} catch (error) {
    // Silently fail if the package doesn't exist or can't be removed
    // This is expected if the package wasn't installed or was already removed
}

