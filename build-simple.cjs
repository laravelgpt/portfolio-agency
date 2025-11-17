const fs = require('fs');
const path = require('path');

// Create build directory
const buildDir = 'public/build';
if (!fs.existsSync(buildDir)) {
    fs.mkdirSync(buildDir, { recursive: true });
}

// Copy CSS files
const cssFiles = [
    'public/css/styles.css',
    'public/css/glassmorphism.css'
];

const jsFiles = [
    'public/js/scripts.js',
    'public/js/theme-toggle.js'
];

// Copy CSS files
cssFiles.forEach(file => {
    if (fs.existsSync(file)) {
        const fileName = path.basename(file);
        fs.copyFileSync(file, path.join(buildDir, fileName));
        console.log(`Copied ${fileName}`);
    }
});

// Copy JS files
jsFiles.forEach(file => {
    if (fs.existsSync(file)) {
        const fileName = path.basename(file);
        fs.copyFileSync(file, path.join(buildDir, fileName));
        console.log(`Copied ${fileName}`);
    }
});

// Create a simple app.css
const appCss = `
/* App CSS */
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto+Slab:wght@400;100;300;700&display=swap');

body {
    font-family: 'Roboto Slab', serif;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Montserrat', sans-serif;
}
`;

fs.writeFileSync(path.join(buildDir, 'app.css'), appCss);
console.log('Created app.css');

// Create a simple app.js
const appJs = `
// App JS
console.log('Portfolio app loaded');

// Theme functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded');
});
`;

fs.writeFileSync(path.join(buildDir, 'app.js'), appJs);
console.log('Created app.js');

console.log('Build completed successfully!');
