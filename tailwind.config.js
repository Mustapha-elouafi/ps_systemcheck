/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./views/**/*.tpl",
    "./views/**/*.php",
    "./**/*.php"
  ],
  theme: {
    extend: {
      colors: {
        'ps-blue': '#25b9d7',
        'ps-dark': '#363a41',
      }
    },
  },
  plugins: [],
}
