/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: "#0053B7",
        secondary: "#D61261",
        accent: "#F8F9FA",
      },
    },
  },
  plugins: [],
}