const Encore = require('@symfony/webpack-encore');

// Configurar el entorno de ejecución si no lo hizo Encore automáticamente.
// Útil cuando se usan herramientas que leen webpack.config.js directamente.
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    // Carpeta donde se guardan los assets compilados
    .setOutputPath('public/build/')

    // Ruta pública que el servidor web usa para servir los assets
    .setPublicPath('/build')

    // Punto de entrada principal (genera app.js y app.css)
    .addEntry('app', './assets/app.js')

    // Puente con Stimulus (carga los controladores de assets/controllers.json)
    .enableStimulusBridge('./assets/controllers.json')

    // Partir los bundles en trozos más pequeños para mejor rendimiento
    .splitEntryChunks()

    // Genera un archivo runtime.js aparte (recomendado para apps multipágina)
    .enableSingleRuntimeChunk()

    // Limpia la carpeta build/ antes de cada compilación
    .cleanupOutputBeforeBuild()

    // Notificaciones del sistema tras compilar
    .enableBuildNotifications()

    // Mapas de fuente solo en desarrollo
    .enableSourceMaps(!Encore.isProduction())

    // Nombres con hash en producción (para cacheo agresivo)
    .enableVersioning(Encore.isProduction())

    // Polyfills de compatibilidad con navegadores antiguos
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = '3.23';
    })

    // Descomentar si se necesita Sass
    //.enableSassLoader()

    // Descomentar si se usa TypeScript
    //.enableTypeScriptLoader()

    // Descomentar si se usa React
    //.enableReactPreset()

    // Descomentar para hashes de integridad en etiquetas <script> y <link>
    //.enableIntegrityHashes(Encore.isProduction())
    ;

module.exports = Encore.getWebpackConfig();
