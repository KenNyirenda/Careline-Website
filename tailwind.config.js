module.exports = {
  content: ['./**/*.{html,js,php}'],
  purge: [],
  darkMode: false, // or 'media' or 'class'
  theme: {
    screens:{
      sm:'480px',
      md:'768px',
      lg:'976px',
      xl:'1440px',
    },  
    extend: {
      colors:{
        carelineBlue: 'hsl(259, 73%, 28%)',
        carelineBrightBlue: 'hsl(259, 73%, 35%)',
        carelineGreen: 'hsl(168, 100%, 42%)',
        carelineGradientGreen: 'hsl(168, 60%, 42%)',
        carelineBrightGreen: 'hsl(168, 100%, 47%)',
        carelineWhite: 'hsl(0, 0%, 85%)',
        carelinePaleWhite: 'hsla(0, 0%, 85%, 0.6)',
      },
      backgroundImage: {
        'careline-gradient': 'linear-gradient(90deg, var(--tw-gradient-stops))',
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
    },
  },
  variants: {
    extend: {},
  },
  plugins: [],
}
