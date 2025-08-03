const Encore = require('@symfony/webpack-encore');


Encore
    .setOutputPath('public/build/')
    .setPublicPath('/build')
    
    // Entrées JS
    .addEntry('app', './assets/app.js')
    .addEntry('landing', './assets/js/landing.js')
    .addEntry('timer', './assets/js/timer.js')
    
    // Entrées CSS
    .addStyleEntry('base', './assets/styles/base.css')
    .addStyleEntry('components', './assets/styles/components.css')
    .addStyleEntry('home', './assets/styles/home.css')
    .addStyleEntry('continent', './assets/styles/continent.css')
    .addStyleEntry('app-overrides', './assets/styles/app.css')
    .addStyleEntry('pays', './assets/styles/pays.css')
    .addStyleEntry('form', './assets/styles/form.css')
    .disableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    
    // Configuration des images
    .configureImageRule({
        filename: 'images/[path][name].[hash:8].[ext]',
        type: 'asset',
        maxSize: 8 * 1024 // 8kB
    })
    
    
    // Copie des fichiers
    .copyFiles({
        from: './assets/images',
        to: 'images/[path][name].[ext]',
        pattern: /\.(png|jpg|jpeg|gif|svg|webp)$/
    })
    .copyFiles({
        from: './assets/images/logo',
        to: 'images/logo/[name].[ext]',
        pattern: /\.(ico|webmanifest|xml|json)$/
    });

module.exports = Encore.getWebpackConfig();