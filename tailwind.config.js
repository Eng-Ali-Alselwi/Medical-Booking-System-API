/** @type {import(\'tailwindcss\').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: \'#f0f9ff\',
          100: \'#e0f2fe\',
          200: \'#bae6fd\',
          300: \'#7dd3fc\',
          400: \'#38bdf8\',
          500: \'#0ea5e9\',
          600: \'#0284c7\',
          700: \'#0369a1\',
          800: \'#075985\',
          900: \'#0c4a6e\',
        },
        medical: {
          blue: \'#2563eb\',
          green: \'#16a34a\',
          red: \'#dc2626\',
          gray: \'#6b7280\',
        }
      },
      fontFamily: {
        \'arabic\': [\'Noto Sans Arabic\', \'Arial\', \'sans-serif\'],
      },
    },
  },
  plugins: [
    require(\'@tailwindcss/forms\'),
  ],
  direction: \'rtl\',
}


