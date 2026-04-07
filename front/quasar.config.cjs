/* eslint-env node */
const { configure } = require('quasar/wrappers');

module.exports = configure(function (ctx) {
  return {
    supportTS: false,
    boot: ['axios'],
    css: ['app.scss'],
    extras: [
      'material-icons-outlined',
      'roboto-font',
      'material-icons',
    ],
    build: {
      vueRouterMode: 'history',
      chainWebpack (chain) {}, 
      env: {
        API: ctx.dev ? 'http://localhost:8000/api/' : 'https://bsanpablo.tuprogam.com/api/',
      }
    },
    devServer: {
      server: { type: 'http' },
      port: 8080,
      open: true 
    },
    framework: {
      config: {},
      lang: 'es',
      plugins: ['Notify', 'Loading', 'Dialog', 'LocalStorage']
    },
    pwa: {
      workboxPluginMode: 'GenerateSW',
      manifest: {
        name: `Tornaguia App`,
        short_name: `Tornaguia`,
        icons: [ { src: 'logo.png', sizes: '128x128', type: 'image/png' } ]
      }
    }
  }
});