/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./public/*.html"
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        primary: '#553921',
        secondary: '#816c55',
        accent: '#976b29',
        light: '#f4eac4',
        dark: '#221400',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        serif: ['Baskervville', 'serif'],
      },
      container: {
        center: true,
        padding: '1rem',
        screens: {
          sm: '100%',
          md: '100%',
          lg: '1024px',
          xl: '1280px',
        },
      },
    },
  },
  variants: {
    extend: {
      opacity: ['disabled'],
      backgroundColor: ['active'],
      textColor: ['active'],
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
  ],
}
