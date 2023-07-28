module.exports = {
 content: require('fast-glob').sync([
    'source/**/*.{blade.php,blade.md,md,html,vue}',
    '!source/**/_tmp/*' // exclude temporary files
  ],{ dot: true }),
  theme: {
    extend: {
			colors: {
				creme: '#e4e3e1',
				lightCreme: '#ebebeb',
				textGray: '#404040'
			},
			fontFamily: {
				cormorant: ["Cormorant", "serif"],
				roxborough: ["Roxborough CF Light", "serif"],
				afrah: ["Afrah", "serif"],
			}
		},
  },
  plugins: [],
};
