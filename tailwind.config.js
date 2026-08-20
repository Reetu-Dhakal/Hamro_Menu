/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        cream: '#FFFDF1',
        'cream-dark': '#F5ECD7',
        amber: {
          light: '#FFCE99',
          DEFAULT: '#FF9644',
          dark: '#E8830A',
        },
        brown: {
          light: '#8B5E34',
          DEFAULT: '#562F00',
          dark: '#3D2100',
        },
        olive: {
          light: '#EEE0CC',
          DEFAULT: '#607456',
          dark: '#4A5A42',
          darker: '#3A4832',
        },
      },
      fontFamily: {
        serif: ['Playfair Display', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
