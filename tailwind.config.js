/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        bg: '#FAFAF7',
        panel: '#FFFFFF',
        ink: '#0E1410',
        ink2: '#3A423D',
        muted: '#7A8079',
        hair: '#E6E6DF',
        green: {
          DEFAULT: '#0A4D2E',
          light: '#DFF5E6',
        },
        yellow: {
          DEFAULT: '#F5C542',
          soft: '#FEF7D8',
        },
        accent: '#16A34A',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
      },
      letterSpacing: {
        'tight-1': '-1px',
        'tight-2': '-1.6px',
        'tight-3': '-2.5px',
      },
      borderRadius: {
        'sm-token': '6px',
        'md-token': '8px',
        'lg-token': '10px',
        'xl-token': '12px',
        '2xl-token': '16px',
      },
      boxShadow: {
        'e1': '0 1px 2px rgba(14,20,16,0.04), 0 1px 3px rgba(14,20,16,0.06)',
        'e2': '0 4px 6px -2px rgba(14,20,16,0.05), 0 8px 16px -4px rgba(14,20,16,0.08)',
        'e3': '0 12px 24px -8px rgba(14,20,16,0.12), 0 24px 48px -12px rgba(14,20,16,0.18)',
      },
      maxWidth: {
        'page': '1280px',
      },
      spacing: {
        '0.5': '2px',
      },
    },
  },
  plugins: [],
};
