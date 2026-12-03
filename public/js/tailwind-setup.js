if (typeof tailwind !== 'undefined') {
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    display: ['Plus Jakarta Sans', 'sans-serif'],
                }
            }
        }
    };
}

// Terapkan tema tersimpan sebelum halaman dirender
if (localStorage.getItem('dompetku_theme_v1') === 'dark') {
    document.documentElement.classList.add('dark');
}