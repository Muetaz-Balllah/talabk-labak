/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/views/**/*.blade.php",
  ],
  theme: {
    extend: {
      fontFamily: {
        cairo: ['Cairo', 'sans-serif'],
      },
      colors: {
        primary: {
          blue: '#6FA8DC',
          light: '#A4C8E1',
        },
        mint: '#93C47D',
        beige: '#F4E8D8',
      },
    },
  },
  plugins: [],
};
