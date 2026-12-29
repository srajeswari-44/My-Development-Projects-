// const defaultTheme = require('tailwindcss/defaultTheme')

// const fontFamily = defaultTheme.fontFamily;
// fontFamily['sans'] = [
//   'Roboto', // <-- Poppins is a default sans font now
// ];

// let c1 = '#FE5B35'
// let c2 = '#F8F8FA'
// let c3 = '#E3F1EB'
// let c4 = '#1C4637'
// let c5 = '#758580'
// let c6 = '#FFFFFF'
// let c7 = '#EFEFEF'
// let c8 = '#16392B'
// let c9 = '#9BA5A4'
// let c10 = '#FEF3EA'
// let c11 = '#fde0e0'
// let c12 = '#ee6969'
// let c13 = '#FFB85F'; // Orange-300
// let c14 = '#FF9233'; // Orange-400
// let c15 = "#FFF3EA"
// let c16 = "#FF7A1A"


// let colors = {
//   'body': {
//     DEFAULT: c6,
//     'dark': c1,
//     'error': c11,
//     'border': c7,
//     'border-error': c12,
//     'border-dark': c1,
//     'text-dark': c8,
//     'text-light': c9,
//     'orange-300': c13,
//     'orange-400': c14,
//     "doc-bgcolor": c15,
//     "dark-orange": c16
//   },
//   'button-dark': {
//     DEFAULT: c1,
//     'hover': c10
//   },
//   'section': {
//     'light': c2,
//     'highlight': c10
//   },
//   'menu': {
//     'side': c2,
//     'selected': c3,
//     'selected-dark': c1,
//     'hover': c3,
//     'selected-text': c4,
//     'unselected-text': c5
//   },
//   'pink': {
//     'solid': '#FF3F6B',
//     'hover': '#E93D67'
//   },
//   'green': {
//     'primary': '#00A685'
//   },
//   primary_gray: {
//     DEFAULT: '#F4F2EE'
//   },
//   info_block: {
//     DEFAULT: '#EDEDED'
//   },
//   primary_green: {
//     DEFAULT: "#006edc"
//   },
//   primary_green_light: {
//     DEFAULT: "#A1DCD8"
//   },
//   navbar: {
//     DEFAULT: "#FAFBFC",
//   },
//   sidenavbar: {
//     DEFAULT: "#FAFBFC"
//   },
//   sidenavbar_selected: {
//     DEFAULT: "#eaeef2"
//   }
// }
// module.exports = {
//   content: [
//     './pages/**/*.{js,ts,jsx,tsx}',
//     './components/**/*.{js,ts,jsx,tsx}',
//   ],
//   theme: {
//     fontFamily: fontFamily,
//     extend: {
//       fontFamily: {
//         robotoserif: ['Roboto Serif', 'sans-serif'],
//         robotsans: ['Roboto', 'sans-serif'],
//         // poppins: ['Poppins', 'sans-serif'],
//         sans: ['Poppins', ...defaultTheme.fontFamily.sans],
//         ubuntu: ['Ubuntu', 'sans-serif']
//       },
//       // colors: colors,
//       colors:{
//        "dark-orange": c16
//       },
//       backgroundColor: {
//         'doc-bgcolor': c15,
//         'orange-300': c13,
//         'orange-400': c14,
//         "dark-orange": c16
//       },
//       borderColor: {
//         'orange-300': c13,
//         'orange-400': c14,
//       },
//     },
//   },
//   plugins: [
//     require('tailwind-scrollbar-hide')
//   ],
// }

const defaultTheme = require('tailwindcss/defaultTheme')
module.exports = {
  content: [
    "./pages/**/*.{js,ts,jsx,tsx}",
    "./components/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

// Remove this problematic section:
// const fontFamily = defaultTheme.fontFamily;
// fontFamily['sans'] = [
//   'Roboto', // <-- This was overriding your Poppins font
// ];

let c1 = '#FE5B35'
let c2 = '#F8F8FA'
let c3 = '#E3F1EB'
let c4 = '#1C4637'
let c5 = '#758580'
let c6 = '#FFFFFF'
let c7 = '#EFEFEF'
let c8 = '#16392B'
let c9 = '#9BA5A4'
let c10 = '#FEF3EA'
let c11 = '#fde0e0'
let c12 = '#ee6969'
let c13 = '#FFB85F'; // Orange-300
let c14 = '#FF9233'; // Orange-400
let c15 = "#FFF3EA"
let c16 = "#FF7A1A"

let colors = {
  'body': {
    DEFAULT: c6,
    'dark': c1,
    'error': c11,
    'border': c7,
    'border-error': c12,
    'border-dark': c1,
    'text-dark': c8,
    'text-light': c9,
    'orange-300': c13,
    'orange-400': c14,
    "doc-bgcolor": c15,
    "dark-orange": c16
  },
  'button-dark': {
    DEFAULT: c1,
    'hover': c10
  },
  'section': {
    'light': c2,
    'highlight': c10
  },
  'menu': {
    'side': c2,
    'selected': c3,
    'selected-dark': c1,
    'hover': c3,
    'selected-text': c4,
    'unselected-text': c5
  },
  'pink': {
    'solid': '#FF3F6B',
    'hover': '#E93D67'
  },
  'green': {
    'primary': '#00A685'
  },
  primary_gray: {
    DEFAULT: '#F4F2EE'
  },
  info_block: {
    DEFAULT: '#EDEDED'
  },
  primary_green: {
    DEFAULT: "#006edc"
  },
  primary_green_light: {
    DEFAULT: "#A1DCD8"
  },
  navbar: {
    DEFAULT: "#FAFBFC",
  },
  sidenavbar: {
    DEFAULT: "#FAFBFC"
  },
  sidenavbar_selected: {
    DEFAULT: "#eaeef2"
  }
}

module.exports = {
  content: [
    './pages/**/*.{js,ts,jsx,tsx}',
    './components/**/*.{js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      fontFamily: {
        // Set Poppins as the default sans font
        sans: ['Poppins', ...defaultTheme.fontFamily.sans],
        robotoserif: ['Roboto Serif', 'serif'],
        robotsans: ['Roboto', 'sans-serif'],
        ubuntu: ['Ubuntu', 'sans-serif']
      },
      colors: colors, // Use your complete colors object
      backgroundColor: {
        'doc-bgcolor': c15,
        'orange-300': c13,
        'orange-400': c14,
        "dark-orange": c16
      },
      borderColor: {
        'orange-300': c13,
        'orange-400': c14,
      },
    },
  },
  plugins: [
    require('tailwind-scrollbar-hide')
  ],
}