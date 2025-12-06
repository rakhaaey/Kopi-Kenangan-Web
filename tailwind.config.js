module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/**/*.vue'
  ],
  theme: {
    extend: {
      colors: {
        primary: '#6B3FA0', // brand purple
        accent: '#F9A825'   // accent
      },
      borderRadius: {
        '2xl': '1rem'
      }
    }
  },
  plugins: []
}
